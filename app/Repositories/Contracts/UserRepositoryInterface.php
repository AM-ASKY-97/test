<?php

namespace App\Repositories\Contracts;

interface UserRepositoryInterface
{
    public function getAllUsers();
    public function getByEmail(string $email);
    public function createUser(array $data);
}
