<?php
$_SERVER['HTTP_HOST'] = 'localhost:8080';
$_SERVER['REQUEST_URI'] = '/';
require '/var/www/html/wp-load.php';
if (!did_action('elementor/loaded')) { throw new Exception('Elementor not loaded'); }
$page = get_page_by_path('elementor-support-fixture');
$id = $page ? $page->ID : wp_insert_post(array('post_title'=>'Elementor Support Fixture','post_name'=>'elementor-support-fixture','post_type'=>'page','post_status'=>'publish'), true);
if (is_wp_error($id) || !$id) { throw new Exception('Page creation failed'); }
$elements = array(array('id'=>'1111111','elType'=>'section','settings'=>array(),'elements'=>array(array('id'=>'2222222','elType'=>'column','settings'=>array('_column_size'=>100),'elements'=>array(array('id'=>'3333333','elType'=>'widget','widgetType'=>'heading','settings'=>array('title'=>'Elementor Lab Verified Heading'),'elements'=>array()))))));
update_post_meta($id,'_elementor_edit_mode','builder');
update_post_meta($id,'_elementor_data',wp_slash(wp_json_encode($elements)));
update_post_meta($id,'_elementor_version',ELEMENTOR_VERSION);
echo "Elementor version: ".ELEMENTOR_VERSION."\n";
echo "PAGE_ID=$id\n";
