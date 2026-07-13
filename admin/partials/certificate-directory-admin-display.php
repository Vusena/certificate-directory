<?php 
    global $wpdb;

    $table = $wpdb->prefix . "certificate_directory";

    if (isset($_POST['cf-upload'])) :
        try {
            //File
            $file = $_FILES['cf-file'];
        
            // File extension
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        
            if (!empty( $file['name'] ) && $ext == 'csv') :
            
                $totalInserted = 0;

                // Open file in read modeg(5) "TITLE"
                $csvFile = fopen($file['tmp_name'], 'r');

                fgetcsv($csvFile); // Skipping header row

                // Read file
                while (($csvData = fgetcsv($csvFile)) !== FALSE) :
                    $csvData = array_map("utf8_encode", $csvData);
                    
                    // Row column length
                    $dataLen = count($csvData);

                    // Skip row if length != 7
                    if (!($dataLen == 7)) continue;

                    // Assign value to variables
                    $graduate_name = trim($csvData[0]);
                    $registration_number = trim($csvData[1]) ?: "";
                    $course_category = trim($csvData[2]);
                    $course_name = trim($csvData[3]);
                    $certificate_number = trim($csvData[4]);
                    $date = trim($csvData[5]);
                    $venue = trim($csvData[6]);
                
                    // Check record already exists or not
                    $cntSQL = $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$table} WHERE certificate_number = %s", [$certificate_number] ) );
                
                    if ($cntSQL == 0) :                 
                        if (!empty($graduate_name) && !empty($course_category) && !empty($course_name) && !empty($certificate_number) && !empty($date) && !empty($venue)) {
                            $wpdb->query( $wpdb->prepare(
                                "INSERT INTO $table ( graduate_name, registration_number, course_category, course_name, certificate_number, date, venue ) VALUES ( %s, %s, %s, %s, %s, %s, %s)", 
                                [$graduate_name, $registration_number, $course_category, $course_name, $certificate_number, $date, $venue ]
                            ));
                                                    
                            if ($wpdb->insert_id > 0) $totalInserted++;
                        }
                    endif;
                endwhile;
            
                unset($csvData);

                $class = "success";
                $message = "Total record inserted : " . $totalInserted;
        
            else :
                $class = "error";
                $message = "Invalid file";
                //An error occurred while uploading the file!
            endif;

        } catch (Exception $e) {
            $message = "An error occurred while uploading the file!";
            $class = "error";
        }

        wp_safe_redirect(add_query_arg([
            'page' => 'certificate-directory', 'message' => "$message-$class",
        ], admin_url('admin.php')));
        
        exit(); 

    endif;

    if (isset($_POST['cf-submitted'])) :
        $id = sanitize_text_field($_POST['cf-id']);
        $action = ($id > 0) ? 'update' : 'insert';

        try {
            $data = [
                'graduate_name' => sanitize_text_field($_POST['cf-graduate-name']),
                'registration_number' => sanitize_textarea_field($_POST['cf-reg-no']), //sanitize_email($_POST['cf-reg-no']),
                'course_category' => sanitize_textarea_field($_POST['cf-course-category']),
                'course_name' => sanitize_text_field($_POST['cf-course-name']),
                'certificate_number' => sanitize_text_field($_POST['cf-certificate-no']),
                'date' => sanitize_text_field($_POST['cf-date']),
                'venue' => sanitize_text_field($_POST['cf-venue'])
            ];

            $format = array('%s', '%s', '%s', '%s', '%s', '%s', '%s');

            if ($id > 0) :
                $where = ['id' => $id];
                $where_format = ['%d'];
                $wpdb->update($table, $data, $where, $format, $where_format);
            else :
                $wpdb->insert($table, $data, $format);
            endif;

            $message = "Successfully {$action}d item.";
            $class = "success";

        } catch (Exception $e) {
            $message = "Failed to $action item.";
            $class = "error";
        }

        wp_safe_redirect(add_query_arg([
            'page' => 'certificate-directory', 'message' => "$message-$class",
        ], admin_url('admin.php')));
        
        exit();
    endif;

    if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['item-id'])) :
        $itemId = intval($_GET['item-id']);
        check_admin_referer('delete_item_' . $itemId);

        try {

            if ($itemId) :
                $where = ['id' => $itemId];
                $where_format = ['%d'];
                $wpdb->delete($table, $where, $where_format);

                $message = "Successfully deleted item.";
                $class = "success";
            else :
                $message = "There was no item to delete.";
                $class = "error";
            endif;
        } catch (Exception $e) {
            $message = "An error occurred while deleting the item!";
            $class = "error";
        }
        
        wp_safe_redirect(add_query_arg([
            'page' => 'certificate-directory', 'message' => "$message-$class",
        ], admin_url('admin.php')));
        
        exit();            
    endif;
