<?php

return [
    'days' => [
        'monday' => 'Senin',
        'tuesday' => 'Selasa',
        'wednesday' => 'Rabu',
        'thursday' => 'Kamis',
        'friday' => 'Jumat',
        'saturday' => 'Sabtu',
        'sunday' => 'Minggu',
    ],

    'switch' => [
        'schedules' => 'Jam Operasional & Peak Hour',
        'maintenance' => 'Slot Maintenance',
    ],

    'title' => 'Jadwal Operasional & Peak Hour',
    'subtitle' => 'Atur jam buka/tutup per hari serta tarif khusus peak hour untuk setiap lapangan.',
    'create_title' => 'Tambah Jadwal Operasional',
    'create_subtitle' => 'Tentukan jam buka, jam tutup, dan aturan peak hour opsional untuk satu hari.',
    'edit_title' => 'Ubah Jadwal Operasional',
    'edit_subtitle' => 'Sesuaikan jam operasional atau tarif peak hour lapangan.',

    'filters' => [
        'facility_label' => 'Fasilitas',
        'all_facilities' => 'Semua fasilitas',
        'facility_search_placeholder' => 'Ketik untuk cari atau pilih fasilitas...',
        'no_facility_match' => 'Fasilitas tidak ditemukan.',
        'clear_facility' => 'Hapus pilihan fasilitas',
        'day_label' => 'Hari',
        'all_days' => 'Semua hari',
    ],

    'fields' => [
        'facility_id' => 'Fasilitas lapangan',
        'day_of_week' => 'Hari',
        'is_open' => 'Buka pada hari ini',
        'open_time' => 'Jam buka',
        'close_time' => 'Jam tutup',
        'peak_start_time' => 'Mulai peak hour',
        'peak_end_time' => 'Selesai peak hour',
        'peak_price_per_hour' => 'Harga peak hour per jam (Rp)',
        'operating_hours' => 'Jam operasional',
        'peak_rule' => 'Aturan peak hour',
        'status' => 'Status',
        'actions' => 'Aksi',
    ],

    'placeholders' => [
        'peak_price_per_hour' => 'Contoh: 210000',
    ],

    'hints' => [
        'is_open' => 'Matikan jika lapangan libur/tutup rutin pada hari tersebut.',
        'peak_section_title' => 'Aturan Peak Hour (Opsional)',
        'peak_section_desc' => 'Isi ketiga kolom peak hour secara lengkap jika hari ini memiliki tarif jam ramai, atau kosongkan semuanya untuk memakai tarif normal sepanjang hari.',
        'standard_only' => 'Tarif normal saja',
        'peak_price_format' => 'Rp :price / jam',
    ],

    'badges' => [
        'open' => 'Buka',
        'closed' => 'Tutup',
        'peak_active' => 'Peak Hour',
    ],

    'actions' => [
        'add' => 'Tambah jadwal',
        'edit' => 'Ubah',
        'delete' => 'Hapus',
        'back_to_list' => 'Kembali ke daftar jadwal',
        'create_submit' => 'Simpan jadwal',
        'update_submit' => 'Simpan perubahan',
        'reset' => 'Reset',
    ],

    'confirm_delete' => [
        'title' => 'Hapus jadwal operasional ini?',
        'text' => 'Jadwal hari :day untuk :facility akan dihapus.',
        'confirm_button' => 'Ya, hapus',
        'cancel_button' => 'Batal',
    ],

    'empty' => [
        'no_match_title' => 'Tidak ada jadwal yang cocok dengan filter.',
        'no_match_desc' => 'Coba ganti pilihan fasilitas atau hari.',
        'no_data_title' => 'Belum ada jadwal operasional.',
        'no_data_desc' => 'Tambahkan jadwal hari pertama agar slot lapangan dapat ditampilkan.',
    ],

    'messages' => [
        'created' => 'Jadwal operasional berhasil ditambahkan.',
        'updated' => 'Jadwal operasional berhasil diperbarui.',
        'deleted' => 'Jadwal operasional berhasil dihapus.',
    ],

    'validation' => [
        'duplicate_day' => 'Jadwal untuk fasilitas dan hari tersebut sudah terdaftar.',
        'min_one_hour' => 'Durasi jam operasional minimal 1 jam.',
        'peak_end_after_start' => 'Jam selesai peak hour harus setelah jam mulai peak hour.',
        'peak_outside_hours' => 'Rentang peak hour harus berada di dalam jam operasional (jam buka sampai jam tutup).',
        'overlap' => 'Slot maintenance bentrok dengan jadwal maintenance lain pada tanggal dan lapangan yang sama.',
    ],

    'maintenance' => [
        'title' => 'Slot Maintenance',
        'subtitle' => 'Blokir jam tertentu saat lapangan sedang diperbaiki atau dibersihkan agar tidak dapat dipesan.',
        'create_title' => 'Tambah Blokir Maintenance',
        'create_subtitle' => 'Tentukan lapangan, tanggal, rentang jam, dan alasan penutupan sementara.',
        'edit_title' => 'Ubah Slot Maintenance',
        'edit_subtitle' => 'Perbarui tanggal, waktu, atau alasan maintenance.',

        'filters' => [
            'facility_label' => 'Fasilitas',
            'all_facilities' => 'Semua fasilitas',
            'scope_label' => 'Rentang daftar',
            'scope_upcoming' => 'Mendatang (hari ini ke depan)',
            'scope_all' => 'Semua riwayat',
            'date_label' => 'Tanggal spesifik',
        ],

        'fields' => [
            'facility_id' => 'Fasilitas lapangan',
            'maintenance_date' => 'Tanggal maintenance',
            'start_time' => 'Jam mulai',
            'end_time' => 'Jam selesai',
            'reason' => 'Alasan maintenance',
            'created_by' => 'Dicatat oleh',
            'actions' => 'Aksi',
        ],

        'placeholders' => [
            'reason' => 'Contoh: Perbaikan rumput sintetis dan jaring gawang',
        ],

        'actions' => [
            'add' => 'Blokir slot',
            'edit' => 'Ubah',
            'delete' => 'Hapus',
            'back_to_list' => 'Kembali ke daftar maintenance',
            'create_submit' => 'Simpan blokir maintenance',
            'update_submit' => 'Simpan perubahan',
        ],

        'confirm_delete' => [
            'title' => 'Hapus blokir maintenance ini?',
            'text' => 'Slot pada :facility tanggal :date (:start - :end) akan dibuka kembali.',
            'confirm_button' => 'Ya, hapus',
            'cancel_button' => 'Batal',
        ],

        'empty' => [
            'no_match_title' => 'Tidak ada slot maintenance yang sesuai filter.',
            'no_match_desc' => 'Coba ubah filter fasilitas, tanggal, atau pilih "Semua riwayat".',
            'no_data_title' => 'Belum ada blokir maintenance.',
            'no_data_desc' => 'Tambahkan blokir slot jika ada lapangan yang memerlukan perbaikan.',
        ],

        'messages' => [
            'created' => 'Slot maintenance berhasil ditambahkan.',
            'updated' => 'Slot maintenance berhasil diperbarui.',
            'deleted' => 'Slot maintenance berhasil dihapus.',
        ],
    ],
];
