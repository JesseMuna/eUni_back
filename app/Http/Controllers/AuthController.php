<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Testing\Fluent\Concerns\Has;
use Illuminate\Validation\ValidationException;
class AuthController extends Controller
{
    public function register (Request $request) {

        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'email|required|unique:users,email',
            'password' => 'required|string',
            'phoneNumber' => 'required|String',
            'university' => 'required',
            'role' => 'required',
            'description' => 'nullable|string',
            'sessionLength' => 'nullable|string',
            'profilePicture' => 'image|nullable'


        ]);

        $user = new User();
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->password = Hash::make($validated['password']);
        $user->phoneNumber = $validated['phoneNumber'];
        $user->university = $validated['university'];
        $user->role = $validated['role'];
        $user->sessionLength = $validated['sessionLength'] ?? null;
        $user->description = $validated['description'] ?? null;
        $user->profilePicture = $validated['profilePicture'] ?? null;



        try{
            $user->save();
            $token = $user->createToken('auth-token')->plainTextToken;
            return response()->json([
                'message' => 'Registration successfull',
                'user' => $user,
                'token' => $token 
            ], 201);
        }
        catch (\Exception $e) {
            return response()->json([
                'error' => 'Registration Failed',
                'message' => $e->getMessage()

            ], 500);
        };

    }

    public function login (Request $request){#

        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $validated['email'])->first();

    if(!$user || !Hash::check($validated['password'], $user->password)){
        throw ValidationException::withMessages([
            'error' => 'Invalid credentials.'
        ]);
    }

    $token = $user->createToken('auth-token')->plainTextToken;
    return response()->json([
        'message' => 'Login Successful',
        'user' => $user,
        'token' => $token,
    ], 200);

    }

    public function logout(Request $request){
        $request->User()->currentAccessTOken()->delete();
        return response()->json("Logout Successful");
    }

    public function userInfo(){
        return response()->json(['user' => auth()->user()]);
    }

    public function updateDescription(Request $request){
        $request->validate([
            'description' => 'nullable|string'

        ]);

        $request->user()->update([
            'description' => $request->description
        ]);

        return response()->json(['message' => 'Description updated']);
    }

    public function update(Request $request){
        $user = $request->user();

        $request->validate([
            'name'             => 'sometimes|required|string|max:255',
            'email'            => 'sometimes|required|email|unique:users,email,' . $user->id,
            'university'       => 'sometimes|required|string',
            'description'      => 'sometimes|nullable|string',
            'current_password' => 'required_with:password|string',
            'password'         => ['sometimes', 'required', 'min:8'],
        ]);

        if ($request->filled('password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return response()->json(['message' => 'Current password is incorrect'], 422);
            }
            $user->password = Hash::make($request->password);
        }

        $user->fill($request->only('name', 'email', 'university', 'description'));
        $user->save();

        return response()->json(['user' => $user]);
    }

    public function uploadProfilePicture(Request $request){
        $request->validate([
            'profilePicture' => 'required|image'

            ]);

        $path = $request->file('profilePicture')->store('profile-pictures', 'public');

        $request->user()->update([
            'profilePicture' => $path
        ]);

        return response()->json([
            'profilePicture' => $path
        ]);

    }
}

