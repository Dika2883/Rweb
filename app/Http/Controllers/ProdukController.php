<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    // CREATE (POST)
    public function create(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required',
            'stok'        => 'required|integer',
            'harga'       => 'required|numeric'
        ]);

        $produk = Produk::create([
            'nama_produk' => $request->nama_produk,
            'stok'        => $request->stok,
            'harga'       => $request->harga,
        ]);

        return response()->json([
            'message' => 'Produk berhasil ditambahkan',
            'data'    => $produk,
        ], 201);
    }

    // READ (GET)
    public function read()
    {
        $produk = Produk::all();

        return response()->json([
            'message' => 'Data produk berhasil diambil',
            'data'    => $produk
        ], 200);
    }

    // UPDATE (PUT)
    public function update(Request $request)
    {
        $request->validate([
            'id'          => 'required|integer',
            'nama_produk' => 'required',
            'stok'        => 'required|integer',
            'harga'       => 'required|numeric',
        ]);

        $produk = Produk::find($request->id);

        if (!$produk) {
            return response()->json([
                'message' => 'Produk tidak ditemukan'
            ], 404);
        }

        $produk->update([
            'nama_produk' => $request->nama_produk,
            'stok'        => $request->stok,
            'harga'       => $request->harga,
        ]);

        return response()->json([
            'message' => 'Produk berhasil diupdate',
            'data'    => $produk
        ], 200);
    }

    // DELETE (DELETE)
    public function delete(Request $request)
    {
        $request->validate([
            'id' => 'required|integer'
        ]);

        $produk = Produk::find($request->id);

        if (!$produk) {
            return response()->json([
                'message' => 'Produk tidak ditemukan'
            ], 404);
        }

        $produk->delete();

        return response()->json([
            'message' => 'Produk berhasil dihapus'
        ], 200);
    }
}
