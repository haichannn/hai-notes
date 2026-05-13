<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\{
    LoginUserRequest,
    RegisterUserRequest
};
use App\Services\AuthService;
use App\Traits\ResponseTrait;
use Illuminate\Http\{JsonResponse, Response};

class AuthController extends Controller
{
    use ResponseTrait;

    private $service;

    public function __construct(AuthService $service)
    {
        $this->service = $service;
    }

    public function register(RegisterUserRequest $request): JsonResponse
    {
        $userRegisterProcess = $this->service->registerProcess($request->validated());

        return $this->success(201, 'Akun berhasil dibuat', $userRegisterProcess);
    }

    public function login(LoginUserRequest $request): JsonResponse
    {
        $userLoginProcess = $this->service->loginProcess($request->validated());

        return $this->success(200, 'Login berhasil', $userLoginProcess);
    }
    public function logout(): Response
    {
        $this->service->logoutProcess();

        return response()->noContent(204);
    }
}
