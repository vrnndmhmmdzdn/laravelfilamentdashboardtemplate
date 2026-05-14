<?php

$config = require base_path('vendor/spatie/laravel-medialibrary/config/media-library.php');

$config['prefix'] = env('MEDIA_PREFIX', 'media-assets');

return $config;
