<?php

/**
 * The admin-specific functionality of the plugin - OPTIMIZED VERSION
 *
 * @link       https://getfoundni.co.uk
 * @since      1.0.0
 *
 * @package    Gfni_Ticket_Conversion
 * @subpackage Gfni_Ticket_Conversion/admin
 */

class Gfni_Ticket_Conversion_Admin_Optimized
{
    private $plugin_name;
    private $version;
    private $batch_size = 100; // Process 100 tickets at a time
    private $cache_group = 'gfni_ticket_conversion';
    private $cache_expiration = 3600; // 1 hour

    public function __construct($plugin_name, $version)
    {
        $this->plugin_name = $plugin_name;
        $this->version = $version;
        
        add_filter('woocommerce_order_actions', [$this, 'add_instant_win_order_action']);
        add_action(
            'woocommerce_order_action_gfni_send_instant_win_notification',
            [$this, 'handle_instant_win_order_action']
        );
    }

    /**
     * OPTIMIZED: Send Instant Win Notification with batch processing
     */
    public function send_win_notification($order_id)
    {
        if (!$order_id) {
            return;
        }

        // Check if already processed
        if (get_post_meta($order_id, '_thankyou_action_done', true)) {
            return;
        }

        $order = wc_get_order($order_id);
        if (!$order) {
            return;
        }

        // Flag as processing to prevent duplicate runs
        $order->update_meta_data('_thankyou_action_done', true);
        $order->save();

        // Process in batches to handle large ticket quantities
        $this->process_order_items_in_batches($order);
    }

    /**
     * Process order items in batches to handle large quantities
     */
    private function process_order_items_in_batches($order)
    {
        $items = $order->get_items();
        $total_items = count($items);
        
        // Process items in batches
        for ($i = 0; $i < $total_items; $i += $this->batch_size) {
            $batch = array_slice($items, $i, $this->batch_size);
            $this->process_item_batch($batch, $order);
            
            // Small delay to prevent server overload
            usleep(10000); // 10ms delay
        }
    }

    /**
     * Process a batch of items
     */
    private function process_item_batch($items, $order)
    {
        $product_ids = [];
        $instant_win_products = [];

        // Collect product IDs and check for instant win products
        foreach ($items as $item) {
            $product_id = $item->get_product_id();
            $product_ids[] = $product_id;
            
            if ($this->is_instant_win_product($product_id)) {
                $instant_win_products[$product_id] = $item;
            }
        }

        if (empty($instant_win_products)) {
            return;
        }

        // Bulk load instant wins data for all products
        $instant_wins_data = $this->bulk_load_instant_wins($product_ids);

        // Process each instant win product
        foreach ($instant_win_products as $product_id => $item) {
            $this->process_instant_win_item($item, $instant_wins_data[$product_id], $order);
        }
    }

    /**
     * Check if product has instant wins (with caching)
     */
    private function is_instant_win_product($product_id)
    {
        $cache_key = "instant_win_product_{$product_id}";
        $cached = wp_cache_get($cache_key, $this->cache_group);
        
        if ($cached !== false) {
            return $cached;
        }

        $has_instant_wins = have_rows('instant_tickets_prizes', $product_id);
        wp_cache_set($cache_key, $has_instant_wins, $this->cache_group, $this->cache_expiration);
        
        return $has_instant_wins;
    }

    /**
     * Bulk load instant wins data for multiple products
     */
    private function bulk_load_instant_wins($product_ids)
    {
        $instant_wins_data = [];
        
        foreach ($product_ids as $product_id) {
            if ($this->is_instant_win_product($product_id)) {
                $cache_key = "instant_wins_data_{$product_id}";
                $cached = wp_cache_get($cache_key, $this->cache_group);
                
                if ($cached !== false) {
                    $instant_wins_data[$product_id] = $cached;
                } else {
                    $data = get_field('instant_tickets_prizes', $product_id);
                    $instant_wins_data[$product_id] = $data ?: [];
                    wp_cache_set($cache_key, $data, $this->cache_group, $this->cache_expiration);
                }
            }
        }
        
        return $instant_wins_data;
    }

    /**
     * Process individual instant win item
     */
    private function process_instant_win_item($item, $instant_wins, $order)
    {
        if (empty($instant_wins)) {
            return;
        }

        $product_id = $item->get_product_id();
        $product = wc_get_product($product_id);
        
        // Check for wrong answers first
        if ($this->has_wrong_answer($item, $product)) {
            $order->add_order_note('Instant Win found but customer got the answer wrong. The customer was not notified, nor was the admin as "Remove ticket numbers from orders with wrong answer." is enabled. If automatic site credit - this was not applied.');
            return;
        }

        // Create winning tickets lookup for faster processing
        $winning_tickets_lookup = $this->create_winning_tickets_lookup($instant_wins);
        
        // Process ticket numbers
        $this->process_ticket_numbers($item, $winning_tickets_lookup, $order, $product);
    }

