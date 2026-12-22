<?php
return [
    // mock | live — live requires separate explicit approval and credentials.
    'mode' => env('INTEGRATIONS_MODE', 'mock'),
];