?>
<div class="certificate-directory-admin">
    <?php if (!empty($_GET['message'])) { ?>
        <?php $alert = explode("-", $_GET['message']); ?>
        <div class="notice notice-<?php echo $alert[1]; ?> is-dismissible" style="margin: 5px 0 7px; !important; padding-right: 0 !important;">
            <p><?php _e($alert[0], 'text-domain'); ?></p>
        </div>
    <?php } ?>

    <div class="wrap">
        <h1 class="wp-heading-inline">KESRA Certificates Directory</h1>
        <a href="<?php echo esc_url(add_query_arg(['page' => 'certificate-directory', "action" => 'upload-form'], admin_url('admin.php'))); ?>" class="page-title-action"><?php _e('Upload Items', 'text-domain'); ?></a>
        <a href="<?php echo esc_url(add_query_arg(['page' => 'certificate-directory', "action" => 'input-form'], admin_url('admin.php'))); ?>" class="page-title-action"><?php _e('Add New Item', 'text-domain'); ?></a>
        <hr class="wp-header-end">

        <div style="margin-top: 15px;"></div>

        <?php if ( isset( $_GET['action'] ) && $_GET['action'] == 'upload-form' ) { ?>
            <div class="certificate-directory-upload">
                <form method='post' action='<?php echo esc_url(add_query_arg(['page' => 'certificate-directory', "action" => 'upload'], admin_url('admin.php'))); ?>' enctype='multipart/form-data'>
                    <div class="row">
                        <input type="file" name="cf-file" id="cf-file" required />
                    </div>
                    <p>
                        <input class="button-primary" type="submit" name="cf-upload" value="<?php _e('Upload', 'text-domain'); ?>" />
                        <a style="display: inline-flex;" href="<?php echo esc_url(add_query_arg(['page' => 'certificate-directory'], admin_url('admin.php'))); ?>" class="page-title-action"><?php _e('Cancel', 'text-domain'); ?></a>
                    </p>
                </form>
            </div>
        <?php } ?>

        <?php if ( isset( $_GET['action'] ) && $_GET['action'] == 'input-form' ) { ?>
            <?php
                $itemId = $_GET['item-id'] ?? 0;

                $item = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d", [$itemId] ) );

                $id = 0;
                $graduate_name = "";
                $registration_number = "";
                $course_category = "";
                $course_name = "";
                $certificate_number = "";
                $date = "";
                $venue = "";

                if ($item) {
                    $id = $item->id;
                    $graduate_name = $item->graduate_name;
                    $registration_number = $item->registration_number;
                    $course_category = $item->course_category;
                    $course_name = $item->course_name;
                    $certificate_number = $item->certificate_number;
                    $date = $item->date;
                    $venue = $item->venue;
                }
            ?>
                
            <div class="certificate-directory-upload">
                <form method='post' action='<?php echo esc_url(add_query_arg(['page' => 'certificate-directory', "action" => 'store'], admin_url('admin.php'))); ?>'>
                    <div class="form-row">
                        <div class="form-column">
                            <label for="cf-graduate-name"><?php _e('Graduate Name', 'text-domain'); ?>:</label>
                            <input type="text" value="<?php echo $graduate_name; ?>" name="cf-graduate-name" id="cf-graduate-name" required />
                        </div>
                        <div class="form-column">
                            <label for="cf-reg-no"><?php _e('Registration No.', 'text-domain'); ?>:</label>
                            <input type="text" value="<?php echo $registration_number; ?>" name="cf-reg-no" id="cf-reg-no" required />
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-column">
                            <label for="cf-course-category"><?php _e('Course Category', 'text-domain'); ?>:</label>
                            <input type="text" value="<?php echo $course_category; ?>" name="cf-course-category" id="cf-course-category" required />
                        </div>
                        <div class="form-column">
                            <label for="cf-course-name"><?php _e('Course Name', 'text-domain'); ?>:</label>
                            <input type="text" value="<?php echo $course_name; ?>" name="cf-course-name" id="cf-course-name" required />
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-column">
                            <label for="cf-certificate-no"><?php _e('Certificate No.', 'text-domain'); ?>:</label>
                            <input type="text" value="<?php echo $certificate_number; ?>" name="cf-certificate-no" id="cf-certificate-no" required />
                        </div>
                        <div class="form-column">
                            <label for="cf-date"><?php _e('Date:', 'text-domain'); ?>:</label>
                            <input type="text" value="<?php echo $date; ?>" name="cf-date" id="cf-date" required />
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-6" for="cf-venue"><?php _e('Venue', 'text-domain'); ?>:</label>
                        <input class="col-6" value="<?php echo $venue; ?>" type="text" name="cf-venue" id="cf-venue" required />
                    </div>
                    <p>
                        <input class="button-primary" type="submit" name="cf-submitted" value="<?php _e('Submit', 'text-domain'); ?>" />
                        <a href="<?php echo esc_url(add_query_arg(['page' => 'certificate-directory'], admin_url('admin.php'))); ?>" class="page-title-action"><?php _e('Cancel', 'text-domain'); ?></a>
                    </p>
                    <label for="cf-id">
                        <input value="<?php echo $id; ?>" type="hidden" name="cf-id" id="cf-id" required />
                    </label>
                </form>
            </div>
        <?php } ?>

        <hr style="margin-top: 15px;"/>

        <h2 class="screen-reader-text">Filter items list</h2>

        <ul class="subsubsub">
            <li class="all"><a class="current" aria-current="page">Total items <span class="count">(<?=$formatted_total_items;?>)</span></a></li>
        </ul>

        <form method="post">
            <?php $myListTable->display(); ?>
        </form>
    </div>
</div>