    /**
     * Create optimized lookup for winning tickets
     */
    private function create_winning_tickets_lookup($instant_wins)
    {
        $lookup = [];
        
        foreach ($instant_wins as $win) {
            $winning_tickets = array_map('trim', explode(',', $win['winning_ticket']));
            foreach ($winning_tickets as $ticket) {
                $lookup[$ticket] = $win;
            }
        }
        
        return $lookup;
    }

    /**
     * Process ticket numbers with optimized lookup
     */
    private function process_ticket_numbers($item, $winning_tickets_lookup, $order, $product)
    {
        $ticket_numbers = $this->extract_ticket_numbers($item);
        
        foreach ($ticket_numbers as $ticket_number) {
            if (isset($winning_tickets_lookup[$ticket_number])) {
                $win = $winning_tickets_lookup[$ticket_number];
                $this->process_winning_ticket($ticket_number, $win, $item, $order, $product);
            }
        }
    }

    /**
     * Extract ticket numbers from item meta data
     */
    private function extract_ticket_numbers($item)
    {
        $ticket_numbers = [];
        
        foreach ($item->get_formatted_meta_data() as $meta) {
            if ($meta->key === 'Ticket number') {
                $ticket_numbers[] = $meta->value;
            }
        }
        
        return $ticket_numbers;
    }

    /**
     * Check for wrong answers
     */
    private function has_wrong_answer($item, $product)
    {
        foreach ($item->get_formatted_meta_data() as $meta) {
            if ($meta->key == __('Answer', 'wc-lottery-pn')) {
                if (get_option('lottery_remove_ticket_wrong_answer', 'no') == 'yes') {
                    $answers_ids = array_keys(wc_lottery_pn_get_true_answers($product->get_id()));
                    if (!in_array($meta->value, $answers_ids)) {
                        return true;
                    }
                }
            }
        }
        
        return false;
    }

    /**
     * Process individual winning ticket
     */
    private function process_winning_ticket($ticket_number, $win, $item, $order, $product)
    {
        $order_id = $order->get_id();
        
        // Prepare messages
        $messages = $this->prepare_win_messages($win, $ticket_number, $order, $product);
        
        // Handle wallet credit if enabled
        if ($win['credit_wallet_automatically']) {
            $this->process_wallet_credit($win, $ticket_number, $item, $order);
        }
        
        // Add order note
        $order->add_order_note($messages['admin_message']);
        
        // Send emails
        $this->send_win_emails($messages, $order, $win);
        
        // Insert comment
        $this->insert_win_comment($order_id, $order, $win, $ticket_number);
    }

    /**
     * Prepare win messages
     */
    private function prepare_win_messages($win, $ticket_number, $order, $product)
    {
        $order_id = $order->get_id();
        
        $admin_message = '<p><strong>An "Instant Win" has been won: ' . $win['instant_prize'] . '</strong></p>';
        $user_message = '<p><strong>Congratulations! You have won!! - ' . $win['instant_prize'] . '</strong></p>';
        
        // Add wallet credit info if applicable
        if ($win['credit_wallet_automatically']) {
            $admin_message .= '<br/><p><strong>This ' . get_woocommerce_currency_symbol() . $win['win_credit_amount'] . ' instant win has been paid directly into the customers site wallet.</strong></p><br/>';
            $user_message .= '<br/><p><strong>This instant win has been paid directly into your website wallet to spend as you wish!</strong></p><br/>';
        } else {
            $user_message .= '<br/><p>We will be in touch within 24 hours.</p>';
        }
        
        // Add order details
        $admin_message .= $this->build_order_details_html($order, $product, $ticket_number, $win);
        $user_message .= $this->build_user_details_html($ticket_number, $win);
        
        return [
            'admin_message' => $admin_message,
            'user_message' => $user_message
        ];
    }

    /**
     * Build order details HTML
     */
    private function build_order_details_html($order, $product, $ticket_number, $win)
    {
        $order_id = $order->get_id();
        
        $html = '<ul>';
        $html .= '<li>Competition: ' . $product->get_title() . '</li>';
        $html .= '<li>Ticket Number: ' . $ticket_number . '</li>';
        $html .= '<li>Prize: ' . $win['instant_prize'] . '</li>';
        $html .= '<li>---------------------</li>';
        $html .= '<li>Name: ' . $order->get_billing_first_name() . ' ' . $order->get_billing_last_name() . '</li>';
        $html .= '<li>Order: <a href="' . get_site_url() . '/wp-admin/post.php?post=' . $order_id . '&action=edit">' . $order_id . '</a></li>';
        $html .= '<li>Phone: ' . $order->get_billing_phone() . '</li>';
        $html .= '<li>Email: ' . $order->get_billing_email() . '</li>';
        $html .= '</ul>';
        
        return $html;
    }

    /**
     * Build user details HTML
     */
    private function build_user_details_html($ticket_number, $win)
    {
        $html = '<ul>';
        $html .= '<li>Ticket Number: ' . $ticket_number . '</li>';
        $html .= '<li>Your Prize: ' . $win['instant_prize'] . '</li>';
        $html .= '</ul>';
        
        return $html;
    }

