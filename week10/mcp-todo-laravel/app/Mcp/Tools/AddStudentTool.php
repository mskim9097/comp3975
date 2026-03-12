<?php

namespace App\Mcp\Tools;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use App\Models\Student;

#[Description('Add a student to the database. It takes first_name, last_name, and program as parameters.')]
class AddStudentTool extends Tool {
    public function handle(Request $request): Response {
        $validated = $request->validate(
            [
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'program' => 'required|string',
            ]);

        logger($validated);
        Student::create($validated);

        return Response::text('Student added successfully.');
    }

    public function schema(JsonSchema $schema): array {
        return [
            'first_name' => $schema->string()
                ->description("The first name of the student")
                ->required(),
            'last_name' => $schema->string()
                ->description("The last name of the student")
                ->required(),
            'program' => $schema->string()
                ->description("The program the student is studying")
                ->required(),
        ];
    }
}