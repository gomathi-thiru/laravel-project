<?php
namespace App\Http\Controllers;

use App\Services\UserService;

class UserController extends Controller {
    public function __construct(protected UserService $userService) {}

    public function index() {
        return $this->userService->getUser();
    }
}