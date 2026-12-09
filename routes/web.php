<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Data guru: ganti dengan data asli nanti
$daftarGuru = [
    ['nama' => 'pak Bintang', 'mapel' => 'backend'],
    ['nama' => 'pak andi', 'mapel' => 'figma'],
    ['nama' => 'bu lisye', 'mapel' => 'android studio'],
    ['nama' => 'bu suminar', 'mapel' => 'BRD'],
];

Route::get('/', fn () => redirect('/dashboard'));

Route::get('/dashboard', function () use ($daftarGuru) {
    return view('dashboard', [
        'jumlahGuru'  => count($daftarGuru),
        'jumlahMapel' => count(array_unique(array_column($daftarGuru, 'mapel'))),
        'jumlahSiswa' => 250,
    ]);
});

Route::get('/guru', function () use ($daftarGuru) {
    return view('guru', ['daftarGuru' => $daftarGuru]);
});

Route::get('/about', function () {
    return view('about', [
        'nama'    => 'Eulis Srinoviani',
        'kelas'   => 'XI PPLG 1',
        'jurusan' => 'PPLG',
    ]);
});

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', function (Request $request) {
    $data = $request->validate([
        'email'    => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($data)) {
        $request->session()->regenerate();
        return redirect('/dashboard');
    }

    return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
})->name('proses_login');