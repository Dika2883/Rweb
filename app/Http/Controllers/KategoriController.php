<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    // CREATE (POST)
    public function create(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required',
            'produk_id'     => 'required|integer',
        ]);

        $kategori = Kategori::create([
            'nama_kategori' => $request->nama_kategori,
            'produk_id'     => $request->produk_id,
        ]);

        return response()->json([
            'message' => 'Kategori berhasil ditambahkan',
            'data'    => $kategori
        ], 201);
    }

    // READ (GET)
    public function read()
    {
        $kategori = Kategori::with('produk')->get();

        return response()->json([
            'message' => 'Data kategori berhasil diambil',
            'data'    => $kategori
        ], 200);
    }

    // UPDATE (PUT)
    public function update(Request $request)
    {
        $request->validate([
            'id'            => 'required|integer',
            'nama_kategori' => 'required',
            'produk_id'     => 'required|integer',
        ]);

        $kategori = Kategori::find($request->id);

        if (!$kategori) {
            return response()->json([
                'message' => 'Kategori tidak ditemukan'
            ], 404);
        }

        $kategori->update([
            'nama_kategori' => $request->nama_kategori,
            'produk_id'     => $request->produk_id,
        ]);

        return response()->json([
            'message' => 'Kategori berhasil diupdate',
            'data'    => $kategori
        ], 200);
    }

    // DELETE (DELETE)
    public function delete(Request $request)
    {
        $request->validate([
            'id' => 'required|integer'
        ]);

        $kategori = Kategori::find($request->id);

        if (!$kategori) {
            return response()->json([
                'message' => 'Kategori tidak ditemukan'
            ], 404);
        }

        $kategori->delete();

        return response()->json([
            'message' => 'Kategori berhasil dihapus'
        ], 200);
    }
}
