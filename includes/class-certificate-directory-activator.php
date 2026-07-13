<?php

/**
 * The core plugin class.
 *
 * This is used to define internationalization, admin-specific hooks, and
 * public-facing site hooks.
 *
 * Also maintains the unique identifier of this plugin as well as the current
 * version of the plugin.
 *
 * @link       https://www.facebook.com/profile.php?id=61563556650317
 * @since      1.0.0
 *
 * @package    certificate-directory
 * @subpackage certificate-directory/includes
 * @author     Web Plug Master <webplugmaster@gmail.com>
 */
class Certificate_Directory_Activator {

	/**
	 * Short Description. (use period)
	 *
	 * Long Description.
	 *
	 * @since    1.0.0
	 */
	public static function activate() {
	    global $wpdb;
	    
	    $table = $wpdb->prefix . 'certificate_directory';

	    // Create certificates_directory Table if not exist
	    if( $wpdb->get_var( "show tables like '$table'" ) != $table ) {
	        $sql = "CREATE TABLE $table (
		        id int(11) unsigned NOT NULL AUTO_INCREMENT,
		        graduate_name varchar(255) NOT NULL,
		        registration_number VARCHAR(50) NULL,
		        course_category VARCHAR(100) NOT NULL,
    	        	course_name VARCHAR(255) NOT NULL,
    	        	certificate_number VARCHAR(50) NOT NULL,
    	        	date VARCHAR(255) NOT NULL,
    	        	venue VARCHAR(255) NOT NULL,
		        PRIMARY KEY  (id)
		    );";

		    require_once( ABSPATH . '/wp-admin/includes/upgrade.php' );
	
		    dbDelta( $sql );
	    }
	}
}