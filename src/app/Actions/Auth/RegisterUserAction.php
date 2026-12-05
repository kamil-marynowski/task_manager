<?php

declare(strict_types=1);

namespace App\Actions\Auth;

use App\Dto\Auth\RegisterFormDataDto;
use App\Models\User;
use App\Services\Auth\RegisterUserService;
use Illuminate\Support\Facades\Auth;

class RegisterUserAction
{
    public function __construct(
        private RegisterUserService $registerUserService,
    ) {
    }

    public function execute(RegisterFormDataDto $data): array
    {
        $user = $this->registerUserService->createUser($data);

        if (!$user) {
            return [
                'success' => false,
                'msg' => 'Registration failed'
            ];
        }

        Auth::loginUsingId($user->id);

        return [
            'success' => true,
            'msg' => 'Registration successful'
        ];
    }
}
