<?php
/**
 * Register all actions and filters for the plugin.
 *
 * Maintain a list of all hooks that are registered throughout
 * the plugin, and register them with the WordPress API. Call the
 * run function to execute the list of actions and filters.
 * 
 * @link       https://www.facebook.com/profile.php?id=61563556650317
 * @since      1.0.0
 *
 * @package    certificate-directory
 * @subpackage certificate-directory/includes
 * @author     Web Plug Master <webplugmaster@gmail.com>
 */
ob_start();

class Certificate_Directory_List_Table extends WP_List_Table {
    
    var string $page_url = "certificate-directory";
    var int $page = 1;
    var int $offset = 0;
    var int $total = 15;
    var string $orderby = "graduate_name";
    var string $order = "asc";
    var int $items_per_page = 10;
    var $results;

    public function __construct() {
        parent::__construct(array(
            'singular' => __('Item', 'text-domain'),
            'plural'   => __('Items', 'text-domain'),
            'ajax'     => false
        ));
    }
    
    function setGet($get) {
        $this->page = isset( $get['paged'] ) ? abs( (int) $get['paged'] ) : 1;
        $this->offset = ( $this->page * $this->items_per_page ) - $this->items_per_page;
        $this->orderby = isset( $get['orderby'] ) ? $get['orderby'] : "graduate_name";
        $this->order = isset( $get['order'] ) ? $get['order'] : "asc";
    }
    
    function get_columns(): array
    {
        return array(
            'cb' => '<input type="checkbox" />',
            'graduate_name' => 'Graduate Name',
            'registration_number' => 'Registration Number',
            'course_category' => 'Course Category',
            'course_name' => 'Course Name',
            'certificate_number' => 'Certificate Number',
            'date' => 'Date',
            'venue' => 'Venue'
        );
    }
    
    protected function get_sortable_columns(): array
    {
        return array(
            'graduate_name'  => array('graduate_name', true),
            'registration_number' => array('registration_number', true),
            'course_category' => array('course_category', true),
            'course_name' => array('course_name', true),
            'certificate_number' => array('certificate_number', true),
            'date' => array('date', true),
            'venue' => array('venue', true)
        );
    }

    protected function column_cb($item) {
        return sprintf(
            '<input type="checkbox" name="item[]" value="%s" />',
            $item['id']
        );
    }

    // Define bulk actions
    protected function get_bulk_actions(): array
    {
        return array(
            'bulk_delete' => __('Delete', 'text-domain'),
            'export_to_csv' => __('Export to CSV', 'text-domain')
        );
    }

    // Process Bulk Actions
    protected function process_bulk_action() {
        if ($this->current_action() === 'export_to_csv') :
            $this->export_to_csv();
        endif; 
        
        if ($this->current_action() === 'bulk_delete') :
            $this->bulk_delete();
        endif;
    }

    function prepare_items(): void
    {
        $this->process_bulk_action(); // Ensure this is called
                
        $columns = $this->get_columns();
        $hidden = array();
        $sortable = $this->get_sortable_columns();
        $this->_column_headers = array($columns, $hidden, $sortable);

        // Fetch data (Example: Fetch posts from database)
        $this->fetch_items();
        $this->items = $this->results;

        //$this->items = array_slice($this->items, (($current_page - 1) * $per_page), $per_page);
        
        $this->set_pagination_args(array(
            'total_items' => $this->total,                  
            'per_page' => $this->items_per_page,
            'total_pages' => ceil($this->total / $this->items_per_page),                   
        )); 
    }
    
    function column_default( $item, $column_name ) {
        switch( $column_name ) {
            case 'graduate_name':
            case 'registration_number':
            case 'course_category':
            case 'course_name':
            case 'certificate_number':
            case 'date':
            case 'venue':
                return $item[ $column_name ];
            default:
                return print_r( $item, true ) ; //Show the whole array for troubleshooting purposes
        }
    }

