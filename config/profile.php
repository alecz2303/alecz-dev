<?php

return [
    'name' => 'Alejandro Fedle Rueda Jiménez',
    'brand' => 'Alecz',
    'contact' => [
        'whatsapp' => env('PORTFOLIO_WHATSAPP') ?: '+52 961 112 0913',
        'whatsapp_display' => env('PORTFOLIO_WHATSAPP_DISPLAY') ?: '961 112 0913',
        'email' => env('PORTFOLIO_EMAIL'),
    ],
    'cv' => [
        'path' => env('PORTFOLIO_CV_PATH'),
    ],
];
