<?php
$_SERVER['HTTP_HOST'] = 'localhost:8080';
$_SERVER['REQUEST_URI'] = '/';
require '/var/www/html/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/plugin.php';
$plugin = 'lab-outage/lab-outage.php';
if (($argv[1] ?? '') === 'on') {
    $r = activate_plugin($plugin);
    if (is_wp_error($r)) { throw new Exception($r->get_error_message()); }
    if (!is_plugin_active($plugin)) { throw new Exception('Activation failed'); }
} elseif (($argv[1] ?? '') === 'off') {
    deactivate_plugins($plugin);
    if (is_plugin_active($plugin)) { throw new Exception('Deactivation failed'); }
} else { throw new Exception('Expected on or off'); }
echo "Plugin state verified\n";
