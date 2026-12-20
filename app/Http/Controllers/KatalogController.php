<?php

namespace App\Http\Controllers;

use App\Models\Product;

/**
 * Halaman GUEST (publik) - katalog produk beserta galeri gambarnya.
 */
class KatalogController extends Controller
{
    public function index()
    {
        $data['products'] = Product::with('images')
            ->where('status', 'Active')
            ->orderBy('name')
            ->paginate(9);

        return view('guest.produk.index', $data);
    }
}
