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
class Certificate_Directory_Uninstall {

	/**
	 * Short Description. (use period)
	 *
	 * Long Description.
	 *
	 * @since    1.0.0
	 */
	public static function uninstall() {
	    global $wpdb;
	    
	    $table = $wpdb->prefix . 'certificate_directory';

	    // Delete certificates_directory Table if not exist
        $sql = "DROP TABLE IF EXISTS $table ";
		$wpdb->query($sql);
	}
}