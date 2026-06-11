<?php

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

use App\Models\User;
use Illuminate\Support\Facades\Auth;

// Path 1 — Auth::attempt() gagal (email/password salah)
test('authenticate gagal jika kredensial salah', function () {
    User::factory()->create([
        'email'    => 'mahasiswa@kampus.com',
        'password' => bcrypt('password123'),
        'role'     => 'student',
    ]);

    $result = Auth::attempt([
        'email'    => 'mahasiswa@kampus.com',
        'password' => 'passwordsalah',
    ]);

    expect($result)->toBeFalse();
});

// Path 2 — Auth::attempt() berhasil, role = admin
test('authenticate berhasil jika kredensial admin benar', function () {
    User::factory()->create([
        'email'    => 'admin@kampus.com',
        'password' => bcrypt('admin123'),
        'role'     => 'admin',
    ]);

    $result = Auth::attempt([
        'email'    => 'admin@kampus.com',
        'password' => 'admin123',
    ]);

    expect($result)->toBeTrue();
    expect(Auth::user()->role)->toBe('admin');
});

// Path 3 — Auth::attempt() berhasil, role = student
test('authenticate berhasil jika kredensial student benar', function () {
    User::factory()->create([
        'email'    => 'mahasiswa@kampus.com',
        'password' => bcrypt('password123'),
        'role'     => 'student',
    ]);

    $result = Auth::attempt([
        'email'    => 'mahasiswa@kampus.com',
        'password' => 'password123',
    ]);

    expect($result)->toBeTrue();
    expect(Auth::user()->role)->toBe('student');
});
