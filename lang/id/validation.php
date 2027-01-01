<?php

return [
    'required' => ':Attribute wajib diisi.',
    'string' => ':Attribute harus berupa teks.',
    'email' => ':Attribute harus berupa alamat email yang valid.',
    'lowercase' => ':Attribute harus menggunakan huruf kecil.',
    'unique' => ':Attribute sudah digunakan.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'min' => ['string' => ':Attribute minimal :min karakter.'],
    'max' => [
        'string' => ':Attribute maksimal :max karakter.',
        'file' => ':Attribute maksimal :max KB.',
    ],
    'image' => ':Attribute harus berupa gambar.',
    'mimes' => ':Attribute harus berformat: :values.',
    'uploaded' => ':Attribute gagal diunggah.',
    'url' => ':Attribute harus berupa alamat http atau https yang valid.',
    'in' => 'Pilihan :attribute tidak valid.',
    'attributes' => ['name' => 'nama', 'title' => 'judul', 'url' => 'alamat', 'current_password' => 'password saat ini'],
    'current_password' => 'Password saat ini salah.',
];