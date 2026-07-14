<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Tampilkan halaman beranda Komite SPKN.
     */
    public function index(): View
    {
        $stats = [
            ['value' => '2017', 'label' => 'Sejak dibentuk'],
            ['value' => '4', 'label' => 'Unsur komite'],
            ['value' => '7/8', 'label' => 'Tahap proses baku'],
        ];

        $revision = [
            'title' => 'Revisi SPKN 2022',
            'description' => 'Konsultasi dengan Pemerintah',
            'progress' => 7,
            'total' => 8,
        ];

        $menus = [
            ['label' => 'Beranda', 'url' => '#', 'active' => true],
            ['label' => 'Tentang Kami', 'url' => '#', 'dropdown' => true],
            ['label' => 'Proses Baku', 'url' => '#', 'dropdown' => true],
            ['label' => 'Produk dan Referensi', 'url' => '#', 'dropdown' => true],
            ['label' => 'Forum', 'url' => '#'],
            ['label' => 'Agenda', 'url' => '#'],
        ];

        return view('home.index', compact('stats', 'revision', 'menus'));
    }
}