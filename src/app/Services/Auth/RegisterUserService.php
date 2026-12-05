<?php

declare(strict_types=1);

namespace App\Services\Auth;

use App\Dto\Auth\RegisterFormDataDto;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterUserService
{
    public function createUser(RegisterFormDataDto $data): User
    {
        return User::create([
            'email' => $data->email,
            'password' => Hash::make($data->password),
        ]);
    }
}
