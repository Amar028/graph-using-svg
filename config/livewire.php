<?php

return [
    'asset_url' => null,
    'app_url' => env('APP_URL', 'http://localhost'),
    'middleware_group' => 'web',
    'session_domain' => null,
    'bootstrap_dir' => 'bootstrap/livewire',
    'manifest_path' => null,
    'backbone_cache' => false,
    'pagination_views' => [
        'default' => 'livewire::bootstrap',
        'tailwind' => 'livewire::tailwind',
    ],
    'inject_assets' => true,
    'lazy_on_loaded' => false,
    'lock_logs' => false,
    'pretend_slax' => false,
    'test_asset_loading' => false,
    'navigate' => [
        'show_progress_bar' => true,
        'progress_bar_color' => '#0066cc',
    ],
];