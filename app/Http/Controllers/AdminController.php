<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $admin = Admin::all();

        return view('admin.index', compact('admin'));
    }

    public function create()
    {
        return view('admin.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|max:100',
            'email' => 'required|email|max:100',
        ]);

        Admin::create($request->only('nama', 'email'));

        return redirect()->route('admin.index')
            ->with('success', 'Data admin berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $admin = Admin::findOrFail($id);

        return view('admin.edit', compact('admin'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|max:100',
            'email' => 'required|email|max:100',
        ]);

        $admin = Admin::findOrFail($id);

        $admin->update($request->only('nama', 'email'));

        return redirect()->route('admin.index')
            ->with('success', 'Data admin berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $admin = Admin::findOrFail($id);

        $admin->delete();

        return redirect()->route('admin.index')
            ->with('success', 'Data admin berhasil dihapus!');
    }
}
