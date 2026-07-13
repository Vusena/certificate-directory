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
class Certificate_Directory_i18n {
	/**
	 * Load the plugin text domain for translation.
	 *
	 * @since    1.0.0
	 */
	public function load_plugin_textdomain() {
		load_plugin_textdomain(
			'certificate-directory',
			false,
			dirname( dirname( plugin_basename( __FILE__ ) ) ) . '/languages/'
		);
	}
}