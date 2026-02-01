<?php

namespace App\Http\Controllers;

use App\Events\UserCreated;
use App\Mail\WelcomeMail;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class UserController extends Controller
{
    public function index(): JsonResponse
    {
        $users = User::all();

        return response()->json($users, JsonResponse::HTTP_OK);
    }

    public function store(Request $request): JsonResponse
    {
        $user = User::create($request->all());

        event(new UserCreated($user));

        return response()->json($user, 201);
    }
}
