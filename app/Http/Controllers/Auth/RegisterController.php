<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([

            'first_name' => ['required', 'string', 'max:100'],

            'last_name' => ['required', 'string', 'max:100'],

            'phone' => ['required', 'string', 'max:30'],

            'address' => ['required', 'string', 'max:255'],

            'post_office' => ['nullable', 'string', 'max:150'],

            'city' => ['nullable', 'string', 'max:100'],

            'zip_code' => ['nullable', 'string', 'max:20'],

            'country' => ['nullable', 'string', 'max:100'],

            'email' => ['required', 'email', 'max:255', 'unique:customers,email'],

            'password' => ['required', 'string', 'min:8', 'confirmed'],

        ]);

        Customer::create([

            'first_name' => $validated['first_name'],

            'last_name' => $validated['last_name'],

            'phone' => $validated['phone'],

            'address' => $validated['address'],

            'post_office' => $validated['post_office'] ?? null,

            'city' => $validated['city'] ?? null,

            'zip_code' => $validated['zip_code'] ?? null,

            'country' => $validated['country'] ?? null,

            'email' => $validated['email'],

            'password' => Hash::make($validated['password']),

        ]);

        return redirect()->route('login')
            ->with('success', 'Account created successfully! You can now login.');
    }
}