    /**
     * Process wallet credit
     */
    private function process_wallet_credit($win, $ticket_number, $item, $order)
    {
        if (!function_exists('woo_wallet')) {
            return;
        }
        
        $order_id = $order->get_id();
        $ticket_code = 'Instant Win! ' . $win['instant_prize'] . ', Order ID: ' . $order_id . ', Ticket: ' . $ticket_number . ', Code:' . $item->get_product_id() . '-' . $ticket_number;
        
        // Check for duplicates
        if ($this->is_duplicate_wallet_transaction($ticket_code, $order->get_user_id())) {
            return;
        }
        
        woo_wallet()->wallet->credit($order->get_user_id(), (int)$win['win_credit_amount'], $ticket_code);
    }

    /**
     * Check for duplicate wallet transactions
     */
    private function is_duplicate_wallet_transaction($ticket_code, $user_id)
    {
        $transactions = get_wallet_transactions(['user_id' => $user_id]);
        
        foreach ($transactions as $transaction) {
            if ($transaction->details == $ticket_code) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * Send win emails
     */
    private function send_win_emails($messages, $order, $win)
    {
        $mailer = WC()->mailer();
        $wc_email = new WC_Email;
        
        // Send admin email
        $admin_email = get_field('instant_wins_admin_email_notification', 'options') ?: get_bloginfo('admin_email');
        $admin_subject = 'New Instant Winner: ' . $order->get_billing_first_name() . ' ' . $order->get_billing_last_name() . ' (' . $win['instant_prize'] . ') ID:' . $order->get_id();
        
        $wrapped_admin_message = $mailer->wrap_message('NEW INSTANT WINNER', $messages['admin_message']);
        $html_admin_message = $wc_email->style_inline($wrapped_admin_message);
        
        $mailer->send($admin_email, $admin_subject, $html_admin_message, ['Content-Type: text/html; charset=UTF-8']);
        
        // Send user email
        $user_subject = "You're a winner! - " . $win['instant_prize'];
        $wrapped_user_message = $mailer->wrap_message(esc_html('YOU\'RE AN INSTANT WINNER!'), $messages['user_message']);
        $html_user_message = $wc_email->style_inline($wrapped_user_message);
        
        $mailer->send($order->get_billing_email(), $user_subject, $html_user_message, ['Content-Type: text/html; charset=UTF-8']);
    }

    /**
     * Insert win comment
     */
    private function insert_win_comment($order_id, $order, $win, $ticket_number)
    {
        wp_insert_comment([
            'comment_post_ID' => $order_id,
            'comment_author' => $order->get_billing_first_name() . ' ' . $order->get_billing_last_name(),
            'comment_author_email' => $order->get_billing_email(),
            'comment_author_url' => '',
            'comment_content' => $win['instant_prize'] . ' - ' . $order->get_billing_first_name() . ' ' . $order->get_billing_last_name() . '  - Ticket #' . $ticket_number,
            'comment_agent' => 'WooCommerce',
            'comment_type' => 'instant_win',
            'comment_parent' => 0,
            'comment_approved' => 1,
        ]);
    }

    /**
     * Add our custom item to the admin "Order actions" dropdown.
     */
    public function add_instant_win_order_action($actions)
    {
        $actions['gfni_send_instant_win_notification'] = __('Send Instant Win Notification', 'gfni-ticket-conversion');
        return $actions;
    }

    /**
     * Handle the action when the admin selects it and clicks the arrow.
     */
    public function handle_instant_win_order_action($order)
    {
        $order_id = ($order instanceof WC_Order) ? $order->get_id() : absint($order);

        if (!$order_id) {
            return;
        }

        // Clear the "done" flag to allow re-running
        delete_post_meta($order_id, '_thankyou_action_done');

        // Call the optimized method
        $this->send_win_notification($order_id);

        // Add admin note
        if ($order instanceof WC_Order) {
            $order->add_order_note(__('Instant Win action triggered from admin order action.', 'gfni-ticket-conversion'));
        }
    }

    /**
     * Order status changed check
     */
    public function order_status_changed_check($order_id, $old_status, $new_status, $order)
    {
        if ($new_status == "completed" || $new_status == "processing") {
            $this->send_win_notification($order_id);
        }
    }

    // Keep other methods from original class...
    public function enqueue_styles()
    {
        wp_enqueue_style($this->plugin_name, plugin_dir_url(__FILE__) . 'css/gfni-ticket-conversion-admin.css', array(), $this->version, 'all');
    }

    public function enqueue_scripts()
    {
        wp_enqueue_script($this->plugin_name, plugin_dir_url(__FILE__) . 'js/gfni-ticket-conversion-admin.js', array('jquery'), $this->version, false);
    }

    // ACF conversion method (keep original)
    public function acf_conversion()
    {
        // Keep original ACF code here...
        // (Same as original for now)
    }

    // CSV methods (keep original)
    public function add_csv_upload_instants($post_type)
    {
        if ($post_type == 'product') {
            add_meta_box(
                'instant_wins_data_meta',
                'Import Instant Wins Via CSV',
                [$this, 'show_custom_meta_box_2'],
                null,
                'side',
                'default'
            );
        }
    }

    // ... other methods remain the same
}
