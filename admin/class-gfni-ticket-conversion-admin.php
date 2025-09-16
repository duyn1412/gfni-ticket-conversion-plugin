<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       https://getfoundni.co.uk
 * @since      1.0.0
 *
 * @package    Gfni_Ticket_Conversion
 * @subpackage Gfni_Ticket_Conversion/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Gfni_Ticket_Conversion
 * @subpackage Gfni_Ticket_Conversion/admin
 * @author     Ryan Hull <ryan@getfoundni.co.uk>
 */
class Gfni_Ticket_Conversion_Admin
{
    /**
     * The ID of this plugin.
     *
     * @since    1.0.0
     * @access   private
     * @var      string    $plugin_name    The ID of this plugin.
     */
    private $plugin_name;

    /**
     * The version of this plugin.
     *
     * @since    1.0.0
     * @access   private
     * @var      string    $version    The current version of this plugin.
     */
    private $version;

    /**
     * Initialize the class and set its properties.
     *
     * @since    1.0.0
     * @param      string    $plugin_name       The name of this plugin.
     * @param      string    $version    The version of this plugin.
     */
    public function __construct($plugin_name, $version)
    {
        $this->plugin_name = $plugin_name;
        $this->version = $version;
			// Add the action to the dropdown
		add_filter('woocommerce_order_actions', [$this, 'add_instant_win_order_action']);

		// Handle the action (key must match the one added above)
		add_action(
			'woocommerce_order_action_gfni_send_instant_win_notification',
			[$this, 'handle_instant_win_order_action']
		);
    }

    /**
     * Register the stylesheets for the admin area.
     *
     * @since    1.0.0
     */
    public function enqueue_styles()
    {
        wp_enqueue_style($this->plugin_name, plugin_dir_url(__FILE__) . 'css/gfni-ticket-conversion-admin.css', array(), $this->version, 'all');
    }

    /**
     * Register the JavaScript for the admin area.
     *
     * @since    1.0.0
     */
    public function enqueue_scripts()
    {
        wp_enqueue_script($this->plugin_name, plugin_dir_url(__FILE__) . 'js/gfni-ticket-conversion-admin.js', array('jquery'), $this->version, false);
    }

		
	/**
	 * Add our custom item to the admin "Order actions" dropdown.
	 */
	public function add_instant_win_order_action($actions) {
		$actions['gfni_send_instant_win_notification'] = __('Send Instant Win Notification', 'gfni-ticket-conversion');
		return $actions;
	}

	/**
	 * Handle the action when the admin selects it and clicks the arrow.
	 * WooCommerce passes a WC_Order object here.
	 */
	public function handle_instant_win_order_action($order) {
		$order_id = ($order instanceof WC_Order) ? $order->get_id() : absint($order);

		if (!$order_id) {
			return;
		}

		// Optional: if you want to allow re-running from the admin action,
		// clear the "done" flag before calling your method:
		delete_post_meta($order_id, '_thankyou_action_done');

		// Call your existing method
		$this->send_win_notification($order_id);

		// (Optional) Add an admin note so you see it ran
		if ($order instanceof WC_Order) {
			$order->add_order_note(__('Instant Win action triggered from admin order action.', 'gfni-ticket-conversion'));
		}
	}

	

