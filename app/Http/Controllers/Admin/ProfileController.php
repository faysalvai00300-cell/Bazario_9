<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        // Use the currently authenticated admin user
        $user = auth('admin')->user() ?? auth()->user();
        
        // Final fallback if somehow auth() is missing but middleware passed (env-based login)
        if (!$user) {
            $user = User::where('role', 'admin')->first();
        }
        
        return view('admin.profile.index', compact('user'));
    }

    public function update(Request $request)
    {
        /** @var User $user */
        $user = auth('admin')->user() ?? auth()->user();
        
        if (!$user) {
            $user = User::where('role', 'admin')->first();
        }
        
        if (!$user) {
            return redirect()->route('admin.loginform')->with('error', 'Please login to continue.');
        }

        $request->validate([
            'email' => 'required|email|unique:users,email,' . $user->id,
            'name' => 'required|string|max:255',
            'password' => 'nullable|min:6|confirmed',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:2048',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        
        if ($request->hasFile('profile_image')) {
            // Delete old image if exists
            if ($user->profile_image && !\Illuminate\Support\Str::startsWith($user->profile_image, ['http://', 'https://'])) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($user->profile_image);
            }
            // Store new image
            $user->profile_image = $request->file('profile_image')->store('profile', 'public');
        }

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        if ($user->save()) {
            return back()->with('success', 'Profile updated successfully.');
        }

        return back()->with('error', 'Something went wrong while saving.');
    }
}
