<?php
// Simple autoloader for BPM classes
spl_autoload_register(function($class) {
    if(strpos($class, 'BPM_') === 0) {
        $file = plugin_dir_path(__DIR__) . 'classes/class-' . strtolower(str_replace('_', '-', $class)) . '.php';
        if(file_exists($file)) require_once $file;
    }
});
