<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Pesan Validasi (Bahasa Indonesia)
    |--------------------------------------------------------------------------
    | Hanya aturan yang dipakai aplikasi. Aturan lain kembali ke bahasa Inggris.
    */

    'after_or_equal' => ':attribute harus berupa tanggal setelah atau sama dengan :date.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'date' => ':attribute bukan tanggal yang valid.',
    'email' => ':attribute harus berupa alamat email yang valid.',
    'exists' => ':attribute yang dipilih tidak valid.',
    'in' => ':attribute yang dipilih tidak valid.',
    'integer' => ':attribute harus berupa bilangan bulat.',
    'max' => [
        'numeric' => ':attribute tidak boleh lebih dari :max.',
        'string' => ':attribute tidak boleh lebih dari :max karakter.',
    ],
    'min' => [
        'numeric' => ':attribute minimal :min.',
        'string' => ':attribute minimal :min karakter.',
    ],
    'numeric' => ':attribute harus berupa angka.',
    'required' => ':attribute wajib diisi.',
    'required_with' => ':attribute wajib diisi bila :values diisi.',
    'string' => ':attribute harus berupa teks.',
    'unique' => ':attribute sudah digunakan.',

    'attributes' => [
        'name' => 'nama',
        'email' => 'email',
        'password' => 'kata sandi',
        'role' => 'peran',
        'kode_barang' => 'kode barang',
        'nama_barang' => 'nama barang',
        'kategori' => 'kategori',
        'satuan' => 'satuan',
        'stok' => 'stok',
        'stok_minimal' => 'stok minimal',
        'product_id' => 'bahan baku',
        'jumlah' => 'jumlah',
        'supplier' => 'supplier',
        'keterangan' => 'keterangan',
        'nama_kategori' => 'nama kategori',
        'deskripsi' => 'deskripsi',
        'start_date' => 'tanggal awal',
        'end_date' => 'tanggal akhir',
        'current_password' => 'kata sandi saat ini',
        'new_password' => 'kata sandi baru',
    ],

];
