<?php

namespace App\Http\Controllers;
use App\Models\presence;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PresenceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $presence = Presence::all();
        return view('presence.index', compact('presence'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('presence.create'); 
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kegiatan' => 'required',
            'tgl' => 'required',
            'waktu_mulai' => 'required',
        ]);
        
        $slug = Str::slug($request->nama_kegiatan);
        
        Presence::create([
            'nama_kegiatan' => $request->nama_kegiatan,
            'slug' => $slug,
            'tgl' => $request->tgl,
            'waktu_mulai' => $request->waktu_mulai,
        ]);

        return redirect()->route('presence.index')->with('success', 'Data berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Temukan data presensi berdasarkan ID
        $presence = Presence::findOrFail($id);
        
        // Asumsi Anda memiliki model PresenceDetail
        // Jika tidak, Anda bisa menghapus dua baris di bawah ini
        // $presenceDetails = PresenceDetail::where('presence_id', $id)->get();
        
        // Tampilkan view detail dan kirimkan data presensi
        // Jika Anda menggunakan PresenceDetail, tambahkan ', compact('presenceDetails')'
        return view('presence.show', compact('presence'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Temukan data presensi yang akan diedit
        $presence = Presence::findOrFail($id);
        
        // Tampilkan view edit dan kirimkan data presensi
        return view('presence.edit', compact('presence'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $request->validate([
                'nama_kegiatan' => 'required',
                'tgl' => 'required', // Perbaiki nama kolom
                'waktu_mulai' => 'required', // Perbaiki nama kolom
            ]);

            $presence = Presence::findOrFail($id);
            $slug = Str::slug($request->nama_kegiatan); // Buat slug baru

            $presence->nama_kegiatan = $request->nama_kegiatan;
            $presence->slug = $slug;
            $presence->tgl = $request->tgl; 
            $presence->waktu_mulai = $request->waktu_mulai;
            $presence->save();

            return redirect()->route('presence.index')->with('success', 'Data berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Presence::destroy($id);

        return redirect()->route('presence.index')->with('success', 'Data berhasil dihapus!');
    }
}