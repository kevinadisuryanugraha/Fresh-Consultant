<?php
/**
 * Fresh Consultant Theme Functions and Definitions.
 *
 * @package FreshConsultant
 * @since 1.0.0
 */

defined('ABSPATH') || exit;

define('FC_THEME_VERSION', '1.0.0');
define('FC_THEME_DIR', get_template_directory());
define('FC_THEME_URI', get_template_directory_uri());

$fc_includes = [
    '/inc/setup.php',
    '/inc/enqueue.php',
    '/inc/cpt-pelatihan.php',
    '/inc/meta-boxes.php',
    '/inc/sample-data.php',
    '/inc/seeder.php',
    '/inc/ajax-handlers.php',
];

foreach ($fc_includes as $fc_file) {
    $fc_path = FC_THEME_DIR . $fc_file;
    if (file_exists($fc_path)) {
        require_once $fc_path;
    }
}
