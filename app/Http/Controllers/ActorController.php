<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreActorRequest;
use App\Models\Actor;
use App\Services\OpenRouterActorService;
use Exception;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class ActorController extends Controller
{
    protected OpenRouterActorService $service;

    public function __construct(OpenRouterActorService $service)
    {
        $this->service = $service;
    }

    /**
     * @return Factory|View|\Illuminate\View\View
     */
    public function index()
    {
        $actors = Actor::query()->latest()->get();

        return view('actors.index', compact('actors'));
    }

    /**
     * @return Factory|View|\Illuminate\View\View
     */
    public function create()
    {
        return view('actors.create');
    }


    /**
     * @param StoreActorRequest $request
     * @return JsonResponse|RedirectResponse
     */
    public function store(StoreActorRequest $request)
    {
        $params = $request->validated();

        try {
            $data = $this->service->extractData($params['description']);

            Actor::query()->create(array_merge($params, $data));

            if ($request->ajax()) {
                return response()->json(['message' => 'Saved']);
            }

            return redirect()->route('actors.index');
        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json(['message' => $e->getMessage()], 400);
            }

            return redirect()->route('actors.create')->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }
}

