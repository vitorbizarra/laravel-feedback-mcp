<?php

namespace App\Actions;

use App\Models\Feedback;

final readonly class CreateFeedback
{
    public function handle(string $name, string $email, string $feedback): void
    {
        Feedback::query()->create([
            'name' => $name,
            'email' => $email,
            'feedback' => $feedback,
        ]);
    }
}
