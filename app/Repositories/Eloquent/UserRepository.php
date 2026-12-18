<?php

namespace App\Repositories\Eloquent;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;

class UserRepository implements UserRepositoryInterface
{
    public function __construct(protected User $user) {}
    public function getAllUsers()
    {
        return $this->user::all();
    }

    public function getByEmail(string $email)
    {
        return $this->user::where('email', $email)->first();
    }

    public function createUser(array $data)
    {
        return $this->user::create($data);
    }
}
