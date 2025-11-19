<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Buku;

class LensLabController extends Controller
{
    public function index(Request $request)
    {
        // Ambil 5 buku terbaru berdasarkan tgl_terbit
        $data_buku = Buku::orderBy('tgl_terbit', 'desc')
            ->take(5)
            ->get(); 

        // Ambil daftar penulis unik untuk dropdown
        $penulis = Buku::select('penulis')->distinct()->pluck('penulis');

        // Cek apakah ada filter penulis
        $nama_penulis = $request->input('penulis');

        if ($nama_penulis && $nama_penulis != 'all') {
            $data_buku = Buku::where('penulis', $nama_penulis)->get();
        } else {
            $data_buku = Buku::all();
        }

        // Alternatif query dengan sorting berdasarkan tgl_terbit
        // if ($nama_penulis && $nama_penulis != 'all') {
        // $data_buku = Buku::where('penulis', $nama_penulis)
        //                  ->orderBy('tgl_terbit', 'desc')
        //                  ->get();
        // } else {
        //     $data_buku = Buku::orderBy('tgl_terbit', 'desc')->get();
        // }

        // statistik
        $total_buku = $data_buku->count();
        $total_harga = $data_buku->sum('harga');
        $harga_max = $data_buku->max('harga');
        $harga_min = $data_buku->min('harga');

        // Method untuk menampilkan halaman utama DAN list items
        if (request()->is('items')) {
            // Redirect ke catalog untuk konsistensi
            return redirect('/catalog');
        }

        return view('buku.index', compact('data_buku', 'penulis', 'nama_penulis', 'total_buku', 'total_harga', 'harga_max', 'harga_min'));

        
        // Method untuk menampilkan halaman utama DAN list items
        // if (request()->is('items')) {
        //     // Ambil semua data items dari database
        //     $items = Item::all();
        //     return view('catalog', [
        //         'title' => 'Daftar Semua Items',
        //         'items' => $items
        //     ]);
        // }
    
        // // Jika URL adalah / atau /landing, tampilkan landing
        // return view('landing');
    }

    public function create()
    {
        // Method untuk menampilkan form create item
        $categoryList = [
            1 => 'DSLR Camera',
            2 => 'Mirrorless Camera', 
            3 => 'Lens',
            4 => 'Tripod',
            5 => 'Gimbal',
            6 => 'Flash'
        ];
        
        return view('item.create', compact('categoryList'));
    }

    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'item_name' => 'required|string|max:100',
            'category_id' => 'required|integer|min:1|max:6',
            'price_per_day' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        // Simpan data ke database menggunakan model
        Item::create([
            'item_name' => $request->item_name,
            'category_id' => $request->category_id,
            'price_per_day' => $request->price_per_day,
            'stock' => $request->stock,
            'description' => $request->description,
            'item_photo' => $request->item_photo,
            'created_by' => 1 // Sementara hardcode
        ]);

