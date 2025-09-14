<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LensLabController extends Controller
{
    public function index()
    {
        // Method untuk menampilkan halaman utama DAN list items
    // Cek apakah ini dipanggil untuk landing atau items list
    if (request()->is('items')) {
        // Jika URL adalah /items, tampilkan catalog
        return view('catalog', [
            'title' => 'Daftar Semua Items'
        ]);
    }
    
    // Jika URL adalah / atau /landing, tampilkan landing
    return view('landing');
    }

    public function create()
    {
        // Method untuk menampilkan form create item
        return view('item.create');
    }

    public function store(Request $request)
    {
        // Method untuk melakukan insert data item ke database
        // Akan digunakan nanti setelah migration
    }

    public function show($id)
    {
        // Method untuk menampilkan detail item
        return view('item.detail', compact('id'));
    }

    public function edit($id)
    {
        // Method untuk menampilkan halaman edit item
        return view('item.edit', compact('id'));
    }

    public function update(Request $request, $id)
    {
        // Method untuk melakukan update data item
        // Akan digunakan nanti setelah migration
    }

    public function destroy($id)
    {
        // Method untuk menghapus data item
        // Akan digunakan nanti setelah migration
    }

    // Method tambahan sesuai tema LensLab
    public function catalog()
    {
        return view('catalog');
    }

    public function about()
    {
        return view('about', [
            'name' => 'LensLab Team',
            'email' => 'lenslab2112@gmail.com'
        ]);
    }
}