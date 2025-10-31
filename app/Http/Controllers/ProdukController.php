<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Support\Facades\DB;

class ProdukController extends Controller
{
    public function index()
    {
        // pastikan tabel "produk" sesuai dengan nama di database
        $produk = Produk::all();
        return view('produk.index', compact('produk'));
    }
}
