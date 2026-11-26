<?php

return [
    'drive' => [

        'credentials' => env(
            'GOOGLE_DRIVE_CREDENTIALS'
        ),

        'folder_id' => env(
            'GOOGLE_DRIVE_FOLDER_ID'
        ),

    ],
];
