<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
// Memastikan memanggil Model Customer (Tunggal, Huruf C Kapital)
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    // ====== 1. FUNGSI UNTUK MENAMPILKAN BERANDA/DASHBOARD ADMIN ======
    public function beranda()
    {
        return view('admin.beranda'); // Mengarah ke resources/views/admin/beranda.blade.php
    }

    // ====== 2. FUNGSI CRUD PELANGGAN ======
    // Menampilkan semua data pelanggan
    public function index()
    {
        // Mengambil data terbaru dari tabel customer
        $customers = Customer::latest()->get();
        return view('admin.pelanggan.index', compact('customers'));
    }

    // Menampilkan halaman form tambah
    public function create()
    {
        return view('admin.pelanggan.create');
    }

    // Menyimpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|unique:customer,email',
        ]);

        Customer::create([
            'name' => $request->name,
            'address' => $request->address,
            'phone' => $request->phone,
            'email' => $request->email,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil ditambahkan!');
    }

    // Menampilkan halaman detail pelanggan
    public function show($id)
    {
        $customer = Customer::findOrFail($id);
        return view('admin.pelanggan.show', compact('customer'));
    }

    // Menampilkan halaman edit form
    public function edit($id)
    {
        $customer = Customer::findOrFail($id);
        return view('admin.pelanggan.edit', compact('customer'));
    }

    // Memperbarui data lama
    public function update(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|unique:customer,email,' . $customer->id,
        ]);

        $customer->update([
            'name' => $request->name,
            'address' => $request->address,
            'phone' => $request->phone,
            'email' => $request->email,
            'updated_by' => Auth::id(),
        ]);

        return redirect()->route('pelanggan.index')->with('success', 'Data pelanggan berhasil diperbarui!');
    }

    // Menghapus data pelanggan
    public function destroy($id)
    {
        $customer = Customer::findOrFail($id);
        $customer->delete();

        return redirect()->route('pelanggan.index')->with('success', 'Data pelanggan berhasil dihapus!');
    }
}