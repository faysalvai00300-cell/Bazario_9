<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class SubAdminController extends Controller
{
    // Define the list of permissioned modules
    public static $modules = [
        'pos' => 'POS System',
        'products' => 'Products Management',
        'categories' => 'Categories Management',
        'orders' => 'Orders Management',
        'customers' => 'Customers Management',
        'sales' => 'Sales & Ads Reports',
        'banners' => 'Banners Management',
        'promo' => 'Promo Codes',
        'reviews' => 'Reviews Management',
        'analytics' => 'Advanced Analytics',
        'settings' => 'Global Settings & Charges',
    ];

    public function index()
    {
        // Get all admin users except the current user and any super admin
        $admins = User::where('role', 'admin')
            ->where('is_super_admin', false)
            ->where('id', '!=', auth('admin')->id())
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.sub-admins.index', compact('admins'));
    }

    public function create()
    {
        $modules = self::$modules;
        return view('admin.sub-admins.create', compact('modules'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:6|confirmed',
            'permissions' => 'nullable|array',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => 'admin',
            'is_super_admin' => false,
            'permissions' => $request->permissions ?? [],
        ]);

        return redirect()->route('admin.sub-admins.index')->with('success', 'Sub-Admin created successfully.');
    }

    public function edit($id)
    {
        $admin = User::findOrFail($id);
        
        // Prevent editing super admins
        if ($admin->is_super_admin) {
            return redirect()->route('admin.sub-admins.index')->with('error', 'You cannot edit a Super Admin.');
        }

        $modules = self::$modules;
        return view('admin.sub-admins.edit', compact('admin', 'modules'));
    }

    public function update(Request $request, $id)
    {
        $admin = User::findOrFail($id);

        if ($admin->is_super_admin) {
            return redirect()->route('admin.sub-admins.index')->with('error', 'You cannot edit a Super Admin.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $admin->id,
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:6|confirmed',
            'permissions' => 'nullable|array',
        ]);

        $admin->name = $request->name;
        $admin->email = $request->email;
        $admin->phone = $request->phone;
        $admin->permissions = $request->permissions ?? [];

        if ($request->filled('password')) {
            $admin->password = Hash::make($request->password);
        }

        $admin->save();

        return redirect()->route('admin.sub-admins.index')->with('success', 'Sub-Admin updated successfully.');
    }

    public function destroy($id)
    {
        $admin = User::findOrFail($id);

        if ($admin->is_super_admin) {
            return redirect()->route('admin.sub-admins.index')->with('error', 'You cannot delete a Super Admin.');
        }

        $admin->delete();

        return redirect()->route('admin.sub-admins.index')->with('success', 'Sub-Admin deleted successfully.');
    }
}
