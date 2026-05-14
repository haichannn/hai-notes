<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\{
    LoginUserRequest,
    RegisterUserRequest
};
use App\Services\AuthService;
use Illuminate\Http\{
    JsonResponse,
    Response
};

class AuthController extends Controller
{
    private $service;

    public function __construct(AuthService $service)
    {
        $this->service = $service;
    }

    public function register(RegisterUserRequest $request): JsonResponse
    {
        $userRegisterProcess = $this->service->registerProcess($request->validated());

        return response()->json(["data" => $userRegisterProcess], 201);
    }

    public function login(LoginUserRequest $request): JsonResponse
    {
        $userLoginProcess = $this->service->loginProcess($request->validated());

        return response()->json(["data" => $userLoginProcess], 200);
    }
    public function logout(): Response
    {
        $this->service->logoutProcess();

        return response()->noContent(204);
    }
}
