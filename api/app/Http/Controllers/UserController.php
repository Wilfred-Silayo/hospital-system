<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            return response()->json([
                "data" => User::all(),
            ], 200);
        } catch (\Exception $e) {
            throw  $e;
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    // public function store(Request $request)
    // {
    //     $validated = $request->validate([
    //         'first_name' => "required|string",
     //       'last_name' => "required|string",
    //         'email' => 'required|email|unique:users,email,',
    //         'role' =>'required|string'
    //     ]);
    //     // look in Auth controller

    // }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = User::findOrFail('id', $id);

        return response()->json([
            "data" => $user,
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'first_name' => "required|string",
            'last_name' => "required|string",
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|string',
            'password' => 'sometimes|string|min:6',
        ]);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return response()->json([
            "data" => $user,
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail('id', $id);

        $user->delete();

        return response()->json([
            "message" => "User deleted successfully"
        ], 204);
    }
}
