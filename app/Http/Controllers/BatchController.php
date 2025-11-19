<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BatchController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $batches = Batch::latest()->paginate(10);
        return view('admin.batches.index', compact('batches'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.batches.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'year' => 'required|string|max:4|unique:batches',
            'description' => 'nullable|string',
        ]);

        Batch::create($request->all());

        return redirect()->route('admin.batches.index')->with('success', 'Angkatan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Batch $batch)
    {
        return view('admin.batches.show', compact('batch'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Batch $batch)
    {
        return view('admin.batches.edit', compact('batch'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Batch $batch)
    {
        $request->validate([
            'year' => ['required', 'string', 'max:4', Rule::unique('batches')->ignore($batch->id)],
            'description' => 'nullable|string',
        ]);

        $batch->update($request->all());

        return redirect()->route('admin.batches.index')->with('success', 'Angkatan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Batch $batch)
    {
        // Pastikan tidak ada alumni yang terhubung dengan angkatan ini sebelum menghapus
        if ($batch->alumnis()->count() > 0) {
            return redirect()->route('admin.batches.index')->with('error', 'Tidak dapat menghapus angkatan karena masih ada alumni yang terhubung.');
        }

        $batch->delete();
        return redirect()->route('admin.batches.index')->with('success', 'Angkatan berhasil dihapus.');
    }
}