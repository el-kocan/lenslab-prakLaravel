<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Item;
use App\Http\Resources\ItemResource;
use Illuminate\Support\Facades\Validator;

class ItemApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Ambil data items dengan pagination
        $items = Item::latest()->paginate(10);

        // Return response menggunakan ItemResource
        return new ItemResource(true, 'List Data Items', $items);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'item_name' => 'required|string|max:255',
            'category_id' => 'required|integer',
            'price_per_day' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'item_photo' => 'nullable|string',
        ]);

        // Jika validasi gagal
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation Error',
                'errors' => $validator->errors()
            ], 422);
        }

        // Buat item baru
        $item = Item::create([
            'item_name' => $request->item_name,
            'category_id' => $request->category_id,
            'price_per_day' => $request->price_per_day,
            'stock' => $request->stock,
            'description' => $request->description,
            'item_photo' => $request->item_photo,
            'created_by' => auth()->id() ?? 1,
        ]);

        // Return response
        return new ItemResource(true, 'Item Created Successfully', $item);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // Cari item berdasarkan ID
        $item = Item::find($id);

        // Jika item tidak ditemukan
        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Item Not Found',
                'data' => null
            ], 404);
        }

        // Return response
        return new ItemResource(true, 'Item Detail', $item);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'item_name' => 'required|string|max:255',
            'category_id' => 'required|integer',
            'price_per_day' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'item_photo' => 'nullable|string',
        ]);

        // Jika validasi gagal
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation Error',
                'errors' => $validator->errors()
            ], 422);
        }

        // Cari item
        $item = Item::find($id);

        // Jika item tidak ditemukan
        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Item Not Found',
                'data' => null
            ], 404);
        }

        // Update item
        $item->update([
            'item_name' => $request->item_name,
            'category_id' => $request->category_id,
            'price_per_day' => $request->price_per_day,
            'stock' => $request->stock,
            'description' => $request->description,
            'item_photo' => $request->item_photo,
        ]);

        // Return response
        return new ItemResource(true, 'Item Updated Successfully', $item);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // Cari item
        $item = Item::find($id);

        // Jika item tidak ditemukan
        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Item Not Found',
                'data' => null
            ], 404);
        }

        // Hapus item
        $item->delete();

        // Return response
        return new ItemResource(true, 'Item Deleted Successfully', null);
    }
}
