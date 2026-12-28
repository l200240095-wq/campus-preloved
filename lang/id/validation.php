<?php

return [
    'required' => ':attribute wajib diisi.',
    'required_with' => ':attribute wajib diisi.',
    'email' => ':attribute harus berupa email yang benar.',
    'unique' => ':attribute sudah digunakan.',
    'confirmed' => 'Konfirmasi :attribute tidak sama.',
    'current_password' => 'Password lama salah.',
    'min' => ['string' => ':attribute minimal :min karakter.', 'numeric' => ':attribute minimal :min.'],
    'max' => [
        'string' => ':attribute maksimal :max karakter.',
        'numeric' => ':attribute maksimal :max.',
        'file' => ':attribute maksimal :max KB.',
    ],
    'numeric' => ':attribute harus berupa angka.',
    'image' => ':attribute harus berupa gambar.',
    'mimes' => ':attribute harus berformat :values.',
    'uploaded' => ':attribute gagal diunggah. Coba file yang lebih kecil.',
    'regex' => 'Format :attribute salah. Gunakan angka saja, contoh 081234567890.',
    'in' => 'Pilihan :attribute tidak valid.',
    'exists' => 'Pilihan :attribute tidak ditemukan.',
    'attributes' => [
        'name' => 'nama', 'no_whatsapp' => 'nomor WhatsApp', 'category_id' => 'kategori',
        'nama_produk' => 'nama produk', 'current_password' => 'password lama',
    ],
];