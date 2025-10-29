<?php

declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';
define('STORAGE_PATH', __DIR__ . '/../Storage');

use App\Http\UserController;
use App\Services\UserServices;
use App\Services\Repository\UserRepository;

// Simula uma request
$controller = new UserController(new UserServices(new UserRepository()));
$controller->registerUser('John Doe', 'john@example.com', 'admin', 'securepassword');
