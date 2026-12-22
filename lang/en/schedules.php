<?php

return [
    'days' => [
        'monday' => 'Monday',
        'tuesday' => 'Tuesday',
        'wednesday' => 'Wednesday',
        'thursday' => 'Thursday',
        'friday' => 'Friday',
        'saturday' => 'Saturday',
        'sunday' => 'Sunday',
    ],

    'switch' => [
        'schedules' => 'Operating Hours & Peak Pricing',
        'maintenance' => 'Maintenance Slots',
    ],

    'title' => 'Operating Schedules & Peak Pricing',
    'subtitle' => 'Configure daily opening/closing hours and peak-hour pricing rules for each facility.',
    'create_title' => 'Add Operating Schedule',
    'create_subtitle' => 'Set opening hours, closing hours, and optional peak pricing for one day.',
    'edit_title' => 'Edit Operating Schedule',
    'edit_subtitle' => 'Adjust daily operating hours or peak-hour rate.',

    'filters' => [
        'facility_label' => 'Facility',
        'all_facilities' => 'All facilities',
        'facility_search_placeholder' => 'Type to search or select a facility...',
        'no_facility_match' => 'No matching facility found.',
        'clear_facility' => 'Clear selected facility',
        'day_label' => 'Day',
        'all_days' => 'All days',
    ],

    'fields' => [
        'facility_id' => 'Facility',
        'day_of_week' => 'Day of week',
        'is_open' => 'Open on this day',
        'open_time' => 'Opening time',
        'close_time' => 'Closing time',
        'peak_start_time' => 'Peak start time',
        'peak_end_time' => 'Peak end time',
        'peak_price_per_hour' => 'Peak hourly rate (Rp)',
        'operating_hours' => 'Operating hours',
        'peak_rule' => 'Peak pricing rule',
        'status' => 'Status',
        'actions' => 'Actions',
    ],

    'placeholders' => [
        'peak_price_per_hour' => 'Example: 210000',
    ],

    'hints' => [
        'is_open' => 'Turn off if this facility is routinely closed on this day.',
        'peak_section_title' => 'Peak Hour Rule (Optional)',
        'peak_section_desc' => 'Fill all three peak fields if this day uses peak-hour pricing, or leave them all blank to use the standard rate all day.',
        'standard_only' => 'Standard rate only',
        'peak_price_format' => 'Rp :price / hour',
    ],

    'badges' => [
        'open' => 'Open',
        'closed' => 'Closed',
        'peak_active' => 'Peak Hour',
    ],

    'actions' => [
        'add' => 'Add schedule',
        'edit' => 'Edit',
        'delete' => 'Delete',
        'back_to_list' => 'Back to schedules',
        'create_submit' => 'Save schedule',
        'update_submit' => 'Save changes',
        'reset' => 'Reset',
    ],

    'confirm_delete' => [
        'title' => 'Delete this operating schedule?',
        'text' => 'The :day schedule for :facility will be removed.',
        'confirm_button' => 'Yes, delete',
        'cancel_button' => 'Cancel',
    ],

    'empty' => [
        'no_match_title' => 'No schedules match your filters.',
        'no_match_desc' => 'Try selecting a different facility or day.',
        'no_data_title' => 'No operating schedules yet.',
        'no_data_desc' => 'Add a daily schedule so hourly slots can be generated.',
    ],

    'messages' => [
        'created' => 'Operating schedule added successfully.',
        'updated' => 'Operating schedule updated successfully.',
        'deleted' => 'Operating schedule deleted successfully.',
    ],

    'validation' => [
        'duplicate_day' => 'A schedule for this facility and day already exists.',
        'min_one_hour' => 'Operating hours must span at least 1 hour.',
        'peak_end_after_start' => 'Peak end time must be after peak start time.',
        'peak_outside_hours' => 'Peak hours must fall within the operating hours (opening to closing time).',
        'overlap' => 'This maintenance block overlaps with another block for the same facility and date.',
    ],

    'maintenance' => [
        'title' => 'Maintenance Slots',
        'subtitle' => 'Block specific hours while a facility is being repaired or cleaned so customers cannot book them.',
        'create_title' => 'Add Maintenance Block',
        'create_subtitle' => 'Specify the facility, date, time window, and reason for the temporary closure.',
        'edit_title' => 'Edit Maintenance Block',
        'edit_subtitle' => 'Update the date, time window, or maintenance reason.',

        'filters' => [
            'facility_label' => 'Facility',
            'all_facilities' => 'All facilities',
            'scope_label' => 'Date scope',
            'scope_upcoming' => 'Upcoming (today onwards)',
            'scope_all' => 'All history',
            'date_label' => 'Specific date',
        ],

        'fields' => [
            'facility_id' => 'Facility',
            'maintenance_date' => 'Maintenance date',
            'start_time' => 'Start time',
            'end_time' => 'End time',
            'reason' => 'Maintenance reason',
            'created_by' => 'Recorded by',
            'actions' => 'Actions',
        ],

        'placeholders' => [
            'reason' => 'Example: Synthetic turf repair and goal net replacement',
        ],

        'actions' => [
            'add' => 'Block slot',
            'edit' => 'Edit',
            'delete' => 'Delete',
            'back_to_list' => 'Back to maintenance slots',
            'create_submit' => 'Save maintenance block',
            'update_submit' => 'Save changes',
        ],

        'confirm_delete' => [
            'title' => 'Delete this maintenance block?',
            'text' => 'Slots on :facility for :date (:start - :end) will reopen.',
            'confirm_button' => 'Yes, delete',
            'cancel_button' => 'Cancel',
        ],

        'empty' => [
            'no_match_title' => 'No maintenance blocks match your filters.',
            'no_match_desc' => 'Try changing the facility, date, or switching to "All history".',
            'no_data_title' => 'No maintenance blocks yet.',
            'no_data_desc' => 'Add a block whenever a court or studio needs repair.',
        ],

        'messages' => [
            'created' => 'Maintenance block added successfully.',
            'updated' => 'Maintenance block updated successfully.',
            'deleted' => 'Maintenance block deleted successfully.',
        ],
    ],
];
