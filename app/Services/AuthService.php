<?php

namespace App\Services;

use App\Events\UserRegistered;
use App\Http\Resources\Auth\RegisterResource;
use App\Models\User;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;

class AuthService
{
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

        // Jika password atau email salah
        if (!$checkCredential) {
            throw new HttpResponseException(
                response()->json([
                    "errors" => [
                        "message" => "email atau password salah",
                    ],
                ], 401)
            );
        }

        $createToken = Auth::user()->createToken('user-token')->plainTextToken;

        $responseData = [
            'token' => $createToken,
            'token_type' => 'Bearer',
        ];

        return $responseData;
    }

    public function logoutProcess()
    {
        Auth::user()->currentAccessToken()->delete();
    }
}
