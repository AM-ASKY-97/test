<?php

namespace App\Services;

use App\Jobs\SendWelcomeEmailJob;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class UserService
{
    public function __construct(private readonly UserRepositoryInterface $userRepository) {}
    
    public function createUser(array $data)
    {
        $user = $this->userRepository->createUser($data);

        SendWelcomeEmailJob::dispatch($user);

        return $user;
    }

   public function login(array $data): array
{
    $user = $this->userRepository->getByEmail($data['email']);

    if (!$user || !Hash::check($data['password'], $user->password)) {
        throw ValidationException::withMessages([
            'email' => ['Invalid email or password.'],
        ]);
    }

    $token = $user->createToken('auth_token')->plainTextToken;

    return [
        'user' => $user,
        'token' => $token,
    ];
}
}
