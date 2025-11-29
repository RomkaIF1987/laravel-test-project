<?php

namespace App\Interfaces;

use JsonException;

interface AIActorServiceInterface
{
    /**
     * Send a description to AI API and extract actor fields
     * @throws JsonException
     */
    public function extractData(string $description): array;

    /**
     * @return string
     */
    public function getPromptMessage(): string;
}