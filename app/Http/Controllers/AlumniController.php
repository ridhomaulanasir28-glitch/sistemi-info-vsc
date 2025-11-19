<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Models\User;
use App\Models\Major;
use App\Models\Batch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AlumniController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $alumnis = Alumni::with(['user', 'major', 'batch'])->latest()->paginate(10);
        return view('admin.alumnis.index', compact('alumnis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $majors = Major::all();
        $batches = Batch::all();
        return view('admin.alumnis.create', compact('majors', 'batches'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'nisn' => 'nullable|string|max:255|unique:alumnis',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'birth_date' => 'nullable|date',
            'major_id' => 'nullable|exists:majors,id',
            'batch_id' => 'nullable|exists:batches,id',
            'last_education' => 'nullable|string|max:255',
            'current_job' => 'nullable|string|max:255',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'alumni',
        ]);

        Alumni::create([
            'user_id' => $user->id,
            'nisn' => $request->nisn,
            'address' => $request->address,
            'phone' => $request->phone,
            'birth_date' => $request->birth_date,
            'major_id' => $request->major_id,
            'batch_id' => $request->batch_id,
            'last_education' => $request->last_education,
            'current_job' => $request->current_job,
        ]);

        return redirect()->route('admin.alumnis.index')->with('success', 'Alumni berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Alumni $alumni)
    {
        // Pastikan alumni tersebut punya user
        if ($alumni->user_id === Auth::id() || Auth::user()->isAdmin()) {
             return view('alumni.show', compact('alumni'));
        }
        return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk melihat profil alumni ini.');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Alumni $alumni)
    {
        $majors = Major::all();
        $batches = Batch::all();
        return view('admin.alumnis.edit', compact('alumni', 'majors', 'batches'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Alumni $alumni)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($alumni->user_id)],
            'password' => 'nullable|string|min:8|confirmed',
            'nisn' => ['nullable', 'string', 'max:255', Rule::unique('alumnis')->ignore($alumni->id)],
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'birth_date' => 'nullable|date',
            'major_id' => 'nullable|exists:majors,id',
            'batch_id' => 'nullable|exists:batches,id',
            'last_education' => 'nullable|string|max:255',
            'current_job' => 'nullable|string|max:255',
        ]);

        $alumni->user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        if ($request->filled('password')) {
            $alumni->user->update([
                'password' => Hash::make($request->password),
            ]);
        }

        $alumni->update([
            'nisn' => $request->nisn,
            'address' => $request->address,
            'phone' => $request->phone,
            'birth_date' => $request->birth_date,
            'major_id' => $request->major_id,
            'batch_id' => $request->batch_id,
            'last_education' => $request->last_education,
            'current_job' => $request->current_job,
        ]);

        return redirect()->route('admin.alumnis.index')->with('success', 'Data alumni berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Alumni $alumni)
    {
        $alumni->user->delete(); // Ini akan menghapus alumni juga karena cascade delete
        return redirect()->route('admin.alumnis.index')->with('success', 'Alumni berhasil dihapus.');
    }

    public function editProfile()
    {
        $user = Auth::user();
        $alumni = $user->alumni;
        $majors = Major::all();
        $batches = Batch::all();

        if (!$alumni) {
            // Handle case where an authenticated user (with alumni role) doesn't have an alumni profile yet.
            // This might happen if they register directly and an admin hasn't filled their alumni details.
            // You might want to redirect to a form to create the alumni profile.
            return redirect()->route('dashboard')->with('error', 'Profil alumni Anda belum lengkap. Silakan hubungi admin.');
        }

        return view('alumni.edit-profile', compact('user', 'alumni', 'majors', 'batches'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $alumni = $user->alumni;

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'nisn' => ['nullable', 'string', 'max:255', Rule::unique('alumnis')->ignore($alumni->id)],
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'birth_date' => 'nullable|date',
            'major_id' => 'nullable|exists:majors,id',
            'batch_id' => 'nullable|exists:batches,id',
            'last_education' => 'nullable|string|max:255',
            'current_job' => 'nullable|string|max:255',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        if ($request->filled('password')) {
            $user->update([
                'password' => Hash::make($request->password),
            ]);
        }

        $alumni->update([
            'nisn' => $request->nisn,
            'address' => $request->address,
            'phone' => $request->phone,
            'birth_date' => $request->birth_date,
            'major_id' => $request->major_id,
            'batch_id' => $request->batch_id,
            'last_education' => $request->last_education,
            'current_job' => $request->current_job,
        ]);

        return redirect()->route('dashboard')->with('success', 'Profil Anda berhasil diperbarui.');
    }
}