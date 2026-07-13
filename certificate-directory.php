<?php
/**
 * Plugin Name: Certificate Directory and Identifier
 * Plugin URI:  https://www.facebook.com/profile.php?id=61563556650317
 * Description: A directory containing information of issued certificates
 * Version:     1.0.0
 * Author:      Web Plug Master <webplugmaster@gmail.com>
 * Author URI:  https://www.facebook.com/profile.php?id=61563556650317
 * License: GPL2
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * Currently plugin version.
 */
define( 'PLUGIN_NAME_VERSION', '1.0.0' );

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-certificate-directory-activator.php
 */
function activate_certificate_directory() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-certificate-directory-activator.php';
	Certificate_Directory_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-certificate-directory-deactivator.php
 */
function deactivate_certificate_directory() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-certificate-directory-deactivator.php';
	Certificate_Directory_Deactivator::deactivate();
}


/**
 * The code that runs during plugin Deletion.
 * This action is documented in includes/class-certificate-directory-uninstall.php
 */
function uninstall_certificate_directory() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-certificate-directory-uninstall.php';
	Certificate_Directory_Uninstall::uninstall();
}


if( ! class_exists( 'WP_List_Table' ) ) {
    require_once( ABSPATH . 'wp-admin/includes/class-wp-list-table.php' );
}


if( !function_exists("certificate_directory_function") ) { 
    function certificate_directory_function() {
        $myListTable = new Certificate_Directory_List_Table();
        $myListTable->setGet($_GET);
        $myListTable->prepare_items();
        $total_items = $myListTable->_pagination_args['total_items'];
        $formatted_total_items = number_format($total_items);
        $class = "";
        
        include plugin_dir_path( __FILE__ ) . 'admin/partials/certificate-directory-admin-display.php';
    } 
}


function check_certificate_directory_state(){
    if ( is_plugin_active('certificate-directory/certificate-directory.php' )){
        register_certificate_directory_menu_page();
    }
}

function register_certificate_directory_menu_page(){
    add_menu_page( 
        'Certificate Directory', 
        'Certificate Directory', 
        'manage_options', 
        'certificate-directory', 
        'certificate_directory_function', 
        plugins_url( 'certificate-directory/images/icon.png' )
    );
}

function certificate_directory() {
    ob_start();
    include plugin_dir_path( __FILE__ ) . 'public/partials/certificate-directory-public-display.php';
    $content = ob_get_clean(); // store buffered output content.

    return $content; 
}

register_activation_hook( __FILE__, 'activate_certificate_directory' );
register_deactivation_hook( __FILE__, 'deactivate_certificate_directory' );
register_uninstall_hook( __FILE__, 'uninstall_certificate_directory' );
add_action( 'admin_menu', 'check_certificate_directory_state' );
add_shortcode('certificate-directory', 'certificate_directory');


/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-certificate-directory.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function run_certificate_directory() {

	$plugin = new CertificateDirectory();
	$plugin->run();

}
run_certificate_directory();
