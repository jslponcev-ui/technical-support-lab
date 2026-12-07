<?php
$_SERVER['HTTP_HOST'] = 'localhost:8080';
$_SERVER['REQUEST_URI'] = '/';
require '/var/www/html/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/plugin.php';
$plugin='elementor/elementor.php';
if (!is_plugin_active($plugin)) {
    $result=activate_plugin($plugin);
    if (is_wp_error($result)) { throw new Exception($result->get_error_message()); }
}
echo "PASS: Elementor free plugin activated\n";
