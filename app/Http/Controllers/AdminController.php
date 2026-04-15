<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aduan;

class AdminController extends Controller
{
    public function index()
    {
        $aduans = Aduan::with(['user','kategori'])
            ->latest()
            ->get();

        return view('admin.aduan.index', compact('aduans'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required',
            'tanggapan' => 'nullable'
        ]);

        $aduan = Aduan::findOrFail($id);
        $aduan->status = $request->status;
        $aduan->tanggapan = $request->tanggapan;
        $aduan->save();

        return back()->with('success','Aduan berhasil diupdate');
    }
}