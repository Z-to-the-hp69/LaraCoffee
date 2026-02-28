<?php

namespace App\Http\Controllers;

use App\Models\{Role, User};
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\{Auth, Hash};

class AuthController extends Controller
{
    public function loginGet()
    {
        $title = "Login";

        return view('/auth/login', compact("title"));
    }

    public function loginPost(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email:dns',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();
            $message = "Login success";

            auditLog(
                action: "auth.login_success",
                description: "User logged in successfully",
                entityType: "User",
                entityId: $user->id,
                meta: ["role_id" => $user->role_id]
            );

            myFlasherBuilder(message: $message, success: true);
            return redirect('/home');
        }

        $message = "Wrong credential";
        auditLog(
            action: "auth.login_failed",
            description: "Login failed with provided credentials",
            entityType: "User",
            entityId: null,
            meta: ["email" => $request->email]
        );

        myFlasherBuilder(message: $message, failed: true);
        return back();
    }

    public function registrationGet()
    {
        $title = "Registration";

        return view('/auth/register', compact("title"));
    }

    public function registrationPost(Request $request)
    {
        $validatedData = $request->validate([
            'fullname' => 'required|max:255',
            'username' => 'required|max:15|unique:users,username',
            'email' => 'required|email:rfc,dns|unique:users,email',
            'password' => 'required|confirmed|min:4',
            'phone' => 'required|numeric|unique:users,phone',
            'gender' => 'required',
            'address' => 'required',
        ]);

        $validatedData['password'] = Hash::make($validatedData['password']);
        $validatedData['image'] = env("IMAGE_PROFILE");
        $validatedData = array_merge($validatedData, [
            "coupon" => 0,
            "point" => 0,
            'remember_token' => Str::random(30),
            'role_id' => Role::CUSTOMER_ID
        ]);
        
        try {
            $user = User::create($validatedData);
            $message = "Congratulations, your account has been created!";
            try {
                auditLog(
                    action: "auth.register",
                    description: "New customer account registered",
                    entityType: "User",
                    entityId: $user->id,
                    meta: ["role_id" => Role::CUSTOMER_ID]
                );
            } catch (\Throwable $exception) {
                report($exception);
            }

            myFlasherBuilder(message: $message, success: true);

            return redirect('/auth/login');
        } catch (QueryException $exception) {
            report($exception);
            myFlasherBuilder(message: "Registration failed. Please check your information and try again.", failed: true);
            return back()->withInput($request->except(['password', 'password_confirmation']));
        }
    }


    public function logoutPost()
    {
        try {
            $user = Auth::user();
            Auth::logout();
            request()->session()->invalidate();
            request()->session()->regenerateToken();
            $message = "Session ended, you logout <strong>successfully</strong>";
            if ($user) {
                auditLog(
                    action: "auth.logout",
                    description: "User logged out",
                    entityType: "User",
                    entityId: $user->id
                );
            }

            myFlasherBuilder(message: $message, success: true);

            return redirect('/auth');
        } catch (\Illuminate\Database\QueryException $exception) {
            return abort(500);
        }
    }
}
