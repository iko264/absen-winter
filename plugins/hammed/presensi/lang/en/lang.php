<?php

return [
    'plugin' => [
        'name' => 'Presensi Pegawai',
        'description' => 'Aplikasi presensi pegawai sederhana.',
    ],
    'permissions' => [
        'manage_employees' => 'Mengelola data pegawai',
    ],
    'navigation' => [
        'presensi' => 'Presensi',
        'employees' => 'Data Pegawai',
    ],
    'models' => [
        'general' => [
            'id' => 'ID',
            'created_at' => 'Dibuat',
            'updated_at' => 'Diperbarui',
        ],
        'employee' => [
            'nip' => 'NIP',
            'nama' => 'Nama Pegawai',
            'jabatan' => 'Jabatan',
            'email' => 'Email',
            'password' => 'Password',
        ],
    ],
];
