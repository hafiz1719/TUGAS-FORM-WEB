<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/form');
});

Route::get('/form', function () {
    return view('form');
});

Route::get('/table', function () {
    // Data statis untuk tabel
    $mahasiswa = [
        ['nama' => 'Ahmad', 'email' => 'ahmad@email.com', 'jurusan' => 'TI'],
        ['nama' => 'Siti', 'email' => 'siti@email.com', 'jurusan' => 'SI'],
        ['nama' => 'Budi', 'email' => 'budi@email.com', 'jurusan' => 'MI']
    ];
    
    return view('table', ['data' => $mahasiswa]);
});

<!DOCTYPE html>
<html>
<head>
    <title>Form Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4">Form Mahasiswa</h2>
        
        <form>
            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" class="form-control" placeholder="Masukkan nama">
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" placeholder="Masukkan email">
            </div>

            <div class="mb-3">
                <label class="form-label">Jurusan</label>
                <select class="form-select">
                    <option>Pilih Jurusan</option>
                    <option>Teknik Informatika</option>
                    <option>Sistem Informasi</option>
                    <option>Manajemen Informatika</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="/table" class="btn btn-secondary">Lihat Tabel</a>
        </form>
    </div>
</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4">Data Mahasiswa</h2>
        
        <a href="/form" class="btn btn-primary mb-3">Kembali ke Form</a>

        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Jurusan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item['nama'] }}</td>
                    <td>{{ $item['email'] }}</td>
                    <td>{{ $item['jurusan'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>