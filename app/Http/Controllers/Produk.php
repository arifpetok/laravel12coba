<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Produk extends Controller
{
    public function index()
    {
        $data = [
            'nama' => 'Produk CareCare',
            'harga' => 'Rp 150.000',
            'stok' => 20
        ];
        // dd( $data );
        return view('pages.produk' , $data);
    }
}
