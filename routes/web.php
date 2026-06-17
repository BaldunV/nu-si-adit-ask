<?php

use Illuminate\Support\Facades\Route;
use App\Models\Hewan;

Route::get('/', function () {
    return view('welcome');
});

// Bagian 3 - Create Data
Route::get('/tambah-hewan', function () {
    $data = [
        ['nama_hewan' => 'Mochi', 'jenis' => 'Kucing', 'umur' => 2],
        ['nama_hewan' => 'Bruno', 'jenis' => 'Anjing', 'umur' => 4],
        ['nama_hewan' => 'Coco', 'jenis' => 'Kelinci', 'umur' => 1],
    ];

    foreach ($data as $item) {
        Hewan::create($item);
    }

    return 'Data berhasil ditambahkan';
});

// Bagian 4 - Read Data
Route::get('/hewan', function () {
    return Hewan::all();
});

// Bagian 5 - Update Data
Route::get('/update-hewan', function () {
    $hewan = Hewan::find(1);

    if (!$hewan) {
        return 'Data dengan id=1 tidak ditemukan';
    }

    $hewan->update([
        'nama_hewan' => 'Mochi Putih',
        'jenis' => 'Kucing Persia',
        'umur' => 3,
    ]);

    return 'Data berhasil diupdate';
});

// Bagian 6 - Delete Data
Route::get('/hapus-hewan', function () {
    $deleted = Hewan::destroy(5); // ganti sesuai id yang masih ada di tabel

    if (!$deleted) {
        return 'Data tidak ditemukan';
    }

    return 'Data berhasil dihapus';
});

Route::get('/hewan', function () {
    $hewan = Hewan::all();

    $html = '<h2>Data Hewan Peliharaan</h2>';
    $html .= '<table border="1" cellpadding="8" cellspacing="0">';
    $html .= '<tr><th>ID</th><th>Nama Hewan</th><th>Jenis</th><th>Umur</th></tr>';

    foreach ($hewan as $h) {
        $html .= '<tr>';
        $html .= '<td>' . $h->id . '</td>';
        $html .= '<td>' . $h->nama_hewan . '</td>';
        $html .= '<td>' . $h->jenis . '</td>';
        $html .= '<td>' . $h->umur . '</td>';
        $html .= '</tr>';
    }

    $html .= '</table>';

    return $html;
});