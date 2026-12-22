<?php

return [
    'title' => 'User Management',
    'subtitle' => 'Manage Admin, Venue Staff, and Customer accounts registered in Sportiva.',
    'create_title' => 'Add New User',
    'create_subtitle' => 'Create an account and assign its access role.',
    'edit_title' => 'Edit User',
    'edit_subtitle' => 'Update account details, assigned role, or set a new password if needed.',

    'tabs' => [
        'active' => 'Active (:count)',
        'archived' => 'Archived (:count)',
    ],

    'filters' => [
        'search_label' => 'Search users',
        'search_placeholder' => 'Name, email, or phone number...',
        'role_label' => 'Filter by role',
        'all_roles' => 'All roles',
    ],

    'fields' => [
        'name' => 'Full name',
        'email' => 'Email address',
        'phone' => 'Phone number',
        'role' => 'Account role',
        'password' => 'Password',
        'password_confirmation' => 'Confirm password',
        'current_password' => 'Current password',
        'new_password' => 'New password',
        'created_at' => 'Registered',
        'deleted_at' => 'Archived',
        'actions' => 'Actions',
    ],

    'placeholders' => [
        'name' => 'Enter full name',
        'email' => 'name@example.com',
        'phone' => 'Example: 081234567890 (optional)',
        'password' => 'At least 8 characters',
        'password_optional' => 'Leave blank to keep current password',
        'password_confirmation' => 'Re-enter password',
    ],

    'hints' => [
        'password_optional' => 'Leave blank if you do not want to change the user password.',
        'self_role_locked' => 'You are editing your own account. Your Admin role cannot be downgraded here.',
        'phone_empty' => 'Not provided',
        'you_badge' => 'You',
    ],

    'actions' => [
        'add' => 'Add user',
        'edit' => 'Edit',
        'delete' => 'Archive',
        'restore' => 'Restore',
        'back_to_list' => 'Back to user list',
        'create_submit' => 'Create user',
        'update_submit' => 'Save changes',
        'reset' => 'Reset',
    ],

    'confirm_delete' => [
        'title' => 'Archive this user?',
        'text' => ':name (:email) will move to the Archived tab and cannot sign in until restored.',
        'confirm_button' => 'Archive user',
        'cancel_button' => 'Cancel',
    ],

    'empty' => [
        'no_match_title' => 'No users match your current filters.',
        'no_match_desc' => 'Try a different search term or reset the role filter.',
        'no_active_title' => 'No active users yet.',
        'no_active_desc' => 'Add a user account to start managing Sportiva access.',
        'no_archived_title' => 'No archived accounts.',
        'no_archived_desc' => 'Accounts archived by an Admin appear here and can be restored anytime.',
    ],

    'messages' => [
        'created' => 'New user account created.',
        'updated' => 'User account updated.',
        'deleted' => 'User account moved to archive.',
        'restored' => 'User account restored.',
        'cannot_delete_self' => 'You cannot archive the account you are currently signed in with.',
        'cannot_demote_self' => 'You cannot change your own Admin role.',
    ],
];
