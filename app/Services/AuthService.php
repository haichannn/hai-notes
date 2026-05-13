<?php

namespace App\Services;

use App\Events\UserRegistered;
use App\Exceptions\CustomException;
use App\Http\Resources\Auth\RegisterResource;
use App\Models\User;
use App\Traits\ResponseTrait;
use Illuminate\Support\Facades\Auth;

class AuthService
{
    use ResponseTrait;

    private $model;

    /**
     * Create a new class instance.
     */
    public function __construct(User $model)
    {
        $this->model = $model;
    }

    public function registerProcess(array $data): RegisterResource
    {
        $createUserProcess = $this->model->create($data);

        // Trigger event user registered
        UserRegistered::dispatch($createUserProcess);

        return new RegisterResource($createUserProcess);
    }

    public function loginProcess(array $data): array
    {
        $checkCredential = Auth::attempt([
            'email' => $data['email'],
            'password' => $data['password'],
        ]);

        if (!$checkCredential) {
            throw new CustomException('Email atau password salah', 401);
        }

        $createToken = Auth::user()->createToken('user-token')->plainTextToken;

        return [
            'token' => $createToken,
            'token_type' => 'Bearer',
        ];
    }

    public function logoutProcess()
    {
        Auth::user()->currentAccessToken()->delete();
    }
}
