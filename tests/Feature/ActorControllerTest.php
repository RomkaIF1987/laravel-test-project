<?php

namespace Tests\Feature;

use App\Models\Actor;
use App\Services\OpenRouterActorService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use Tests\TestCase;

class ActorControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return void
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $mock = $this->createMock(OpenRouterActorService::class);
        $mock->method('extractData')->willReturn([
            'first_name'=>'John', 'last_name'=>'Doe', 'address'=>'123 Street',
            'gender'=>'male','height'=>'180cm','weight'=>'75kg','age'=>30
        ]);
        $mock->method('getPromptMessage')->willReturn("Extract first_name, last_name, address, height, weight, gender, age from description");

        $this->app->instance(OpenRouterActorService::class, $mock);
    }

    #[Test]
    public function index_displays_actors(): void
    {
        Actor::factory()->create(['first_name'=>'John', 'last_name'=>'Doe', 'address'=>'Street A']);
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('John');
    }

    #[Test]
    public function create_view_is_accessible(): void
    {
        $response = $this->get('/create');
        $response->assertStatus(200);
        $response->assertSee('form');
    }

    #[Test]
    public function can_store_actor_via_ajax(): void
    {
        $payload = [
            'email' => 'test@example.com',
            'description' => 'John Doe Street A',
        ];

        $response = $this->post('/submit', $payload, ['X-Requested-With' => 'XMLHttpRequest']);
        $response->assertStatus(200)
            ->assertJson(['message' => 'Saved']);

        $this->assertDatabaseHas('actors', [
            'email' => 'test@example.com',
            'first_name' => 'John',
            'last_name' => 'Doe',
        ]);
    }

    #[Test]
    public function store_returns_error_if_service_fails(): void
    {
        $payload = [
            'email' => 'fail@example.com',
            'description' => 'fail',
        ];

        $response = $this->postJson('/submit', $payload);
        $response->assertStatus(400)
            ->assertJson(['message' => 'Failed to parse description']);
    }

    #[Test]
    public function prompt_validation_returns_message(): void
    {
        $response = $this->getJson('/actors/prompt-validation');
        $response->assertStatus(200)
            ->assertJson(['message' => "Extract first_name, last_name, address, height, weight, gender, age from description"]);
    }
}
