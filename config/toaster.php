<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default Toast Position
    |--------------------------------------------------------------------------
    |
    | This option controls the default position where toast notifications will
    | appear on the screen. Available options are:
    |
    | - "top-right"
    | - "top-left" 
    | - "top-center"
    | - "bottom-right"
    | - "bottom-left"
    | - "bottom-center"
    |
    */
    'position' => env('TOASTER_POSITION', 'top-right'),

    /*
    |--------------------------------------------------------------------------
    | Default Timeout
    |--------------------------------------------------------------------------
    |
    | This option controls how long (in milliseconds) toast notifications
    | will remain visible before automatically disappearing. Set to 0
    | to disable auto-hide functionality.
    |
    */
    'timeout' => env('TOASTER_TIMEOUT', 3000),

    /*
    |--------------------------------------------------------------------------
    | Animation Type
    |--------------------------------------------------------------------------
    |
    | This option controls the animation type for toast notifications.
    | Available options are:
    |
    | - "fade"
    | - "slide"
    | - "zoom"
    | - "bounce"
    | - "flip"
    |
    | Note: This is used by the built-in CSS implementation. If you're using
    | a third-party toast library, this option may be ignored.
    |
    */
    'animation' => env('TOASTER_ANIMATION', 'fade'),

    /*
    |--------------------------------------------------------------------------
    | Enable Debug Mode
    |--------------------------------------------------------------------------
    |
    | When enabled, toast messages will also be logged to the browser console
    | for debugging purposes. This is helpful during development.
    |
    */
    'debug' => env('TOASTER_DEBUG', env('APP_DEBUG', false)),

    /*
    |--------------------------------------------------------------------------
    | Maximum Toasts
    |--------------------------------------------------------------------------
    |
    | Maximum number of toast notifications that can be displayed simultaneously.
    | When this limit is reached, older toasts will be removed first.
    |
    */
    'max_toasts' => env('TOASTER_MAX_TOASTS', 5),

    /*
    |--------------------------------------------------------------------------
    | Toast Styles
    |--------------------------------------------------------------------------
    |
    | Custom CSS classes and styles for different toast types. These can be
    | customized to match your application's design system.
    |
    */
    'styles' => [
        'success' => [
            'background' => '#10b981',
            'color' => '#ffffff',
            'icon' => '✓',
        ],
        'error' => [
            'background' => '#ef4444',
            'color' => '#ffffff',
            'icon' => '✕',
        ],
        'warning' => [
            'background' => '#f59e0b',
            'color' => '#ffffff',
            'icon' => '⚠',
        ],
        'info' => [
            'background' => '#3b82f6',
            'color' => '#ffffff',
            'icon' => 'ℹ',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Auto-Include Views
    |--------------------------------------------------------------------------
    |
    | When enabled, the toast view will be automatically included in your
    | application layout. You can disable this and manually include the view
    | using @include('toaster::toast') in your layouts.
    |
    */
    'auto_include' => env('TOASTER_AUTO_INCLUDE', false),

    /*
    |--------------------------------------------------------------------------
    | Session Key
    |--------------------------------------------------------------------------
    |
    | The session key used to store toast messages. You can change this if
    | it conflicts with other packages in your application.
    |
    */
    'session_key' => 'toasts',

    /*
    |--------------------------------------------------------------------------
    | API Response Format
    |--------------------------------------------------------------------------
    |
    | When using the package with API responses, this controls the format
    | of the toast data that gets included in JSON responses.
    |
    */
    'api_format' => [
        'include_in_response' => env('TOASTER_API_INCLUDE', false),
        'response_key' => 'toasts',
    ],
];
