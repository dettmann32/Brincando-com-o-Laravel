<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class Users extends Controller
{
    
/**
 * @return Collection<int, User>    
 */
    public function index(): JsonResponse {
        
        $user = User::orderBy('id')->paginate(2);
        
        return response()->json([
            'data' => $user
        ],
        200);
    }

    public function show(int $id): JsonResponse {

       $user = User::find($id);

       if (!$user) {
        return response()->json([
            'message' => 'User not found'
        ], 404);
       }

        return response()->json([
        'data' => $user
        ], 200);
    }

    public function store(UserRequest $request): JsonResponse {

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        return response()->json([
            'data' => $user
        ], 201);
    }

   public function update(UserRequest $request, int $id): JsonResponse
    {  
        $user = User::find($id);
        if (!$user) {
            return response()->json([
                'message' => 'User not found'
            ], 404);
        }

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        return response()->json([
            'data' => $user
        ], 200);
    }

    public function destroy(int $id): JsonResponse
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json([
                'message' => 'User not found'
            ], 404);
        }

        $user->delete();

        return response()->json([
            'message' => 'User deleted successfully'
        ], 200);
    }
}
