<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Actions\Auth\RegisterUserAction;
use App\Dto\Auth\RegisterFormDataDto;
use App\Http\Requests\Auth\RegisterStoreRequest;
use Inertia\Inertia;
use Inertia\Response;

class RegisterController
{
    public function create(): Response
    {
        return Inertia::render('Auth/SignUp');
    }

    public function store(RegisterStoreRequest $request, RegisterUserAction $action)
    {
        $registrationResult = $action->execute(RegisterFormDataDto::from($request->validated()));

        if (!$registrationResult['success']) {
            return redirect()->back()->withErrors([$registrationResult['msg']]);
        }

        return redirect()->route('app.dashboard')->with('success', $registrationResult['msg']);
    }
}
