<?php

use App\Models\User;

// Centralized sidebar and upcoming-module registry so teammates replace placeholder routes in one place.
return [
    'modules' => [
        'facilities' => [
            'title_key' => 'sportiva.modules.facilities.title',
            'summary_key' => 'sportiva.modules.facilities.summary',
            'owner' => 'Orang 2',
            'roles' => [User::ROLE_ADMIN, User::ROLE_CUSTOMER],
            // TODO (Orang 2): Ganti placeholder ini ke route fasilitas/lapangan saat modul CRUD 1 selesai.
        ],
        'schedules' => [
            'title_key' => 'sportiva.modules.schedules.title',
            'summary_key' => 'sportiva.modules.schedules.summary',
            'owner' => 'Orang 2',
            'roles' => [User::ROLE_ADMIN, User::ROLE_STAFF],
            // TODO (Orang 2): Ganti placeholder ini ke route jadwal & maintenance saat modul CRUD 2 selesai.
        ],
        'bookings' => [
            'title_key' => 'sportiva.modules.bookings.title',
            'summary_key' => 'sportiva.modules.bookings.summary',
            'owner' => 'Orang 3',
            'roles' => [User::ROLE_ADMIN, User::ROLE_CUSTOMER],
            // TODO (Orang 3): Ganti placeholder ini ke route booking & pembayaran Midtrans saat CRUD 3 selesai.
        ],
        'check-in' => [
            'title_key' => 'sportiva.modules.check_in.title',
            'summary_key' => 'sportiva.modules.check_in.summary',
            'owner' => 'Orang 3',
            'roles' => [User::ROLE_STAFF],
            // TODO (Orang 3): Ganti placeholder ini ke route verifikasi check-in QR saat modul selesai.
        ],
        'feedback' => [
            'title_key' => 'sportiva.modules.feedback.title',
            'summary_key' => 'sportiva.modules.feedback.summary',
            'owner' => 'Orang 4',
            'roles' => [User::ROLE_ADMIN, User::ROLE_CUSTOMER],
            // TODO (Orang 4): Ganti placeholder ini ke route ulasan & feedback saat CRUD 4 selesai.
        ],
    ],

    'navigation' => [
        User::ROLE_ADMIN => [
            [
                'group_key' => 'sportiva.nav.groups.overview',
                'items' => [
                    [
                        'label_key' => 'sportiva.nav.dashboard',
                        'route' => 'admin.dashboard',
                        'active' => 'admin.dashboard',
                        'coming_soon' => false,
                    ],
                ],
            ],
            [
                'group_key' => 'sportiva.nav.groups.management',
                'items' => [
                    [
                        'label_key' => 'sportiva.nav.users',
                        'route' => 'admin.users.index',
                        'active' => 'admin.users.*',
                        'coming_soon' => false,
                    ],
                    [
                        'label_key' => 'sportiva.nav.facilities',
                        'route' => 'modules.show',
                        'params' => ['module' => 'facilities'],
                        'active_module' => 'facilities',
                        'coming_soon' => true,
                    ],
                    [
                        'label_key' => 'sportiva.nav.schedules',
                        'route' => 'modules.show',
                        'params' => ['module' => 'schedules'],
                        'active_module' => 'schedules',
                        'coming_soon' => true,
                    ],
                    [
                        'label_key' => 'sportiva.nav.bookings',
                        'route' => 'modules.show',
                        'params' => ['module' => 'bookings'],
                        'active_module' => 'bookings',
                        'coming_soon' => true,
                    ],
                    [
                        'label_key' => 'sportiva.nav.feedback',
                        'route' => 'modules.show',
                        'params' => ['module' => 'feedback'],
                        'active_module' => 'feedback',
                        'coming_soon' => true,
                    ],
                ],
            ],
            [
                'group_key' => 'sportiva.nav.groups.account',
                'items' => [
                    [
                        'label_key' => 'sportiva.nav.profile',
                        'route' => 'profile.edit',
                        'active' => 'profile.*',
                        'coming_soon' => false,
                    ],
                ],
            ],
        ],

        User::ROLE_STAFF => [
            [
                'group_key' => 'sportiva.nav.groups.overview',
                'items' => [
                    [
                        'label_key' => 'sportiva.nav.dashboard',
                        'route' => 'staff.dashboard',
                        'active' => 'staff.dashboard',
                        'coming_soon' => false,
                    ],
                ],
            ],
            [
                'group_key' => 'sportiva.nav.groups.operations',
                'items' => [
                    [
                        'label_key' => 'sportiva.nav.schedules',
                        'route' => 'modules.show',
                        'params' => ['module' => 'schedules'],
                        'active_module' => 'schedules',
                        'coming_soon' => true,
                    ],
                    [
                        'label_key' => 'sportiva.nav.check_in',
                        'route' => 'modules.show',
                        'params' => ['module' => 'check-in'],
                        'active_module' => 'check-in',
                        'coming_soon' => true,
                    ],
                ],
            ],
            [
                'group_key' => 'sportiva.nav.groups.account',
                'items' => [
                    [
                        'label_key' => 'sportiva.nav.profile',
                        'route' => 'profile.edit',
                        'active' => 'profile.*',
                        'coming_soon' => false,
                    ],
                ],
            ],
        ],

        User::ROLE_CUSTOMER => [
            [
                'group_key' => 'sportiva.nav.groups.overview',
                'items' => [
                    [
                        'label_key' => 'sportiva.nav.dashboard',
                        'route' => 'customer.dashboard',
                        'active' => 'customer.dashboard',
                        'coming_soon' => false,
                    ],
                ],
            ],
            [
                'group_key' => 'sportiva.nav.groups.booking',
                'items' => [
                    [
                        'label_key' => 'sportiva.nav.explore_facilities',
                        'route' => 'modules.show',
                        'params' => ['module' => 'facilities'],
                        'active_module' => 'facilities',
                        'coming_soon' => true,
                    ],
                    [
                        'label_key' => 'sportiva.nav.my_bookings',
                        'route' => 'modules.show',
                        'params' => ['module' => 'bookings'],
                        'active_module' => 'bookings',
                        'coming_soon' => true,
                    ],
                    [
                        'label_key' => 'sportiva.nav.feedback',
                        'route' => 'modules.show',
                        'params' => ['module' => 'feedback'],
                        'active_module' => 'feedback',
                        'coming_soon' => true,
                    ],
                ],
            ],
            [
                'group_key' => 'sportiva.nav.groups.account',
                'items' => [
                    [
                        'label_key' => 'sportiva.nav.profile',
                        'route' => 'profile.edit',
                        'active' => 'profile.*',
                        'coming_soon' => false,
                    ],
                ],
            ],
        ],
    ],
];
