<?php

return [
    // The first owner account is immutable through the admin user-management UI.
    'super_admin_id' => (int) env('FANHUB_SUPER_ADMIN_ID', 1),
];
