<?php

use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('allows a registered TMJ 3C student to sign in with NIM', function () {
    $user = User::factory()->create([
        'email' => 'student@example.test',
        'password' => 'secret123',
        'role' => 'mahasiswa',
    ]);

    Mahasiswa::create([
        'user_id' => $user->id,
        'nim' => '2307413001',
        'nama' => 'Mahasiswa TMJ',
        'program_studi' => 'Teknik Multimedia Jaringan',
        'kelas' => 'TMJ 3C',
    ]);

    $this->post('/login', [
        'identity' => '2307413001',
        'password' => 'secret123',
    ])->assertRedirect('/dashboard');

    $this->assertAuthenticatedAs($user);
});

it('does not allow NIM login for a student outside TMJ 3C', function () {
    $user = User::factory()->create([
        'email' => 'other@example.test',
        'password' => 'secret123',
        'role' => 'mahasiswa',
    ]);

    Mahasiswa::create([
        'user_id' => $user->id,
        'nim' => '2307413999',
        'nama' => 'Mahasiswa Kelas Lain',
        'program_studi' => 'Teknik Multimedia Jaringan',
        'kelas' => 'TMJ 3B',
    ]);

    $this->post('/login', [
        'identity' => '2307413999',
        'password' => 'secret123',
    ])->assertSessionHasErrors('identity');

    $this->assertGuest();
});

it('keeps email login available for admin accounts', function () {
    $admin = User::factory()->create([
        'email' => 'admin@example.test',
        'password' => 'secret123',
        'role' => 'admin',
    ]);

    $this->post('/login', [
        'identity' => 'admin@example.test',
        'password' => 'secret123',
    ])->assertRedirect('/dashboard');

    $this->assertAuthenticatedAs($admin);
});


it('requires students to use their NIM instead of their email address', function () {
    $user = User::factory()->create([
        'email' => 'student2@example.test',
        'password' => 'secret123',
        'role' => 'mahasiswa',
    ]);

    Mahasiswa::create([
        'user_id' => $user->id,
        'nim' => '2307413002',
        'nama' => 'Mahasiswa TMJ',
        'program_studi' => 'Teknik Multimedia Jaringan',
        'kelas' => 'TMJ 3C',
    ]);

    $this->post('/login', [
        'identity' => 'student2@example.test',
        'password' => 'secret123',
    ])->assertSessionHasErrors('identity');

    $this->assertGuest();
});
