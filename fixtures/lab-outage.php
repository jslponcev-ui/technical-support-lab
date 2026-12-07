<?php
/*
Plugin Name: Disposable support outage fixture
Description: Synthetic HTTP 503 for the local lab only.
*/
add_action('template_redirect', function () {
    if (isset($_GET['lab_outage']) && $_GET['lab_outage'] === '1') {
        status_header(503);
        header('Retry-After: 60');
        header('Content-Type: text/plain');
        echo "Synthetic unavailable service";
        exit;
    }
});