    public function acf_conversion()
    {
        if (function_exists('acf_add_local_field_group')) :

            acf_add_local_field_group(array(
                'key' => 'group_624ad9c6d0da0',
                'title' => 'Ticket Cards',
                'fields' => array(
                    array(
                        'key' => 'field_624adaa65c7b0',
                        'label' => 'Custom Ticket Cards',
                        'name' => 'custom_ticket_cards',
                        'type' => 'true_false',
                        'instructions' => '',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'message' => '',
                        'default_value' => 0,
                        'ui' => 0,
                        'ui_on_text' => '',
                        'ui_off_text' => '',
                    ),
                    array(
                        'key' => 'field_624adaf55c7b1',
                        'label' => 'Ticket Cards',
                        'name' => 'ticket_cards',
                        'type' => 'repeater',
                        'instructions' => 'Add between 4 and 8 ticket cards.',
                        'required' => 0,
                        'conditional_logic' => array(
                            array(
                                array(
                                    'field' => 'field_624adaa65c7b0',
                                    'operator' => '==',
                                    'value' => '1',
                                ),
                            ),
                        ),
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'layout' => 'table',
                        'pagination' => 0,
                        'min' => 1,
                        'max' => 8,
                        'collapsed' => '',
                        'button_label' => 'Add Row',
                        'rows_per_page' => 20,
                        'sub_fields' => array(
                            array(
                                'key' => 'field_624adb3f5c7b2',
                                'label' => 'Ticket Amount',
                                'name' => 'ticket_amount',
                                'type' => 'number',
                                'instructions' => '',
                                'required' => 1,
                                'conditional_logic' => 0,
                                'wrapper' => array(
                                    'width' => '',
                                    'class' => '',
                                    'id' => '',
                                ),
                                'default_value' => '',
                                'placeholder' => '',
                                'prepend' => '',
                                'append' => '',
                                'min' => 1,
                                'max' => '',
                                'step' => 1,
                                'parent_repeater' => 'field_624adaf55c7b1',
                            ),
                            array(
                                'key' => 'field_624adb645c7b3',
                                'label' => 'Discount Percentage',
                                'name' => 'discount_percentage',
                                'type' => 'number',
                                'instructions' => '',
                                'required' => 1,
                                'conditional_logic' => 0,
                                'wrapper' => array(
                                    'width' => '',
                                    'class' => '',
                                    'id' => '',
                                ),
                                'default_value' => '',
                                'placeholder' => '',
                                'prepend' => '',
                                'append' => '',
                                'min' => '',
                                'max' => '',
                                'step' => '',
                                'parent_repeater' => 'field_624adaf55c7b1',
                            ),
                        ),
                    ),
                    array(
                        'key' => 'field_624adb705c7b4',
                        'label' => 'Disable Odds Calculator',
                        'name' => 'disable_odds_calculator',
                        'type' => 'true_false',
                        'instructions' => '',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'message' => '',
                        'default_value' => 0,
                        'ui' => 0,
                        'ui_on_text' => '',
                        'ui_off_text' => '',
                    ),
                ),
                'location' => array(
                    array(
                        array(
                            'param' => 'post_type',
                            'operator' => '==',
                            'value' => 'product',
                        ),
                    ),
                ),
                'menu_order' => 0,
                'position' => 'normal',
                'style' => 'default',
                'label_placement' => 'top',
                'instruction_placement' => 'label',
                'hide_on_screen' => '',
                'active' => true,
                'description' => '',
                'show_in_rest' => 0,
            ));

            acf_add_local_field_group(array(
                'key' => 'group_624cafb98b337',
                'title' => 'GFNI Ticket Conversion Plugin',
                'fields' => array(
                    array(
                        'key' => 'field_instant_logo',
                        'label' => 'INSTANT Logo',
                        'name' => 'instant_logo',
                        'type' => 'image',
                        'instructions' => 'Upload the INSTANT logo.',
                        'required' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'return_format' => 'url', // Options: 'array', 'url', 'id'
                        'preview_size' => 'medium', // Adjust preview size as needed
                        'library' => 'all', // Allow selecting from all media files
                        'min_width' => '',
                        'min_height' => '',
                        'min_size' => '',
                        'max_width' => '',
                        'max_height' => '',
                        'max_size' => '',
                        'mime_types' => 'jpg,jpeg,png,svg', // Restrict to common logo formats
                    ),
                    array(
                        'key' => 'field_624cb0018965c',
                        'label' => 'Checkout Bonus Title',
                        'name' => 'checkout_bonus_title',
                        'type' => 'text',
                        'instructions' => '',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => 'The Bonus Draw',
                        'placeholder' => '',
                        'prepend' => '',
                        'append' => '',
                        'maxlength' => '',
                    ),
                    array(
                        'key' => 'field_624cb04a8965d',
                        'label' => 'Default Ticket Cards',
                        'name' => 'default_ticket_cards',
                        'type' => 'repeater',
                        'instructions' => 'Add between 4 and 8 ticket cards - These can be overwritten in each product.',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'layout' => 'table',
                        'pagination' => 0,
                        'min' => 0,
                        'max' => 8,
                        'collapsed' => '',
                        'button_label' => 'Add Row',
                        'rows_per_page' => 20,
                        'sub_fields' => array(
                            array(
                                'key' => 'field_624cb1468965e',
                                'label' => 'Ticket Amount',
                                'name' => 'ticket_amount',
                                'type' => 'number',
                                'instructions' => '',
                                'required' => 1,
                                'conditional_logic' => 0,
                                'wrapper' => array(
                                    'width' => '',
                                    'class' => '',
                                    'id' => '',
                                ),
                                'default_value' => '',
                                'placeholder' => '',
                                'prepend' => '',
                                'append' => '',
                                'min' => '',
                                'max' => '',
                                'step' => '',
                                'parent_repeater' => 'field_624cb04a8965d',
                            ),
                            array(
                                'key' => 'field_624cb1518965f',
                                'label' => 'Discount Percentage',
                                'name' => 'discount_percentage',
                                'type' => 'number',
                                'instructions' => '',
                                'required' => 1,
                                'conditional_logic' => 0,
                                'wrapper' => array(
                                    'width' => '',
                                    'class' => '',
                                    'id' => '',
                                ),
                                'default_value' => '',
                                'placeholder' => '',
                                'prepend' => '',
                                'append' => '%',
                                'min' => '',
                                'max' => '',
                                'step' => '',
                                'parent_repeater' => 'field_624cb04a8965d',
                            ),
                        ),
                    ),
                    array(
                        'key' => 'field_640af84409bf1',
                        'label' => 'Instant Wins Admin Email Notification',
                        'name' => 'instant_wins_admin_email_notification',
                        'type' => 'email',
                        'instructions' => 'If empty this value defaults to the admin email address.',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => '',
                        'placeholder' => '',
                        'prepend' => '',
                        'append' => '',
                    ),
                    array(
                        'key' => 'field_640dbaf7cb7d5',
                        'label' => 'Instant Wins Table Layout',
                        'name' => 'instant_wins_table_layout',
                        'type' => 'true_false',
                        'instructions' => 'If checked, the instant wins layout on the product page will transform from the "Ticket" style to a table.',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'message' => '',
                        'default_value' => 0,
                        'ui' => 0,
                        'ui_on_text' => '',
                        'ui_off_text' => '',
                    ),
                ),
                'location' => array(
                    array(
                        array(
                            'param' => 'options_page',
                            'operator' => '==',
                            'value' => 'raffle-options',
                        ),
                    ),
                ),
                'menu_order' => 0,
                'position' => 'normal',
                'style' => 'default',
                'label_placement' => 'top',
                'instruction_placement' => 'label',
                'hide_on_screen' => '',
                'active' => true,
                'description' => '',
                'show_in_rest' => 0,
            ));


            acf_add_local_field_group(array(
                'key' => 'group_62a30cd8ce9db',
                'title' => 'Instant Wins',
                'fields' => array(
                    array(
                        'key' => 'field_subtitle',
                        'label' => 'Subtitle',
                        'name' => 'subtitle',
                        'type' => 'text',
                        'instructions' => 'Enter a subtitle for this section.',
                        'required' => 0,
                        'wrapper' => array(
                            'width' => '60',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => '',
                        'placeholder' => 'Enter subtitle here',
                        'maxlength' => '',
                    ),
                    array(
                        'key' => 'field_total_prizes',
                        'label' => 'Total Prizes',
                        'name' => 'total_prizes',
                        'type' => 'text',
                        'instructions' => 'Enter the total number of prizes.',
                        'required' => 0,
                        'wrapper' => array(
                            'width' => '20',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => '',
                        'placeholder' => '',
                        'min' => 0,
                        'step' => 1,
                    ),
                    
                    array(
                        'key' => 'field_total_value',
                        'label' => 'Total Value',
                        'name' => 'total_value',
                        'type' => 'text',
                        'instructions' => 'Enter the total value of all prizes.',
                        'required' => 0,
                        'wrapper' => array(
                            'width' => '20',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => '',
                        'placeholder' => '',
                        'min' => 0,
                        'step' => 0.01,
                    ),
                    array(
                        'key' => 'field_62a30ce2fd606',
                        'label' => 'Instant Tickets & Prizes',
                        'name' => 'instant_tickets_prizes',
                        'type' => 'repeater',
                        'instructions' => 'Add your winning instant ticket numbers + the prize related to them. This will be used to display on your competition page but also email the site admin and the winner when they win.',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'layout' => 'table',
                        'pagination' => 1,
                        'rows_per_page' => 20,
                        'min' => 0,
                        'max' => 0,
                        'collapsed' => '',
                        'button_label' => 'Add Row',
                        'sub_fields' => array(
                            // New sub-field: Instant Title
                            
                            // Modified Winning Ticket field to allow multiple numbers
                            array(
                                'key' => 'field_62a30dbdfd607',
                                'label' => 'Winning Ticket',
                                'name' => 'winning_ticket',
                                'type' => 'text', // Changed to text to allow multiple numbers
                                'instructions' => 'Enter winning ticket numbers separated by commas (e.g., 1, 2, 3).',
                                'required' => 1,
                                'conditional_logic' => 0,
                                'wrapper' => array(
                                    'width' => '',
                                    'class' => '',
                                    'id' => '',
                                ),
                                'default_value' => '',
                                'placeholder' => 'e.g., 1, 2, 3',
                                'prepend' => '',
                                'append' => '',
                                'maxlength' => '',
                                'parent_repeater' => 'field_62a30ce2fd606',
                            ),
                            // New sub-field: Instant Image
                            array(
                                'key' => 'field_instant_image',
                                'label' => 'Prize Image',
                                'name' => 'd_prize_image',
                                'type' => 'image',
                                'instructions' => 'Upload an image for this instant win.',
                                'required' => 0,
                                'conditional_logic' => 0,
                                'wrapper' => array(
                                    'width' => '',
                                    'class' => '',
                                    'id' => '',
                                ),
                                'return_format' => 'url', // Options: 'array', 'url', 'id'
                                'preview_size' => 'medium', // Thumbnail size for preview
                                'library' => 'all', // Options: 'all', 'uploadedTo'
                                'min_width' => '',
                                'min_height' => '',
                                'min_size' => '',
                                'max_width' => '',
                                'max_height' => '',
                                'max_size' => '',
                                'mime_types' => '',
                                'parent_repeater' => 'field_62a30ce2fd606',
                            ),
							// New sub-field: Prize Icon
							array(
								'key' => 'field_icon_prize',
								'label' => 'Prize Icon',
								'name' => 'icon_prize',
								'type' => 'image',
								'instructions' => 'Upload an icon image for this prize.',
								'required' => 0,
								'conditional_logic' => 0,
								'wrapper' => array(
									'width' => '',
									'class' => '',
									'id' => '',
								),
								'return_format' => 'url', // Options: 'array', 'url', 'id'
								'preview_size' => 'medium', // Thumbnail size for preview
								'library' => 'all', // Options: 'all', 'uploadedTo'
								'min_width' => '',
								'min_height' => '',
								'min_size' => '',
								'max_width' => '',
								'max_height' => '',
								'max_size' => '',
								'mime_types' => '',
								'parent_repeater' => 'field_62a30ce2fd606', // giữ nguyên ID repeater gốc
							),
							// New sub-field: Wheel Color
							array(
								'key' => 'field_wheel_color',
								'label' => 'Wheel Color',
								'name' => 'wheel_color',
								'type' => 'color_picker',
								'instructions' => 'Select a color for this wheel segment.',
								'required' => 0,
								'conditional_logic' => 0,
								'wrapper' => array(
									'width' => '',
									'class' => '',
									'id' => '',
								),
								'default_value' => '', 
								'enable_opacity' => 0, 
								'parent_repeater' => 'field_62a30ce2fd606', 
							),
							// New sub-field: Wheel Text Color
							array(
								'key' => 'field_wheel_text_color',
								'label' => 'Wheel Text Color',
								'name' => 'wheel_text_color',
								'type' => 'color_picker',
								'instructions' => 'Select a text color for this wheel segment.',
								'required' => 0,
								'conditional_logic' => 0,
								'wrapper' => array(
									'width' => '',
									'class' => '',
									'id' => '',
								),
								'default_value' => '#000000', // màu mặc định (đen)
								'enable_opacity' => 0,
								'parent_repeater' => 'field_62a30ce2fd606', // giữ nguyên ID repeater gốc
							),


                            // Existing Prize field
                            array(
                                'key' => 'field_62a30e5efd608',
                                'label' => 'Prize',
                                'name' => 'instant_prize',
                                'type' => 'text',
                                'instructions' => 'Add a short description of your prize!',
                                'required' => 1,
                                'conditional_logic' => 0,
                                'wrapper' => array(
                                    'width' => '',
                                    'class' => '',
                                    'id' => '',
                                ),
                                'default_value' => '',
                                'placeholder' => '',
                                'prepend' => '',
                                'append' => '',
                                'maxlength' => '',
                                'parent_repeater' => 'field_62a30ce2fd606',
                            ),
                            // Existing Credit Wallet Automatically field
                            array(
                                'key' => 'field_640b01f0e32ee',
                                'label' => 'Credit Wallet Automatically',
                                'name' => 'credit_wallet_automatically',
                                'type' => 'true_false',
                                'instructions' => 'By selecting this box, the user will be credited the amount in the following box and not the "Prize" box. The prize box is only for DISPLAY.',
                                'required' => 0,
                                'conditional_logic' => 0,
                                'wrapper' => array(
                                    'width' => '',
                                    'class' => '',
                                    'id' => '',
                                ),
                                'message' => '',
                                'default_value' => 0,
                                'ui' => 0,
                                'ui_on_text' => '',
                                'ui_off_text' => '',
                                'parent_repeater' => 'field_62a30ce2fd606',
                            ),
                            // Existing Win Credit Amount field
                            array(
                                'key' => 'field_640b0261e32ef',
                                'label' => 'Win Credit Amount',
                                'name' => 'win_credit_amount',
                                'type' => 'number',
                                'instructions' => 'This is the amount of credit that will be added to a customer\'s account instantly if won. Whole Amounts Only.',
                                'required' => 1,
                                'conditional_logic' => array(
                                    array(
                                        array(
                                            'field' => 'field_640b01f0e32ee',
                                            'operator' => '==',
                                            'value' => '1',
                                        ),
                                    ),
                                ),
                                'wrapper' => array(
                                    'width' => '',
                                    'class' => '',
                                    'id' => '',
                                ),
                                'default_value' => '',
                                'min' => 0,
                                'max' => '',
                                'placeholder' => '',
                                'step' => 'any',
                                'prepend' => '',
                                'append' => '',
                                'parent_repeater' => 'field_62a30ce2fd606',
                            ),
                        ),
                    ),
                ),
                'location' => array(
                    array(
                        array(
                            'param' => 'post_type',
                            'operator' => '==',
                            'value' => 'product',
                        ),
                    ),
                ),
                'menu_order' => 1,
                'position' => 'normal',
                'style' => 'default',
                'label_placement' => 'top',
                'instruction_placement' => 'label',
                'hide_on_screen' => '',
                'active' => true,
                'description' => '',
                'show_in_rest' => 0,
            ));

        endif;

        //Slider Settings
        if (function_exists('acf_add_local_field_group')) :

            acf_add_local_field_group(array(
                'key' => 'group_64655b1cc0812',
                'title' => 'Slider Settings',
                'fields' => array(
                    array(
                        'key' => 'field_64655b1c0b7e3',
                        'label' => 'Disable Slider',
                        'name' => 'disable_slider',
                        'type' => 'true_false',
                        'instructions' => '',
                        'required' => 0,
                        'conditional_logic' => 0,
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'message' => '',
                        'default_value' => 0,
                        'ui' => 0,
                        'ui_on_text' => '',
                        'ui_off_text' => '',
                    ),
                    array(
                        'key' => 'field_64655b660b7e4',
                        'label' => 'Default Start Value',
                        'name' => 'default_start_value',
                        'type' => 'number',
                        'instructions' => '',
                        'required' => 0,
                        'conditional_logic' => array(
                            array(
                                array(
                                    'field' => 'field_64655b1c0b7e3',
                                    'operator' => '!=',
                                    'value' => '1',
                                ),
                            ),
                        ),
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => 5,
                        'min' => '',
                        'max' => '',
                        'placeholder' => '',
                        'step' => '',
                        'prepend' => '',
                        'append' => '',
                    ),
                    array(
                        'key' => 'field_64655bd00b7e5',
                        'label' => 'Override Max Tickets Shown',
                        'name' => 'override_max',
                        'type' => 'text',
                        'instructions' => '',
                        'required' => 0,
                        'conditional_logic' => array(
                            array(
                                array(
                                    'field' => 'field_64655b1c0b7e3',
                                    'operator' => '!=',
                                    'value' => '1',
                                ),
                            ),
                        ),
                        'wrapper' => array(
                            'width' => '',
                            'class' => '',
                            'id' => '',
                        ),
                        'default_value' => '',
                        'maxlength' => '',
                        'placeholder' => '',
                        'prepend' => '',
                        'append' => '',
                    ),
                ),
                'location' => array(
                    array(
                        array(
                            'param' => 'post_type',
                            'operator' => '==',
                            'value' => 'product',
                        ),
                    ),
                ),
                'menu_order' => 0,
                'position' => 'normal',
                'style' => 'default',
                'label_placement' => 'top',
                'instruction_placement' => 'label',
                'hide_on_screen' => '',
                'active' => true,
                'description' => '',
                'show_in_rest' => 0,
            ));

        endif;
    }


    /**
     * Send Instant Win Notification
     **/
    public function send_win_notification($order_id)
    {
        if (!$order_id) {
            return;
        }

        if (!get_post_meta($order_id, '_thankyou_action_done', true)) {
            $order = wc_get_order($order_id);
            // Flag the action as done (to avoid repetitions on reload for example)
            $order->update_meta_data('_thankyou_action_done', true);
            $order->save();

            foreach ($order->get_items() as $item) {
                $product_id = $item->get_product_id();
                $product =  wc_get_product($product_id);

                //Check if this is an instant win product
                if (!$product || !have_rows('instant_tickets_prizes', $product_id)) {
                    continue;
                }

                //Get prizes
                $instantWins = get_field('instant_tickets_prizes', $product_id);

                $wrongAnswer = false;
                foreach ($item->get_formatted_meta_data() as $meta_id => $meta) {
                    // Check if wrong answer is enabled if so and they get it wrong
                    // dont send the notification or credit
                    if ($meta->key == __('Answer', 'wc-lottery-pn')) {
                        if (get_option('lottery_remove_ticket_wrong_answer', 'no') == 'yes') {
                            $answers_ids = array_keys(wc_lottery_pn_get_true_answers($product->get_id()));
                            if (!in_array($meta->value, $answers_ids)) {
                                $wrongAnswer = true;
                            }
                        }
                    }
                }

                if ($wrongAnswer) {
                    $order->add_order_note('Instant Win found but customer got the answer wrong. The customer was not notified, nor was the admin as "Remove ticket numbers from orders with wrong answer." is enabled. If automatic site credit - this was not applied.');
                    continue;
                }


                foreach ($item->get_formatted_meta_data() as $meta_id => $meta) {
                    foreach ($instantWins as $win) {

                        if ($meta->key === 'Ticket number') {
                            

                            $winning_ticket = explode(',', $win['winning_ticket']);
                            // var_dump($winning_ticket);
                             if (in_array($meta->value, $winning_ticket)) {

                                $message = '<p><strong>An "Instant Win" has been won: ' . $win['instant_prize'] . '</strong></p>';
                                    $userMessage = '<p><strong>Congratulations! You have won!! - ' . $win['instant_prize'] . '</strong></p>';

                                if (function_exists('woo_wallet')) {
                                    if ($win['credit_wallet_automatically']) {
                                        $ticketCode = 'Instant Win! ' . $win['instant_prize'] . ', Order ID: ' . $order_id . ', Ticket: ' . $meta->value . ', Code:' .  $item->get_product_id() . '-' . $meta->value;
                                        $duplicateCheck = false;
                                        foreach (get_wallet_transactions(array('user_id' => $order->get_user_id())) as $transaction) {
                                            if ($transaction->details == $ticketCode) {
                                                $duplicateCheck = true;
                                            }
                                        }
                                        if (!$duplicateCheck) {
                                            woo_wallet()->wallet->credit($order->get_user_id(), (int)$win['win_credit_amount'], $ticketCode);
                                        }

                                        $message .= '<br/><p><strong>This ' . get_woocommerce_currency_symbol() . $win['win_credit_amount'] . ' instant win has been paid directly into the customers site wallet.</strong></p><br/>';
                                        $userMessage .= '<br/><p><strong>This instant win has been paid directly into your website wallet to spend as you wish!</strong></p><br/>';
                                    } else {
                                        $userMessage .= '<br/><p>We will be in touch within 24 hours.</p>';
                                    }
                                } else {
                                    $userMessage .= '<br/><p>We will be in touch within 24 hours.</p>';
                                }


                                $message .= '<ul>';
                                $message .= '<li>Competition: ' . $product->get_title() . '</li>';
                                $message .= '<li>Ticket Number: ' . $meta->value . '</li>';
                                $message .= '<li>Prize: ' . $win['instant_prize']  . '</li>';
                                $message .= '<li>---------------------</li>';
                                $message .= '<li>Name: ' . $order->get_billing_first_name() . ' ' . $order->get_billing_last_name() . '</li>';
                                $message .= '<li>Order: <a href="' . get_site_url()  . '/wp-admin/post.php?post=' . $order_id . '&action=edit">' . $order_id . '</a></li>';
                                $message .= '<li>Phone: ' . $order->get_billing_phone() . '</li>';
                                $message .= '<li>Email: ' . $order->get_billing_email() . '</li>';
                                $message .= '</ul>';

                                $userMessage .= '<ul>';
                                $userMessage .= '<li>Ticket Number: ' . $meta->value . '</li>';
                                $userMessage .= '<li>Your Prize: ' . $win['instant_prize']  . '</li>';
                                $userMessage .= '</ul>';


                                $order->add_order_note($message);

                                // Get woocommerce mailer from instance
                                $mailer = WC()->mailer();

                                // Wrap message using woocommerce html email template
                                $wrapped_message = $mailer->wrap_message('NEW INSTANT WINNER', $message);

                                // Create new WC_Email instance
                                $wc_email = new WC_Email;

                                // Style the wrapped message with woocommerce inline styles
                                $html_message = $wc_email->style_inline($wrapped_message);

                                $to = get_field('instant_wins_admin_email_notification', 'options');
                                if (!$to) {
                                    $to = get_bloginfo('admin_email');
                                }

                                wp_insert_comment(array(
                                    'comment_post_ID'      => $order_id,
                                    'comment_author'       => $order->get_billing_first_name() . ' ' . $order->get_billing_last_name(),
                                    'comment_author_email' => $order->get_billing_email(),
                                    'comment_author_url'   => '',
                                    'comment_content'      => $win['instant_prize'] . ' - ' . $order->get_billing_first_name() . ' ' . $order->get_billing_last_name() . '  - Ticket #' . $meta->value,
                                    'comment_agent'        => 'WooCommerce',
                                    'comment_type'         => 'instatnt_win',
                                    'comment_parent'       => 0,
                                    'comment_approved'     => 1,
                                ));


                                // Send the email using wordpress mail function
                                $mailer->send(
                                    $to,
                                    'New Instant Winner: ' .  $order->get_billing_first_name() . ' ' . $order->get_billing_last_name()  . ' (' . $win['instant_prize'] . ') ID:' . $order_id,
                                    $html_message,
                                    array('Content-Type: text/html; charset=UTF-8')
                                );

                                // Send the user an instant win email
                                $userEmail = WC()->mailer();
                                $userWrapped_message = $userEmail->wrap_message(esc_html('YOU\'RE AN INSTANT WINNER!'), $userMessage);
                                $wcEmail = new WC_Email;
                                $userEmail->send(
                                    $order->get_billing_email(),
                                    "You're a winner! - " . $win['instant_prize'],
                                    $wcEmail->style_inline($userWrapped_message),
                                    array('Content-Type: text/html; charset=UTF-8')
                                );

                            }
                        }
                    }
                }
            }
        }
    }

    /** ACF CSV */
    public function add_csv_upload_instants($post_type)
    {
        if ($post_type == 'product') {
            add_meta_box(
                'instant_wins_data_meta',
                'Import Instant Wins Via CSV',
                [$this,'show_custom_meta_box_2'],
                null,
                'side',
                'default'
            );
        }
    }

    public function show_custom_meta_box_2()
    {
        wp_nonce_field(basename(__FILE__), 'wpse_our_nonce');
        ?>
            <label for="instant_wins">Upload CSV File to create competitors</label>
            <input id="instant_wins_data" type="file" name="instant_wins_data" value="">
            <p>By uploading a CSV it will remove all existing instant wins and upload all the lines in your CSV.</p>
            <p>Your CSV shold be as follows:</p>
            <p>Ticket Number, Prize Title, Auto Payout 1 for yes, 0 for no, Credit Amount</p>
            <p>e.g</p>
            <table style="width:100%;">
                <tr>
                    <td style="border:1px solid gray;">100</td>
                    <td style="border:1px solid gray;">£10 Site Credit</td>
                    <td style="border:1px solid gray;">1</td>
                    <td style="border:1px solid gray;">10</td>
                </tr>
                <tr>
                    <td style="border:1px solid gray;">123</td>
                    <td style="border:1px solid gray;">iPhone</td>
                    <td style="border:1px solid gray;">0</td>
                    <td style="border:1px solid gray;"></td>
                </tr>
            </table>
        <?php
    }

    public function update_edit_form_csv_upload_instants()
    {
        echo 'enctype="multipart/form-data"';
    }

    public function import_instants_csv($post_id)
    {
        global $wpdb;
        // verify nonce
        if (!isset($_POST['wpse_our_nonce']) || !wp_verify_nonce($_POST['wpse_our_nonce'], basename(__FILE__))) {
            return 'nonce not verified';
        }

        // check autosave
        if (wp_is_post_autosave($post_id)) {
            return 'autosave';
        }

        //check post revision
        if (wp_is_post_revision($post_id)) {
            return 'revision';
        }

        // check permissions
        if ('events' == $_POST['post_type']) {
            if (!current_user_can('edit_page', $post_id)) {
                return 'cannot edit page';
            }
        } elseif (!current_user_can('edit_post', $post_id)) {
            return 'cannot edit post';
        }
        if (!empty($_FILES['instant_wins_data']['name'])) {
            $upload = wp_upload_bits($_FILES['instant_wins_data']['name'], null, file_get_contents($_FILES['instant_wins_data']['tmp_name']));
            acf_remove_local_field_group('field_62a30dbdfd607');
            acf_remove_local_field_group('field_62a30e5efd608');
            acf_remove_local_field_group('field_640b01f0e32ee');
            acf_remove_local_field_group('field_640b0261e32ef');
            $file = fopen($upload['url'], 'r');
            $i = 0;

            ini_set("memory_limit", -1);
            set_time_limit(0);

            $wpdb->query("DELETE FROM $wpdb->postmeta WHERE meta_key LIKE '%instant_tickets_prizes%' AND post_id = $post_id");

            $values = [];
            while (($line = fgetcsv($file)) !== false) {

                $values[] = array( 'post_id' => $post_id, 'meta_key' => 'instant_tickets_prizes_' . $i . '_winning_ticket', 'meta_value' => $line[0]);
                $values[] = array( 'post_id' => $post_id, 'meta_key' => '_instant_tickets_prizes_' . $i . '_winning_ticket', 'meta_value' => 'field_62a30dbdfd607');
                $values[] = array( 'post_id' => $post_id, 'meta_key' => 'instant_tickets_prizes_' . $i . '_instant_prize', 'meta_value' => $line[1]);
                $values[] = array( 'post_id' => $post_id, 'meta_key' => '_instant_tickets_prizes_' . $i . '_instant_prize', 'meta_value' => 'field_62a30e5efd608');
                $values[] = array( 'post_id' => $post_id, 'meta_key' => 'instant_tickets_prizes_' . $i . '_credit_wallet_automatically', 'meta_value' => empty($line[2]) ? 0 : $line[2]);
                $values[] = array( 'post_id' => $post_id, 'meta_key' => '_instant_tickets_prizes_' . $i . '_credit_wallet_automatically', 'meta_value' => 'field_640b01f0e32ee');
                $values[] = array( 'post_id' => $post_id, 'meta_key' => 'instant_tickets_prizes_' . $i . '_win_credit_amount', 'meta_value' => $line[3]);
                $values[] = array( 'post_id' => $post_id, 'meta_key' => '_instant_tickets_prizes_' . $i . '_win_credit_amount', 'meta_value' => 'field_640b0261e32ef');

                $i++;
            }
            fclose($file);



            foreach(array_chunk($values, 500) as $chunk) {
                $this->wpdb_bulk_insert($wpdb->postmeta, $chunk);
            }

            update_post_meta($post_id, 'instant_tickets_prizes', $i);
            update_post_meta($post_id, '_instant_tickets_prizes', 'field_62a30ce2fd606');

        }
    }

    public function wpdb_bulk_insert($table, $rows)
    {
        global $wpdb;

        // Extract column list from first row of data
        $columns = array_keys($rows[0]);
        asort($columns);
        $columnList = '`' . implode('`, `', $columns) . '`';

        // Start building SQL, initialise data and placeholder arrays
        $sql = "INSERT INTO `$table` ($columnList) VALUES\n";
        $placeholders = array();
        $data = array();

        // Build placeholders for each row, and add values to data array
        foreach ($rows as $row) {
            ksort($row);
            $rowPlaceholders = array();

            foreach ($row as $key => $value) {
                $data[] = $value;
                $rowPlaceholders[] = is_numeric($value) ? '%d' : '%s';
            }

            $placeholders[] = '(' . implode(', ', $rowPlaceholders) . ')';
        }

        // Stitch all rows together
        $sql .= implode(",\n", $placeholders);

        // Run the query.  Returns number of affected rows.
        return $wpdb->query($wpdb->prepare($sql, $data));
    }



    public function order_status_changed_check($order_id, $old_status, $new_status, $order)
    {
        if ($new_status == "completed" || $new_status == "processing") {
            $this->send_win_notification($order_id);
        }
    }
}