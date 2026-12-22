<?php

return [
    'title' => 'Manajemen Pengguna',
    'subtitle' => 'Kelola akun Admin, Pengelola (Staff), dan Customer yang terdaftar di Sportiva.',
    'create_title' => 'Tambah Pengguna Baru',
    'create_subtitle' => 'Buat akun baru dan tentukan peran aksesnya.',
    'edit_title' => 'Ubah Data Pengguna',
    'edit_subtitle' => 'Perbarui informasi pengguna, peran akses, atau kata sandi bila perlu.',

    'tabs' => [
        'active' => 'Aktif (:count)',
        'archived' => 'Arsip (:count)',
    ],

    'filters' => [
        'search_label' => 'Cari pengguna',
        'search_placeholder' => 'Nama, email, atau nomor telepon...',
        'role_label' => 'Filter peran',
        'all_roles' => 'Semua peran',
    ],

    'fields' => [
        'name' => 'Nama lengkap',
        'email' => 'Alamat email',
        'phone' => 'Nomor telepon',
        'role' => 'Peran akun',
        'password' => 'Kata sandi',
        'password_confirmation' => 'Konfirmasi kata sandi',
        'current_password' => 'Kata sandi saat ini',
        'new_password' => 'Kata sandi baru',
        'created_at' => 'Terdaftar',
        'deleted_at' => 'Diarsipkan',
        'actions' => 'Aksi',
    ],

    'placeholders' => [
        'name' => 'Masukkan nama lengkap',
        'email' => 'nama@contoh.com',
        'phone' => 'Contoh: 081234567890 (opsional)',
        'password' => 'Minimal 8 karakter',
        'password_optional' => 'Kosongkan jika tidak mengubah kata sandi',
        'password_confirmation' => 'Ulangi kata sandi',
    ],

    'hints' => [
        'password_optional' => 'Biarkan kosong bila kata sandi pengguna tidak ingin diganti.',
        'self_role_locked' => 'Anda sedang mengubah akun sendiri. Peran Admin tidak dapat diturunkan dari sini.',
        'phone_empty' => 'Belum diisi',
        'you_badge' => 'Akun Anda',
    ],

    'actions' => [
        'add' => 'Tambah pengguna',
        'edit' => 'Ubah',
        'delete' => 'Arsipkan',
        'restore' => 'Pulihkan',
        'back_to_list' => 'Kembali ke daftar pengguna',
        'create_submit' => 'Simpan pengguna baru',
        'update_submit' => 'Simpan perubahan',
        'reset' => 'Reset',
    ],

    'confirm_delete' => [
        'title' => 'Arsipkan pengguna ini?',
        'text' => 'Akun :name (:email) akan dipindahkan ke tab Arsip dan tidak dapat masuk sampai dipulihkan.',
        'confirm_button' => 'Ya, arsipkan',
        'cancel_button' => 'Batal',
    ],

    'empty' => [
        'no_match_title' => 'Tidak ada pengguna yang cocok dengan filter saat ini.',
        'no_match_desc' => 'Coba ubah kata kunci pencarian atau atur ulang filter peran.',
        'no_active_title' => 'Belum ada pengguna aktif.',
        'no_active_desc' => 'Tambahkan pengguna pertama untuk mulai mengelola akses Sportiva.',
        'no_archived_title' => 'Tidak ada akun di arsip.',
        'no_archived_desc' => 'Akun yang dihapus sementara oleh Admin akan muncul di sini dan bisa dipulihkan.',
    ],

    'messages' => [
        'created' => 'Pengguna baru berhasil ditambahkan.',
        'updated' => 'Data pengguna berhasil diperbarui.',
        'deleted' => 'Pengguna berhasil dipindahkan ke arsip.',
        'restored' => 'Akun pengguna berhasil dipulihkan.',
        'cannot_delete_self' => 'Anda tidak dapat mengarsipkan akun yang sedang digunakan.',
        'cannot_demote_self' => 'Anda tidak dapat mengubah peran akun Admin Anda sendiri.',
    ],
];
