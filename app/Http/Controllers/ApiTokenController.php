<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ApiTokenController extends Controller
{
    /**
     * Update the authenticated user's API token.
     */
    public function update(Request $request)
    {
        $token = $request->user()->createToken('api-token');

        return ['token' => $token->plainTextToken];
    }

    /**
     * Delete the authenticated user's API token.
     */
    public function destroy(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->json(['message' => 'Tokens revoked'], Response::HTTP_OK);
    }
}
