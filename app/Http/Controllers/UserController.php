<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();

        if (!$user->can('manage_users')) {
            return response()->json([
                'message' => 'You are not allowed to See users.'
            ]);
        }
        $users = User::all();

        return response()->json([
            'users' => $users
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = auth()->user();

        if (!$user->can('manage_users')) {
            return response()->json([
                'message' => 'You are not allowed to store users.'
            ]);
        }
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required',
            'password' => 'required',
            'role' => 'required',
            'department_id' => 'required'
        ]);

        $user = User::create($validated);

        if(!$user) {
            return response()->json([
                'message' => 'User not Created'
            ]);
        }
        $user->assignRole($request->role);

        return response()->json([
            'message' => "User Created Successfullly.",
            'user' =>$validated
        ]);

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $auth_user = auth()->user();

        if (!$auth_user->can('manage_users')) {
            return response()->json([
                'message' => 'You are not allowed to see user.'
            ],402);
        }

        $user = User::findOrFail($id);

        if (!$user){
            return response()->json([
                'message' => 'user is not available'
            ],404);
        }
        
        return response()->json([
            'user'=> $user
        ],200);
        
    }

  
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $auth_user = auth()->user();

        if (!$auth_user->can('manage_users')) {
            return response()->json([
                'message' => 'You are not allowed to update user.'
            ],402);
        }
        
        $user = User::findOrFail($id);

        if (!$user){
            return response()->json([
                'message' => 'user is not available'
            ],404);
        }

        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required',
            'password' => 'required',
            'role' => 'required',
            'department_id' => 'required'
        ]);

        $update = $user->update($validated);

        if (!$update){
            return response()->json([
                'message' => 'something went wrong during updating user'
            ], 403);
        }

        return response()->json([
            'message' => 'User Updated Successfully.'
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $auth_user = auth()->user();

        if (!$auth_user->can('manage_users')) {
            return response()->json([
                'message' => 'You are not allowed to delete user.'
            ],402);
        } 
        
        $user = User::findOrFail($id);
        if (!$user){
            return response()->json([
                'message' => 'user is not available'
            ],404);
        }

        $deleted = $user->delete();
        if (!$deleted){
            return response()->json([
                'message' => 'something went wrong during deleting user'
            ], 403);
        }

        return response()->json([
            'message' => 'User Deleted Successfully.'
        ], 200);
    }
}
