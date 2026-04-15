<?php

namespace App\Http\Controllers;

use App\Models\Aduan;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AduanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
 public function index()
{
    $aduans = \App\Models\Aduan::with('kategori')
        ->latest()
        ->get();

    return view('aduan.index', compact('aduans'));
}
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategori = Kategori::all();
    return view('aduan.create', compact('kategori'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
        'judul'=>'required',
        'deskripsi'=>'required',
        'kategori_id'=>'required',
        'lokasi'=>'required',
        'foto'=>'nullable|image'
    ]);

    $data['user_id'] = auth()->id();

    if($request->file('foto')){
        $data['foto'] = $request->file('foto')->store('foto','public');
    }

    Aduan::create($data);

    return redirect('/aduan');
    }

    /**
     * Display the specified resource.
     */
 public function show($id)
{
    $aduan = \App\Models\Aduan::with('kategori','user')->findOrFail($id);
    return view('aduan.show', compact('aduan'));
}
    /**
     * Show the form for editing the specified resource.
     */
   public function edit($id)
{
    $aduan = Aduan::findOrFail($id);
    $kategoris = Kategori::all();

    // biar cuma pemilik yang bisa edit
    if ($aduan->user_id != auth()->id()) {
        abort(403);
    }

    return view('aduan.edit', compact('aduan', 'kategoris'));
}

    /**
     * Update the specified resource in storage.
     */
    public function updateStatus(Request $request, $id)
{
     $aduan = \App\Models\Aduan::findOrFail($id);

    $aduan->status = $request->status;
    $aduan->save();

    return redirect()->route('aduan.index'); // PENTING
}

    /**
     * Remove the specified resource from storage.
     */
  
public function destroy($id)
{
    $aduan = \App\Models\Aduan::findOrFail($id);

    // Hapus foto jika ada
    if ($aduan->foto) {
        Storage::disk('public')->delete($aduan->foto);
    }

    $aduan->delete();

    return redirect()->route('aduan.index')
        ->with('success', 'Aduan berhasil dihapus!');
}

    public function update(Request $request, $id)
{
    $aduan = Aduan::findOrFail($id);

    if ($aduan->user_id != auth()->id()) {
        abort(403);
    }

    $data = $request->validate([
        'judul' => 'required',
        'deskripsi' => 'required',
        'kategori_id' => 'required|exists:kategoris,id',
        'lokasi' => 'required',
        'foto' => 'nullable|image'
    ]);

    // upload foto (opsional)
    if ($request->hasFile('foto')) {
        $data['foto'] = $request->file('foto')->store('aduan', 'public');
    }

    $aduan->update($data);

    return redirect()->route('aduan.index')->with('success', 'Aduan berhasil diupdate!');
}
public function destroyByAdmin($id)
{
    $aduan = \App\Models\Aduan::findOrFail($id);

    // hapus file foto jika ada
    if ($aduan->foto) {
        \Illuminate\Support\Facades\Storage::delete('public/' . $aduan->foto);
    }

    $aduan->delete();

    return redirect()->back()->with('success', 'Aduan berhasil dihapus oleh admin.');
}
}
