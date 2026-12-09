<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    // Menampilkan semua data order
    public function index(): View
    {
        $orders = Order::query()
            ->leftJoin('tb_layanan', 'tb_order.id_layanan', '=', 'tb_layanan.id_layanan')
            ->select('tb_order.*', 'tb_layanan.nama_layanan')
            ->get();

        return view('order.index', compact('orders'));
    }

    // Menampilkan form tambah order
    public function create(): View
    {
        $layanans = DB::table('tb_layanan')
            ->orderBy('nama_layanan')
            ->get(['id_layanan', 'nama_layanan']);

        return view('order.create', compact('layanans'));
    }

    // Menyimpan data order
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_pelanggan' => ['required', 'string', 'max:100'],
            'nomor_wa' => ['required', 'string', 'max:20'],
            'tanggal' => ['required', 'date'],
            'id_layanan' => ['required', 'integer', 'exists:tb_layanan,id_layanan'],
            'berat' => ['required', 'numeric', 'gt:0'],
        ]);

        Order::create($validated);

        return redirect()->route('order.index')
            ->with('success', 'Pesanan berhasil ditambahkan.');
    }

    // Menampilkan form edit
    public function edit(string $id): View
    {
        $order = Order::findOrFail($id);
        $layanans = DB::table('tb_layanan')
            ->orderBy('nama_layanan')
            ->get(['id_layanan', 'nama_layanan']);

        return view('order.edit', compact('order', 'layanans'));
    }

    // Memperbarui data order
    public function update(Request $request, string $id): RedirectResponse
    {
        $order = Order::findOrFail($id);

        $validated = $request->validate([
            'nama_pelanggan' => ['required', 'string', 'max:100'],
            'nomor_wa' => ['required', 'string', 'max:20'],
            'tanggal' => ['required', 'date'],
            'id_layanan' => ['required', 'integer', 'exists:tb_layanan,id_layanan'],
            'berat' => ['required', 'numeric', 'gt:0'],
        ]);

        $order->update($validated);

        return redirect()->route('order.index')
            ->with('success', 'Pesanan berhasil diperbarui.');
    }

    // Menghapus data order
    public function destroy(string $id): RedirectResponse
    {
        $order = Order::findOrFail($id);

        $order->delete();

        return redirect()->route('order.index')
            ->with('success', 'Pesanan berhasil dihapus.');
    }
}
