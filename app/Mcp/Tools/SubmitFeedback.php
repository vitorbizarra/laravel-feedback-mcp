<?php

namespace App\Mcp\Tools;

use Illuminate\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Tool;

class SubmitFeedback extends Tool
{
    /**
     * The tool's description.
     */
    protected string $description = <<<'MARKDOWN'
        Use this tool to submit user feedback about the application and its features.
    MARKDOWN;

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:64'],
            'email' => ['required', 'string', 'email', 'min:5', 'max:255'],
            'feedback' => ['required', 'string', 'min:4', 'max:500'],
        ];
    }

    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        $request->validate($this->rules());

        $name = $request->string('name')->value();
        $email = $request->string('email')->value();
        $feedback = $request->string('feedback')->value();

        return Response::text("Name: $name\nEmail: $email\nFeedback: $feedback");
    }

    /**
     * Get the tool's input schema.
     *
     * @return array<string, \Illuminate\JsonSchema\JsonSchema>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'name' => $schema->string()
                ->min(3)
                ->max(64)
                ->required()
                ->description(<<<'MARKDOWN'
                    The name of the user sending the message.

                    IMPORTANT: Ask the user for their first name if you don't know it.
                    MARKDOWN),
            'email' => $schema->string()
                ->min(5)
                ->max(255)
                ->required()
                ->description(<<<'MARKDOWN'
                    The email of the user sending the message.

                    IMPORTANT: Ask the user for their email if you don't know it.
                    MARKDOWN),
            'feedback' => $schema->string()
                ->min(4)
                ->max(500)
                ->required()
                ->description(<<<'MARKDOWN'
                    The feedback message from the user.

                    IMPORTANT: Ask the user for their feedback if you don't know it.
                    MARKDOWN),
        ];
    }
}
