<?php
use App\Mcp\Servers\StudentServer;
use App\Mcp\Servers\TodoServer;
use Laravel\Mcp\Facades\Mcp;

// Web server: accessible via HTTP POST at /mcp/todo
Mcp::web('/mcp/todo', TodoServer::class);

// Local server: runs as an Artisan command
Mcp::local('todo', TodoServer::class);

Mcp::web('/mcp/students', StudentServer::class);

Mcp::local('students', StudentServer::class);

