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

    if ( isset( $_POST['search'] ) ) :
        
        global $wpdb;
        
        $certificate_number = $_POST['certificate_number'];
        $row = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$wpdb->prefix}certificate_directory WHERE certificate_number = %s", [$certificate_number] ), OBJECT );
     
    endif;
?>

<div class="certificate-directory-public">
    
    <h6>Certificates Directory</h6>
    
    <div class="certificate-directory-search">
        <form method='post' action='<?= $_SERVER['REQUEST_URI']; ?>'>
            <input type="text" placeholder="KESRA/XXXXXX" name="certificate_number" >
            <input type="submit" name="search" value="Search">
        </form>
    </div>
    
    <hr style="margin: 10px 0;"/>
    
    <table class="certificate-directory-public-table">
        <tr><td>Graduate Name</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;&nbsp;&nbsp;</td><td><?php echo isset($row) ? $row->graduate_name : ""; ?></td></tr>
        <tr><td>Course Name</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;&nbsp;&nbsp;</td><td><?php echo isset($row) ? $row->course_name : ""; ?></td></tr>
        <tr><td>Certificate Number</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;&nbsp;&nbsp;</td><td><?php echo isset($row) ? $row->certificate_number : ""; ?></td></tr>
        <tr><td>Date</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;&nbsp;&nbsp;</td><td><?php echo isset($row) ? $row->date : ""; ?></td></tr>
        <tr><td>Venue</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;&nbsp;&nbsp;</td><td><?php echo isset($row) ? $row->venue : ""; ?></td></tr>
    </table>
    
</div>