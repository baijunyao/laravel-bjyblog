<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Laravel\Passport\AccessToken;

class PassportController extends Controller
{
    public function logout(Request $request): JsonResponse
    {
        /** @var \App\Models\User $user */
        $user = $request->user();
        /** @var AccessToken<mixed>|\Laravel\Passport\Token $token */
        $token = $user->currentAccessToken();
        $token->revoke();

        return response()->json([
            'data' => [
                'message' => 'User logout successfully.',
            ],
        ]);
    }
}
