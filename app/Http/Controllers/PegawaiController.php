<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Jabatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PegawaiController extends Controller
{
    public function index()
    {
        $pegawais = User::where('role', 'Pegawai')->with('jabatan')->get();
        return view('pegawai.index', compact('pegawais'));
    }

    public function create()
    {
        $jabatans = Jabatan::all();
        return view('pegawai.create', compact('jabatans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nip' => 'required|string|max:50|unique:tb_users,nip',
            'nama' => 'required|string|max:100',
            'pangkat' => 'required|string|max:50',
            'golongan' => 'required|string|max:20',
            'id_jabatan' => 'required|exists:tb_jabatan,id',
            'tmt_jabatan' => 'required|date',
            'hukuman_disiplin' => 'boolean'
        ]);

        $validated['hukuman_disiplin'] = $request->has('hukuman_disiplin');
        $validated['role'] = 'Pegawai';
        $validated['password'] = Hash::make('password123');

        User::create($validated);
        return redirect()->route('pegawai.index')->with('success', 'Pegawai berhasil ditambahkan.');
    }

    public function show($id)
    {
        $pegawai = User::findOrFail($id);
        $pegawai->load(['jabatan', 'arsip', 'observasi']);
        return view('pegawai.show', compact('pegawai'));
    }

    public function edit($id)
    {
        $pegawai = User::findOrFail($id);
        $jabatans = Jabatan::all();
        return view('pegawai.edit', compact('pegawai', 'jabatans'));
    }

    public function update(Request $request, $id)
    {
        $pegawai = User::findOrFail($id);
        $validated = $request->validate([
            'nip' => 'required|string|max:50|unique:tb_users,nip,' . $pegawai->id,
            'nama' => 'required|string|max:100',
            'pangkat' => 'required|string|max:50',
            'golongan' => 'required|string|max:20',
            'id_jabatan' => 'required|exists:tb_jabatan,id',
            'tmt_jabatan' => 'required|date',
            'hukuman_disiplin' => 'boolean'
        ]);

        $validated['hukuman_disiplin'] = $request->has('hukuman_disiplin');

        $pegawai->update($validated);
        return redirect()->route('pegawai.index')->with('success', 'Pegawai berhasil diupdate.');
    }

    public function destroy($id)
    {
        $pegawai = User::findOrFail($id);
        $pegawai->delete();
        return redirect()->route('pegawai.index')->with('success', 'Pegawai berhasil dihapus.');
    }
}