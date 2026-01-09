<?php

namespace App\Services\AI;

interface AIEngine
{
    public function generateMethodology(string $diffData): string;
}