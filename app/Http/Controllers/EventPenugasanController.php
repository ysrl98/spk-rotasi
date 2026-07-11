<?php

namespace App\Http\Controllers;

use App\Models\EventPenugasan;
use App\Models\Jabatan;
use Illuminate\Http\Request;

class EventPenugasanController extends Controller
{
    public function index()
    {
        $events = EventPenugasan::with('jabatan')->orderBy('created_at', 'desc')->get();
        return view('admin.event.index', compact('events'));
    }

    public function create()
    {
        $jabatans = Jabatan::all();
        return view('admin.event.create', compact('jabatans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_jabatan' => 'required|exists:tb_jabatan,id',
            'judul_event' => 'required|string|max:255',
            'kebutuhan_jurusan' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
            'kuota' => 'required|integer|min:1',
            'tgl_mulai' => 'required|date',
            'tgl_akhir' => 'required|date|after_or_equal:tgl_mulai',
        ]);

        EventPenugasan::create([
            'id_jabatan' => $request->id_jabatan,
            'judul_event' => $request->judul_event,
            'kebutuhan_jurusan' => $request->kebutuhan_jurusan ?? 'Lainnya',
            'deskripsi' => $request->deskripsi,
            'kuota' => $request->kuota,
            'tgl_mulai' => $request->tgl_mulai,
            'tgl_akhir' => $request->tgl_akhir,
            'status' => 'Draft'
        ]);

        return redirect()->route('event.index')->with('success', 'Event Perekrutan / Penugasan berhasil dibuat.');
    }

    public function edit($id)
    {
        $event = EventPenugasan::findOrFail($id);
        $jabatans = Jabatan::all();
        return view('admin.event.edit', compact('event', 'jabatans'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_jabatan' => 'required|exists:tb_jabatan,id',
            'judul_event' => 'required|string|max:255',
            'kebutuhan_jurusan' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
            'kuota' => 'required|integer|min:1',
            'tgl_mulai' => 'required|date',
            'tgl_akhir' => 'required|date|after_or_equal:tgl_mulai',
        ]);

        $event = EventPenugasan::findOrFail($id);
        $event->update([
            'id_jabatan' => $request->id_jabatan,
            'judul_event' => $request->judul_event,
            'kebutuhan_jurusan' => $request->kebutuhan_jurusan ?? 'Lainnya',
            'deskripsi' => $request->deskripsi,
            'kuota' => $request->kuota,
            'tgl_mulai' => $request->tgl_mulai,
            'tgl_akhir' => $request->tgl_akhir,
        ]);

        return redirect()->route('event.index')->with('success', 'Event Penugasan berhasil diperbarui.');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Draft,Pendaftaran,Perhitungan,Validasi,Selesai'
        ]);

        $event = EventPenugasan::findOrFail($id);
        $event->update(['status' => $request->status]);

        return redirect()->route('event.index')->with('success', 'Status Event berhasil diubah menjadi ' . $request->status);
    }
    
    public function destroy($id)
    {
        $event = EventPenugasan::findOrFail($id);
        
        if (in_array($event->status, ['Pendaftaran', 'Perhitungan', 'Validasi'])) {
            return redirect()->back()->with('error', 'Gagal menghapus event yang sedang aktif.');
        }

        $event->delete();
        return redirect()->route('event.index')->with('success', 'Event Penugasan berhasil dihapus.');
    }
}
