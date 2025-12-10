<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    // CREATE (POST)
    public function create(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required',
            'alamat'         => 'nullable|string',
            'telepon'        => 'nullable|string|max:20',
        ]);

        $pelanggan = Pelanggan::create([
            'nama_pelanggan' => $request->nama_pelanggan,
            'alamat'         => $request->alamat,
            'telepon'        => $request->telepon,
        ]);

        return response()->json([
            'message' => 'Pelanggan berhasil ditambahkan',
            'data'    => $pelanggan
        ], 201);
    }

    // READ (GET)
    public function read()
    {
        $pelanggan = Pelanggan::all();

        return response()->json([
            'message' => 'Data pelanggan berhasil diambil',
            'data'    => $pelanggan
        ], 200);
    }

    // UPDATE (PUT)
    public function update(Request $request)
    {
        $request->validate([
            'id'            => 'required|integer',
            'nama_pelanggan'=> 'required',
            'alamat'        => 'nullable|string',
            'telepon'       => 'nullable|string|max:20',
        ]);

        $pelanggan = Pelanggan::find($request->id);

        if (!$pelanggan) {
            return response()->json([
                'message' => 'Pelanggan tidak ditemukan'
            ], 404);
        }

        $pelanggan->update([
            'nama_pelanggan' => $request->nama_pelanggan,
            'alamat'         => $request->alamat,
            'telepon'        => $request->telepon,
        ]);

        return response()->json([
            'message' => 'Pelanggan berhasil diupdate',
            'data'    => $pelanggan
        ], 200);
    }

    // DELETE (DELETE)
    public function delete(Request $request)
    {
        $request->validate([
            'id' => 'required|integer'
        ]);

        $pelanggan = Pelanggan::find($request->id);

        if (!$pelanggan) {
            return response()->json([
                'message' => 'Pelanggan tidak ditemukan'
            ], 404);
        }

        $pelanggan->delete();

        return response()->json([
            'message' => 'Pelanggan berhasil dihapus'
        ], 200);
    }
}
