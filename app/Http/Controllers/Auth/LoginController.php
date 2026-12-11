<?php

namespace App\Http\Controllers\Auth;

use App\Application\UseCase\AuthenticateUser;
use App\Domain\Contract\UserInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

final class LoginController extends Controller
{
    public function __construct(
        private readonly AuthenticateUser $authenticateUser
    ) {
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $guard = Auth::guard('api');

        if (!$guard->once($request->validated())) {
            return response()->json([
                'error' => 'Unauthorized',
            ], 401);
        }

        $user = $guard->user();

        if (!$user instanceof UserInterface) {
            return response()->json([
                'error' => 'Unauthorized',
            ], 401);
        }

        $accessToken = $this->authenticateUser->execute($user);

        return response()->json([
            'accessToken' => $accessToken,
        ], 200);
    }
}
