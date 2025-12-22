<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    /**
     * index
     * Mengambil semua data barang (Lost & Found)
     */
    public function index()
    {
        // 1. Ambil data dari database (terbaru dulu)
        $items = Item::latest()->get();

        // 2. Kembalikan dalam format JSON
        // Kita bungkus dengan status agar Frontend tahu request sukses
        return response()->json([
            'success' => true,
            'message' => 'List Data Barang Lost & Found',
            'data'    => $items
        ], 200);
    }

    /**
     * show
     * Mengambil detail 1 barang berdasarkan ID
     */
    public function show($id)
    {
        // Cari barang, jika tidak ketemu langsung error 404
        $item = Item::find($id);

        if ($item) {
            return response()->json([
                'success' => true,
                'message' => 'Detail Data Barang',
                'data'    => $item
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Barang tidak ditemukan',
            ], 404);
        }
    }
}