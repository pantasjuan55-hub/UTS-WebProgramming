<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MakananController extends Controller
{
    public function menu()
    {
        $menu = [
            ['nama' => 'Nasi Goreng', 'harga' => 15000],
            ['nama' => 'Mie Ayam', 'harga' => 12000],
            ['nama' => 'Ayam Geprek', 'harga' => 18000],
            ['nama' => 'Bakso', 'harga' => 13000],
            ['nama' => 'Sate Ayam', 'harga' => 20000],
            ['nama' => 'Soto Ayam', 'harga' => 14000],
            ['nama' => 'Seblak', 'harga' => 10000],
            ['nama' => 'Nasi Uduk', 'harga' => 12000],
            ['nama' => 'Ayam Bakar', 'harga' => 22000],
            ['nama' => 'Mie Goreng', 'harga' => 13000],
        ];

        return view('menu.index', compact('menu'));
    }
}
