<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rental;
use App\Models\Item;
use Illuminate\Support\Facades\Auth;

class RentalController extends Controller
{
    /**
     * Display a listing of the resource (for Admin).
     */
    public function index()
    {
        // Eager loading untuk performa lebih baik
        $rentals = Rental::with('user', 'item')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('rentals.index', [
            'title' => 'Rental Applications - Admin',
            'rentals' => $rentals
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $items = Item::where('stock', '>', 0)->get();
        
        return view('rentals.create', [
            'title' => 'Apply for Rental',
            'items' => $items
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'item_id' => 'required|exists:items,item_id',
            'rental_start' => 'required|date|after_or_equal:today',
            'rental_end' => 'required|date|after:rental_start',
            'document' => 'required|file|mimes:pdf|max:2048', // Max 2MB
        ], [
            'document.required' => 'Dokumen identitas wajib diupload',
            'document.mimes' => 'Dokumen harus berformat PDF',
            'document.max' => 'Ukuran file maksimal 2MB',
        ]);

        // Upload file PDF ke storage/app/public/documents
        $documentPath = $request->file('document')->store('documents', 'public');

        // Simpan data rental
        Rental::create([
            'user_id' => Auth::id(),
            'item_id' => $validated['item_id'],
            'rental_start' => $validated['rental_start'],
            'rental_end' => $validated['rental_end'],
            'document' => $documentPath,
            'status' => 'Pending'
        ]);

        return redirect()->route('catalog')
            ->with('success', 'Rental application submitted successfully! Please wait for admin approval.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $rental = Rental::with('user', 'item')->findOrFail($id);
        
        return view('rentals.show', [
            'title' => 'Rental Detail',
            'rental' => $rental
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage (untuk update status).
     */
    public function update(Request $request, string $id)
    {
        $rental = Rental::findOrFail($id);
        
        $validated = $request->validate([
            'status' => 'required|in:Pending,Accepted,Rejected'
        ]);

        $rental->update($validated);

        return redirect()->route('rentals.index')
            ->with('success', 'Rental status updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $rental = Rental::findOrFail($id);
        
        // Hapus file dokumen dari storage
        if ($rental->document && \Storage::disk('public')->exists($rental->document)) {
            \Storage::disk('public')->delete($rental->document);
        }

        $rental->delete();

        return redirect()->route('rentals.index')
            ->with('success', 'Rental deleted successfully!');
    }

    /**
     * Export rentals to Excel
     */
    public function export(\Illuminate\Http\Request $request)
    {
        $itemId = $request->input('item_id');
        
        // Generate filename based on filter
        if ($itemId) {
            $item = \App\Models\Item::find($itemId);
            $itemName = $item ? str_replace(' ', '_', $item->item_name) : 'item_' . $itemId;
            $filename = 'rentals_' . $itemName . '_' . date('Y-m-d_His') . '.xlsx';
        } else {
            $filename = 'rentals_all_' . date('Y-m-d_His') . '.xlsx';
        }
        
        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\RentalsExport($itemId), 
            $filename
        );
    }
}
