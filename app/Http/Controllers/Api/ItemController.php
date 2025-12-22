<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    /**
     * GET /api/items
     * Mengambil semua data barang
     */
    public function index()
    {
        $items = Item::latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'List Data Barang',
            'data'    => $items
        ], 200);
    }

    /**
     * GET /api/items/{id}
     * Mengambil detail 1 barang
     */
    public function show($id)
    {
        $item = Item::find($id);

        if ($item) {
            return response()->json([
                'success' => true,
                'message' => 'Detail Data Barang',
                'data'    => $item
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Barang tidak ditemukan',
        ], 404);
    }
}