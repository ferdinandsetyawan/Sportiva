<?php

return [
    'title' => 'Lapangan & Kategori',
    'subtitle' => 'Kelola data lapangan olahraga, studio pilates, foto, lokasi, dan tarif per jam.',
    'create_title' => 'Tambah Fasilitas Baru',
    'create_subtitle' => 'Tambahkan lapangan atau studio baru beserta foto dan tarif normal per jam.',
    'edit_title' => 'Ubah Data Fasilitas',
    'edit_subtitle' => 'Perbarui informasi, foto, status aktif, atau tarif lapangan.',
    'show_title' => 'Detail Fasilitas',
    'show_subtitle' => 'Ringkasan data fasilitas, jadwal operasional mingguan, dan slot maintenance.',

    'switch' => [
        'facilities' => 'Daftar Fasilitas',
        'categories' => 'Kategori Olahraga',
    ],

    'tabs' => [
        'active' => 'Aktif (:count)',
        'archived' => 'Arsip (:count)',
    ],

    'filters' => [
        'search_label' => 'Cari fasilitas',
        'search_placeholder' => 'Nama lapangan, lokasi, atau alamat...',
        'category_label' => 'Jenis olahraga',
        'all_categories' => 'Semua kategori',
        'location_label' => 'Lokasi',
        'all_locations' => 'Semua lokasi',
        'min_price_label' => 'Harga minimum (Rp)',
        'max_price_label' => 'Harga maksimum (Rp)',
        'day_label' => 'Hari operasional',
        'all_days' => 'Semua hari',
        'hour_label' => 'Jam main',
        'hour_placeholder' => 'HH:MM',
        'no_option_match' => 'Tidak ada pilihan yang cocok.',
        'clear_selection' => 'Hapus pilihan',
    ],

    'fields' => [
        'name' => 'Nama fasilitas',
        'category_id' => 'Kategori olahraga',
        'location' => 'Lokasi / cabang',
        'address' => 'Alamat lengkap',
        'price_per_hour' => 'Harga normal per jam (Rp)',
        'capacity' => 'Kapasitas pemain/peserta',
        'photo' => 'Foto fasilitas',
        'description' => 'Deskripsi',
        'is_active' => 'Status aktif',
        'schedules_count' => 'Hari terjadwal',
        'actions' => 'Aksi',
    ],

    'placeholders' => [
        'name' => 'Contoh: Arena Futsal Pro A',
        'location' => 'Contoh: Jakarta Selatan',
        'address' => 'Jalan, nomor, kecamatan, kota (opsional)',
        'price_per_hour' => 'Contoh: 150000',
        'capacity' => 'Contoh: 10 (opsional)',
        'description' => 'Jelaskan jenis lantai, pencahayaan, atau fasilitas pendukung...',
    ],

    'hints' => [
        'photo_rules' => 'Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.',
        'dropzone_title' => 'Seret & lepas foto di sini, atau klik untuk memilih',
        'dropzone_active' => 'Lepaskan file foto di sini...',
        'selected_photo' => 'Pratinjau foto baru',
        'clear_selected' => 'Batalkan pilihan',
        'invalid_file_type' => 'Format file harus JPG, JPEG, PNG, atau WEBP.',
        'file_too_large' => 'Ukuran file maksimal 2 MB.',
        'current_photo' => 'Foto saat ini',
        'remove_photo' => 'Hapus foto saat ini',
        'is_active' => 'Aktifkan agar fasilitas tampil pada katalog pencarian customer.',
        'no_photo' => 'Tanpa foto',
        'capacity_unit' => ':count orang',
        'per_hour' => '/ jam',
        'price_from' => 'Mulai dari',
        'peak_available' => 'Ada tarif peak hour',
    ],

    'status' => [
        'active' => 'Aktif',
        'inactive' => 'Nonaktif',
    ],

    'actions' => [
        'add' => 'Tambah fasilitas',
        'view' => 'Detail',
        'edit' => 'Ubah',
        'delete' => 'Arsipkan',
        'restore' => 'Pulihkan',
        'back_to_list' => 'Kembali ke daftar fasilitas',
        'create_submit' => 'Simpan fasilitas',
        'update_submit' => 'Simpan perubahan',
        'manage_schedules' => 'Atur jadwal & peak hour',
        'add_maintenance' => 'Blokir slot maintenance',
        'view_slots' => 'Lihat detail & jadwal',
        'check_availability' => 'Cek ketersediaan',
        'proceed_booking' => 'Lanjut ke booking',
        'reset' => 'Reset',
    ],

    'confirm_delete' => [
        'title' => 'Arsipkan fasilitas ini?',
        'text' => 'Fasilitas :name akan dipindahkan ke tab Arsip dan disembunyikan dari daftar customer sampai dipulihkan.',
        'confirm_button' => 'Ya, arsipkan',
        'cancel_button' => 'Batal',
    ],

    'empty' => [
        'no_match_title' => 'Tidak ada fasilitas yang sesuai filter.',
        'no_match_desc' => 'Coba ubah kata kunci pencarian, lokasi, kategori, harga, atau jam operasional.',
        'no_active_title' => 'Belum ada fasilitas aktif.',
        'no_active_desc' => 'Tambahkan lapangan atau studio pertama untuk mulai menerima reservasi.',
        'no_archived_title' => 'Tidak ada fasilitas di arsip.',
        'no_archived_desc' => 'Fasilitas yang diarsipkan akan tampil di sini dan dapat dipulihkan.',
        'no_schedules' => 'Belum ada jadwal operasional yang diatur untuk fasilitas ini.',
        'no_maintenance' => 'Belum ada jadwal maintenance mendatang untuk fasilitas ini.',
    ],

    'messages' => [
        'created' => 'Fasilitas baru berhasil ditambahkan.',
        'updated' => 'Data fasilitas berhasil diperbarui.',
        'deleted' => 'Fasilitas berhasil dipindahkan ke arsip.',
        'restored' => 'Fasilitas berhasil dipulihkan.',
        'cannot_delete_active' => 'Fasilitas masih berstatus Aktif. Ubah status menjadi Nonaktif terlebih dahulu sebelum mengarsipkan.',
    ],

    'categories' => [
        'title' => 'Kategori Olahraga',
        'subtitle' => 'Kelola jenis olahraga dan studio yang tersedia di Sportiva.',
        'create_title' => 'Tambah Kategori Baru',
        'create_subtitle' => 'Buat kategori olahraga baru seperti Futsal, Badminton, atau Pilates.',
        'edit_title' => 'Ubah Kategori',
        'edit_subtitle' => 'Perbarui nama, deskripsi, atau status aktif kategori.',

        'filters' => [
            'search_label' => 'Cari kategori',
            'search_placeholder' => 'Nama atau deskripsi kategori...',
        ],

        'fields' => [
            'name' => 'Nama kategori',
            'description' => 'Deskripsi',
            'is_active' => 'Status aktif',
            'facilities_count' => 'Jumlah fasilitas',
            'actions' => 'Aksi',
        ],

        'placeholders' => [
            'name' => 'Contoh: Futsal',
            'description' => 'Ringkasan singkat mengenai jenis olahraga ini...',
        ],

        'hints' => [
            'is_active' => 'Kategori nonaktif menyembunyikan fasilitasnya dari katalog customer.',
        ],

        'actions' => [
            'add' => 'Tambah kategori',
            'edit' => 'Ubah',
            'delete' => 'Arsipkan',
            'restore' => 'Pulihkan',
            'back_to_list' => 'Kembali ke daftar kategori',
            'create_submit' => 'Simpan kategori',
            'update_submit' => 'Simpan perubahan',
        ],

        'confirm_delete' => [
            'title' => 'Arsipkan kategori ini?',
            'text' => 'Kategori :name akan dipindahkan ke tab Arsip sampai dipulihkan.',
            'confirm_button' => 'Ya, arsipkan',
            'cancel_button' => 'Batal',
        ],

        'empty' => [
            'no_match_title' => 'Tidak ada kategori yang cocok.',
            'no_match_desc' => 'Coba ubah kata kunci pencarian atau atur ulang filter.',
            'no_active_title' => 'Belum ada kategori aktif.',
            'no_active_desc' => 'Tambahkan kategori olahraga pertama terlebih dahulu.',
            'no_archived_title' => 'Tidak ada kategori di arsip.',
            'no_archived_desc' => 'Kategori yang diarsipkan akan tampil di sini.',
        ],

        'messages' => [
            'created' => 'Kategori baru berhasil ditambahkan.',
            'updated' => 'Data kategori berhasil diperbarui.',
            'deleted' => 'Kategori berhasil dipindahkan ke arsip.',
            'restored' => 'Kategori berhasil dipulihkan.',
            'cannot_delete_active' => 'Kategori masih berstatus Aktif. Ubah status menjadi Nonaktif terlebih dahulu sebelum mengarsipkan.',
            'cannot_delete_with_facilities' => 'Kategori tidak dapat diarsipkan karena masih digunakan oleh fasilitas aktif.',
        ],
    ],

    'customer' => [
        'title' => 'Cari Lapangan & Studio',
        'subtitle' => 'Temukan lapangan futsal, badminton, atau studio pilates sesuai lokasi, harga, dan jam main.',
        'detail_subtitle' => 'Lihat info lengkap, tarif peak/off-peak, dan ketersediaan slot per jam.',
        'back_to_catalog' => 'Kembali ke katalog lapangan',
        'weekly_schedule_title' => 'Jadwal Operasional & Tarif Mingguan',
        'availability_title' => 'Ketersediaan Slot Harian',
        'select_date_label' => 'Pilih tanggal',
        'summary_available' => ':count slot tersedia',
        'summary_maintenance' => ':count slot maintenance',
        'summary_past' => ':count slot sudah lewat',
        'past_date_blocked' => 'Tanggal yang sudah lewat tidak dapat dipilih. Menampilkan jadwal hari ini.',
        'day_closed_title' => 'Fasilitas tutup pada tanggal ini.',
        'day_closed_desc' => 'Silakan pilih tanggal lain atau lihat jadwal operasional mingguan.',
        'all_slots_passed_title' => 'Semua slot untuk hari ini sudah lewat.',
        'all_slots_passed_desc' => 'Waktu bermain untuk hari ini sudah melewati jadwal yang tersedia. Silakan pilih tanggal besok atau hari lain.',
        'check_tomorrow' => 'Cek jadwal besok',
        'no_available_slots_note' => 'Belum ada slot yang bisa dibooking pada tanggal ini. Silakan pilih tanggal lain.',
        'slot_available' => 'Tersedia',
        'slot_maintenance' => 'Maintenance',
        'slot_past' => 'Sudah lewat',
        'slot_peak' => 'Peak Hour',
        'slot_normal' => 'Normal',
        'booking_hook_note' => 'Alur pemesanan dan pembayaran Midtrans Snap akan terhubung pada modul Booking (Orang 3).',
    ],
];
