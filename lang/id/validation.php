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
    'attributes' => ['name' => 'nama'],
];