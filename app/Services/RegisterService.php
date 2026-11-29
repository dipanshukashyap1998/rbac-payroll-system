<?php

namespace App\Services;

use App\DTO\Auth\RegisterData;
use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;

class RegisterService
{
    public function __construct(private readonly UserRepository $users) {}

    public function register(RegisterData $data): User
    {
        return $this->users->register(
            name: $data->name,
            email: $data->email,
            password: Hash::make($data->password),
        );
    }
}
