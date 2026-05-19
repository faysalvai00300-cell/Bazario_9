<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\IpBlock;
use Illuminate\Http\Request;

class IpBlockController extends Controller
{
    public function index(Request $request)
    {
        $query = IpBlock::latest();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('ip_address', 'like', "%{$search}%")
                  ->orWhere('reason', 'like', "%{$search}%");
            });
        }

        $blockedIps = $query->paginate(20)->withQueryString();
        return view('admin.ip_blocks.index', compact('blockedIps'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ip_address' => 'required|ip|unique:ip_blocks,ip_address',
            'reason' => 'nullable|string|max:255',
        ]);

        IpBlock::create($request->all());

        return back()->with('success', 'IP address blocked successfully.');
    }

    public function destroy(IpBlock $ipBlock)
    {
        $ipBlock->delete();
        return back()->with('success', 'IP address unblocked successfully.');
    }
}
