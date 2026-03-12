<?php

namespace App\Mcp\Servers;

use Laravel\Mcp\Server;
use Laravel\Mcp\Server\Attributes\Instructions;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Version;
use App\Mcp\Tools\AddStudentTool;

#[Name('Student Server')]
#[Version('0.0.1')]
#[Instructions('This server is used to manage students. Tools are used to add student records to the database.')]
class StudentServer extends Server
{
    protected array $tools = [
        AddStudentTool::class,
    ];

    protected array $resources = [
        //
    ];

    protected array $prompts = [
        //
    ];
}
