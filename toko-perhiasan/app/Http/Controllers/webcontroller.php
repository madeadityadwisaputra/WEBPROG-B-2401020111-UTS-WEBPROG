<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WebController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function katalog()
    {
        // Data perhiasan TANPA database
        $perhiasan = [
            [
                'nama' => 'Cincin Emas 24K',
                'harga' => '2500000',
                'gambar' => 'cincin.jpg',
                'deskripsi' => 'Cincin emas 24 karat premium.'
            ],
            [
                'nama' => 'Kalung Berlian',
                'harga' => '4300000',
                'gambar' => 'kalung.jpg',
                'deskripsi' => 'Kalung berlian mewah kualitas terbaik.'
            ],
            [
                'nama' => 'Gelang Perak',
                'harga' => '1900000',
                'gambar' => 'gelang.jpg',
                'deskripsi' => 'Gelang perak elegan untuk sehari-hari.'
            ],
            [
                'nama' => 'Bros Emas',
                'harga' => '800000',
                'gambar' => 'bros.jpg',
                'deskripsi' => 'Bros emas sangat cocok digunakan para wanita.'
            ],
            [
                'nama' => 'Anating Berlian',
                'harga' => '2500000',
                'gambar' => 'anting.jpg',
                'deskripsi' => 'Anting berlian yang sangat elegan.'
            ],
            [
                'nama' => 'Cincin Berlian',
                'harga' => '3500000',
                'gambar' => 'cincin berlian.jpg',
                'deskripsi' => 'Cincin berlian sangat elegan dan mempesona.'
            ]
        ];

        return view('katalog', compact('perhiasan'));
    }
}
