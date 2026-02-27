<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\item;

class ItemController extends Controller
{
    public function showCreate()
    {
        return view('create');
    }

    public function createitem(Request $request)
    {
        $request->validate([
            'nama_karyawan' => 'required|string|min:5',
            'umur_karyawan' => 'nullable|integer|min:20',
            'alamat_karyawan' => 'required|string|min:10',
            'telp_karyawan' => 'required|string|min:9'
        ]);

        item::create([
            'nama_karyawan' => $request->nama_karyawan,
            'umur_karyawan' => $request->umur_karyawan,
            'alamat_karyawan' => $request->alamat_karyawan,
            'telp_karyawan' => $request->telp_karyawan

        ]);

        return redirect('/');
    }

    public function showItem()
    {
        $itemList = item::all();
        return view('welcome', compact('itemList'));
    }
}
