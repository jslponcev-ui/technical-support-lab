<?php
// Disposable WordPress instance only. Run via PHP CLI in the container.
define('WP_INSTALLING', true);
$_SERVER['HTTP_HOST'] = 'localhost:8080';
$_SERVER['REQUEST_URI'] = '/';
require '/var/www/html/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/upgrade.php';
require_once ABSPATH . 'wp-admin/includes/plugin.php';
if (!is_blog_installed()) {
    wp_install('Support Lab', 'labadmin', 'admin@example.com', false, '', 'disposable-local-password-123!');
}
update_option('home', 'http://localhost:8080');
update_option('siteurl', 'http://localhost:8080');
if (!get_page_by_path('lab-service')) {
    $id = wp_insert_post(array('post_title'=>'Lab Service','post_name'=>'lab-service','post_content'=>'Synthetic support fixture','post_status'=>'publish','post_type'=>'page'), true);
    if (is_wp_error($id)) { throw new Exception('Could not create fixture page'); }
}
$id = get_page_by_path('lab-service')->ID;
$uid = username_exists('labreader');
if (!$uid) {
    $uid = wp_create_user('labreader','disposable-reader-password-123!','reader@example.com');
    if (is_wp_error($uid)) { throw new Exception('Could not create fixture user'); }
}
$user = new WP_User($uid);
$user->set_role('subscriber');
wp_set_current_user($uid);
if (current_user_can('activate_plugins') || current_user_can('edit_post',$id)) {
    throw new Exception('Subscriber has unexpected capabilities');
}
echo "PASS: subscriber cannot edit published page or activate plugins\n";
wp_set_current_user(0);
echo "PAGE_ID=$id\n";