        return redirect('/catalog')->with('success', 'Item berhasil ditambahkan!');
    }

    public function show($id)
    {
       // Ambil data item berdasarkan ID
        $item = Item::find($id);
        return view('item.detail', compact('item'));
    }



    public function edit($id)
    {
        // Method untuk menampilkan halaman edit item
        $item = Item::findOrFail($id);
        
        // Kategori untuk dropdown
        $categoryList = [
            1 => 'DSLR Camera',
            2 => 'Mirrorless Camera', 
            3 => 'Lens',
            4 => 'Tripod',
            5 => 'Gimbal',
            6 => 'Flash'
        ];
        
        return view('item.edit', compact('item', 'categoryList'));
    }


    public function update(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'item_name' => 'required|string|max:100',
            'category_id' => 'required|integer|min:1|max:6',
            'price_per_day' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        // Cari item yang akan diupdate
        $item = Item::findOrFail($id);
        
        // Update data
        $item->update([
            'item_name' => $request->item_name,
            'category_id' => $request->category_id,
            'price_per_day' => $request->price_per_day,
            'stock' => $request->stock,
            'description' => $request->description,
            'item_photo' => $request->item_photo ?? $item->item_photo, // Pertahankan foto lama jika tidak diubah
        ]);

        return redirect()->route('items.index')->with('success', 'Item berhasil diupdate!');
    }


    public function destroy($id)
    {
        try {
            // Cari item yang akan dihapus
            $item = Item::findOrFail($id);
            
            // Simpan nama item untuk pesan success
            $itemName = $item->item_name;
            
            // Hapus item dari database
            $item->delete();
            
            return redirect('/catalog')->with('success', "Item '{$itemName}' berhasil dihapus!");
            
        } catch (\Exception $e) {
            return redirect('/catalog')->with('error', 'Gagal menghapus item. Silakan coba lagi.');
        }
    }

    // Method tambahan sesuai tema LensLab
    public function catalog(Request $request)
    {
        // Ambil semua items untuk catalog
        // $items = Item::all();

        // ambil 5 items terbaru
        // $items = Item::orderBy('created_at', 'desc')->take(5)->get();

        // Ambil daftar kategori unik untuk dropdown
        // Buat array kategori yang proper
        $categoryList = [
            1 => 'DSLR Camera',
            2 => 'Mirrorless Camera', 
            3 => 'Lens',
            4 => 'Tripod',
            5 => 'Gimbal',
            6 => 'Flash'
        ];

        // Konversi ke object untuk view
        $categories = collect($categoryList)->map(function($name, $id) {
            return (object) ['id' => $id, 'name' => $name];
        });

        // Ambil parameter pencarian dan filter
        $search = $request->input('search');
        $category_id = $request->input('category');
        
        // Query builder untuk items
        $query = Item::query();

        // Filter berdasarkan kategori
        if ($category_id && $category_id != 'all' && $category_id != 'clear') {
            $query->where('category_id', $category_id);
            $title = 'Items Kategori: ' . ($categoryList[$category_id] ?? 'Unknown');
        } else {
            $title = 'Semua Items';
        }

        // Filter berdasarkan pencarian nama item
        if ($search && trim($search) !== '') {
            $query->where('item_name', 'LIKE', '%' . $search . '%');
            
            // Update title untuk pencarian
            if ($category_id && $category_id != 'all') {
                $title = 'Pencarian "' . $search . '" dalam kategori: ' . ($categoryList[$category_id] ?? 'Unknown');
            } else {
                $title = 'Hasil pencarian: "' . $search . '"';
            }
        }

        // Eksekusi query dengan ordering
        $items = $query->orderBy('created_at', 'desc')->get();

        // statistik
        $total_items = $items->count();
        $total_stock = $items->sum('stock');
        $price_max = $items->max('price_per_day');
        $price_min = $items->min('price_per_day');



        return view('catalog', compact('items', 'categories', 'title', 'total_items', 'total_stock', 'price_max', 'price_min', 'search'));
    }

    public function about()
    {
        return view('about', [
            'name' => 'LensLab Team',
            'email' => 'lenslab2112@gmail.com'
        ]);
    }

    /**
     * Import items from Excel
     */
    public function import(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls|max:2048'
        ]);

        try {
            \Maatwebsite\Excel\Facades\Excel::import(
                new \App\Imports\ItemsImport, 
                $request->file('file')
            );

            return redirect()->route('catalog')
                ->with('success', 'Items imported successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Import failed: ' . $e->getMessage());
        }
    }

    /**
     * Download Excel template for import
     */
    public function downloadTemplate()
    {
        $items = [
            ['item_name', 'category_id', 'price_per_day', 'stock', 'description'],
            ['Canon EOS R5', '1', '500000', '5', 'Professional mirrorless camera'],
            ['Sony A7 III', '1', '450000', '3', 'Full-frame mirrorless camera'],
            ['Nikon 24-70mm f/2.8', '2', '300000', '8', 'Professional zoom lens'],
        ];

        $export = new class($items) implements \Maatwebsite\Excel\Concerns\FromArray {
            protected $data;
            
            public function __construct($data) {
                $this->data = $data;
            }
            
            public function array(): array {
                return $this->data;
            }
        };

        return \Maatwebsite\Excel\Facades\Excel::download($export, 'items_template.xlsx');
    }
}