    public function column_graduate_name($item): string
    {
        // Build the edit link
        $edit_link = add_query_arg(
            array(
                'page'   => $this->page_url,
                'action' => 'input-form',
                'item-id'   => $item['id'],
            ),
            admin_url('admin.php')
        );

        // Build the delete link with a nonce for security
        $delete_link = wp_nonce_url(
            add_query_arg(
                array(
                    'page'   => $this->page_url,
                    'action' => 'delete',
                    'item-id'   => $item['id'],
                ),
                admin_url('admin.php')
            ),
            'delete_item_' . $item['id']
        );

        // Combine the links
        $actions = array(
            'edit'   => sprintf('<a href="%s">%s</a>', esc_url($edit_link), __('Edit', 'text-domain')),
            'delete' => sprintf('<a href="%s" onclick="return confirm(\'Are you sure you want to delete this item?\');">%s</a>', esc_url($delete_link), __('Delete', 'text-domain')),
        );

        // Return the title with the action links
        return sprintf('%1$s %2$s', $item['graduate_name'], $this->row_actions($actions));
    }

    public function display_tablenav($which): void
    {
        if ($which == 'top') {
            ?>
            <?php $this->search_box(__('Search Items', 'text-domain'), 'search_id'); ?>

            <div class="tablenav <?php echo esc_attr($which); ?>">
                <div class="alignleft actions bulkactions">
                    <?php $this->bulk_actions(); ?>
                </div>

                <div class="tablenav-pages">
                    <?php $this->pagination($which); ?>
                </div>

                <br class="clear" />
            </div>
            <?php
        } else {
            parent::display_tablenav($which);
        }
    }











    // Fetch items from the database or API
    protected function fetch_items() {
        global $wpdb;
        
        $table = $wpdb->prefix . "certificate_directory";
        $sql = "SELECT * FROM $table";
    
        $search = (isset($_POST['s'])) ? sanitize_text_field($_POST['s']) : '';
        if (!empty($search)) {
            // Get the columns of the table
            $columns = $wpdb->get_col("DESC $table", 0);
    
            // Build the WHERE clause
            $where_clauses = array();
            foreach ($columns as $column) {
                $where_clauses[] = "$column LIKE %s";
            }
            $where_sql = implode(' OR ', $where_clauses);
    
            // Prepare the SQL query
            $sql .= $wpdb->prepare(" WHERE $where_sql", array_fill(0, count($columns), '%' . $wpdb->esc_like($search) . '%'));
        }
            
        $this->total = $wpdb->get_var( "SELECT COUNT(1) FROM ({$sql}) AS combined_table" );
        $this->results = $wpdb->get_results( "$sql ORDER BY {$this->orderby} {$this->order} LIMIT {$this->offset}, {$this->items_per_page}", ARRAY_A );
    }

    // Function to handle bulk delete
    protected function bulk_delete() {
        global $wpdb;

        $item_ids = array_map('intval', $_REQUEST['item']);
        $ids_list = implode(',', $item_ids);

        $table = $wpdb->prefix . "certificate_directory";
        $sql = "DELETE FROM $table WHERE id IN ($ids_list)";

        // Delete items from database
        $wpdb->query($sql);
        $count = $wpdb->rows_affected; // Get number of rows actually deleted

        if ($count > 0) {
            $message = $count . ' item(s) successfully deleted.';
            $class = 'success';
        } else {
            $message = 'No items were deleted. They may not exist or were already removed.';
            $class = "error";
        }

        // Redirect after deletion
        wp_redirect(add_query_arg(['message' => $message, 'class' => $class], $_SERVER['REQUEST_URI']));
        
        exit();
    }

    // Function to handle the CSV export
    protected function export_to_csv() {
        // if (empty($_REQUEST['bulk_action']) || $_REQUEST['bulk_action'] !== 'export_to_csv') {
        //     return;
        // }

        // if (empty($_REQUEST['item'])) {
        //     wp_die(__('No items selected for export.', 'textdomain'));
        // }

        $item_ids = array_map('intval', $_REQUEST['item']);

        // if (headers_sent()) {
        //     die('Headers already sent. Cannot export CSV.');
        // }
        ob_clean();

        // Set CSV Headers
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="export-' . date('Y-m-d') . '.csv"');

        $output = fopen('php://output', 'w');
        
        $this->fetch_items();
        $items = $this->results;

        // Output the column headings
        fputcsv($output, [
            'Graduate',
            'Registration No.',
            'Course Category',
            'Course',
            'Certificate No.',
            'Date',
            'Venue'
        ]);

        // Output the data
        foreach ($items as $item) :           
            $item = array_filter((array) $item, function ($key) {
                return $key != "id";
            }, ARRAY_FILTER_USE_KEY);

            fputcsv($output, $item);
        endforeach;

        fclose($output);

        exit();
    }
}