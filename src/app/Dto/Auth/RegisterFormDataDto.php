<?php

declare(strict_types=1);

namespace App\Dto\Auth;

use Spatie\LaravelData\Data;

class RegisterFormDataDto extends Data
{
    public function __construct(
        public string $email,
        public string $password,
        public string $passwordConfirmation,
    ) {}
}
