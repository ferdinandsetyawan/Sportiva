<?php

return [
    'title' => 'Facilities & Categories',
    'subtitle' => 'Manage sports courts, pilates studios, photos, locations, and hourly rates.',
    'create_title' => 'Add New Facility',
    'create_subtitle' => 'Register a new court or studio with its photo and standard hourly rate.',
    'edit_title' => 'Edit Facility',
    'edit_subtitle' => 'Update facility details, photo, active status, or hourly pricing.',
    'show_title' => 'Facility Details',
    'show_subtitle' => 'Overview of facility details, weekly operating hours, and maintenance blocks.',

    'switch' => [
        'facilities' => 'Facilities',
        'categories' => 'Sport Categories',
    ],

    'tabs' => [
        'active' => 'Active (:count)',
        'archived' => 'Archived (:count)',
    ],

    'filters' => [
        'search_label' => 'Search facilities',
        'search_placeholder' => 'Facility name, location, or address...',
        'category_label' => 'Sport type',
        'all_categories' => 'All categories',
        'location_label' => 'Location',
        'all_locations' => 'All locations',
        'min_price_label' => 'Min price (Rp)',
        'max_price_label' => 'Max price (Rp)',
        'day_label' => 'Operating day',
        'all_days' => 'All days',
        'hour_label' => 'Playing hour',
        'hour_placeholder' => 'HH:MM',
        'no_option_match' => 'No matching options.',
        'clear_selection' => 'Clear selection',
    ],

    'fields' => [
        'name' => 'Facility name',
        'category_id' => 'Sport category',
        'location' => 'Location / branch',
        'address' => 'Full address',
        'price_per_hour' => 'Standard hourly rate (Rp)',
        'capacity' => 'Player/guest capacity',
        'photo' => 'Facility photo',
        'description' => 'Description',
        'is_active' => 'Active status',
        'schedules_count' => 'Scheduled days',
        'actions' => 'Actions',
    ],

    'placeholders' => [
        'name' => 'Example: Arena Futsal Pro A',
        'location' => 'Example: South Jakarta',
        'address' => 'Street, number, district, city (optional)',
        'price_per_hour' => 'Example: 150000',
        'capacity' => 'Example: 10 (optional)',
        'description' => 'Describe court surface, lighting, or supporting amenities...',
    ],

    'hints' => [
        'photo_rules' => 'JPG, JPEG, PNG, or WEBP format. Max 2 MB.',
        'dropzone_title' => 'Drag & drop a photo here, or click to browse',
        'dropzone_active' => 'Drop the photo file here...',
        'selected_photo' => 'New photo preview',
        'clear_selected' => 'Clear selection',
        'invalid_file_type' => 'File must be JPG, JPEG, PNG, or WEBP.',
        'file_too_large' => 'Maximum file size is 2 MB.',
        'current_photo' => 'Current photo',
        'remove_photo' => 'Remove current photo',
        'is_active' => 'Enable so this facility appears in the customer catalog.',
        'no_photo' => 'No photo',
        'capacity_unit' => ':count people',
        'per_hour' => '/ hour',
        'price_from' => 'From',
        'peak_available' => 'Peak hour rates available',
    ],

    'status' => [
        'active' => 'Active',
        'inactive' => 'Inactive',
    ],

    'actions' => [
        'add' => 'Add facility',
        'view' => 'Details',
        'edit' => 'Edit',
        'delete' => 'Archive',
        'restore' => 'Restore',
        'back_to_list' => 'Back to facilities',
        'create_submit' => 'Save facility',
        'update_submit' => 'Save changes',
        'manage_schedules' => 'Manage schedules & peak rates',
        'add_maintenance' => 'Block maintenance slot',
        'view_slots' => 'View details & slots',
        'check_availability' => 'Check availability',
        'proceed_booking' => 'Proceed to booking',
        'reset' => 'Reset',
    ],

    'confirm_delete' => [
        'title' => 'Archive this facility?',
        'text' => 'Facility :name will move to the Archived tab and stay hidden from customers until restored.',
        'confirm_button' => 'Yes, archive',
        'cancel_button' => 'Cancel',
    ],

    'empty' => [
        'no_match_title' => 'No facilities match your filters.',
        'no_match_desc' => 'Try adjusting your search keywords, location, category, price range, or operating hour.',
        'no_active_title' => 'No active facilities yet.',
        'no_active_desc' => 'Add your first court or studio to start accepting bookings.',
        'no_archived_title' => 'No archived facilities.',
        'no_archived_desc' => 'Archived facilities appear here and can be restored anytime.',
        'no_schedules' => 'No operating schedules have been configured for this facility yet.',
        'no_maintenance' => 'No upcoming maintenance blocks for this facility.',
    ],

    'messages' => [
        'created' => 'New facility created successfully.',
        'updated' => 'Facility updated successfully.',
        'deleted' => 'Facility moved to archive.',
        'restored' => 'Facility restored successfully.',
        'cannot_delete_active' => 'This facility is still Active. Set it to Inactive first before archiving.',
    ],

    'categories' => [
        'title' => 'Sport Categories',
        'subtitle' => 'Manage the sports and studio categories available on Sportiva.',
        'create_title' => 'Add New Category',
        'create_subtitle' => 'Create a new sport category such as Futsal, Badminton, or Pilates.',
        'edit_title' => 'Edit Category',
        'edit_subtitle' => 'Update the category name, description, or active status.',

        'filters' => [
            'search_label' => 'Search categories',
            'search_placeholder' => 'Category name or description...',
        ],

        'fields' => [
            'name' => 'Category name',
            'description' => 'Description',
            'is_active' => 'Active status',
            'facilities_count' => 'Facilities',
            'actions' => 'Actions',
        ],

        'placeholders' => [
            'name' => 'Example: Futsal',
            'description' => 'Short summary of this sport category...',
        ],

        'hints' => [
            'is_active' => 'Inactive categories hide their facilities from the customer catalog.',
        ],

        'actions' => [
            'add' => 'Add category',
            'edit' => 'Edit',
            'delete' => 'Archive',
            'restore' => 'Restore',
            'back_to_list' => 'Back to categories',
            'create_submit' => 'Save category',
            'update_submit' => 'Save changes',
        ],

        'confirm_delete' => [
            'title' => 'Archive this category?',
            'text' => 'Category :name will move to the Archived tab until restored.',
            'confirm_button' => 'Yes, archive',
            'cancel_button' => 'Cancel',
        ],

        'empty' => [
            'no_match_title' => 'No categories match your search.',
            'no_match_desc' => 'Try a different keyword or reset the filter.',
            'no_active_title' => 'No active categories yet.',
            'no_active_desc' => 'Add your first sport category to organize facilities.',
            'no_archived_title' => 'No archived categories.',
            'no_archived_desc' => 'Archived categories appear here.',
        ],

        'messages' => [
            'created' => 'New category created successfully.',
            'updated' => 'Category updated successfully.',
            'deleted' => 'Category moved to archive.',
            'restored' => 'Category restored successfully.',
            'cannot_delete_active' => 'This category is still Active. Set it to Inactive first before archiving.',
            'cannot_delete_with_facilities' => 'This category cannot be archived while active facilities still use it.',
        ],
    ],

    'customer' => [
        'title' => 'Browse Facilities & Studios',
        'subtitle' => 'Find futsal courts, badminton halls, or pilates studios by location, hourly rate, and operating hours.',
        'detail_subtitle' => 'View full details, peak/off-peak rates, and hourly slot availability.',
        'back_to_catalog' => 'Back to facility catalog',
        'weekly_schedule_title' => 'Weekly Operating Hours & Pricing',
        'availability_title' => 'Daily Slot Availability',
        'select_date_label' => 'Select date',
        'summary_available' => ':count slots available',
        'summary_maintenance' => ':count maintenance blocks',
        'summary_past' => ':count slots passed',
        'past_date_blocked' => 'Past dates cannot be selected. Showing today\'s schedule instead.',
        'day_closed_title' => 'This facility is closed on the selected date.',
        'day_closed_desc' => 'Please pick another date or check the weekly operating hours.',
        'all_slots_passed_title' => 'All slots for today have already passed.',
        'all_slots_passed_desc' => 'All scheduled time slots for today have elapsed. Please choose tomorrow or another upcoming date.',
        'check_tomorrow' => 'Check tomorrow\'s slots',
        'no_available_slots_note' => 'No bookable slots remain on this date. Please select another date.',
        'slot_available' => 'Available',
        'slot_maintenance' => 'Maintenance',
        'slot_past' => 'Passed',
        'slot_peak' => 'Peak Hour',
        'slot_normal' => 'Standard',
        'booking_hook_note' => 'Booking checkout and Midtrans Snap payment will connect in the Booking module (Person 3).',
    ],
];
