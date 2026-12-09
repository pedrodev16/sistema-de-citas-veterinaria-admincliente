<?php

return [
    // ISO-8601 weekdays: Monday=1 ... Sunday=7. Clinic hours use 24-hour time.
    'days' => [1, 2, 3, 4, 5, 6],
    'opens' => env('CLINIC_OPENS', '08:00'),
    'closes' => env('CLINIC_CLOSES', '17:00'),
    'slot_minutes' => (int) env('CLINIC_SLOT_MINUTES', 30),
];
