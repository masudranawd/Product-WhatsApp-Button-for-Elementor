<?php
/**
 * Plugin Name: Product WhatsApp Button for Elementor
 * Description: Adds a WhatsApp button widget for WooCommerce products in Elementor
 * Version: 1.0.0
 * Author: Masud Rana
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

/**
 * Main plugin class
 */
final class PWBE_Product_WhatsApp_Plugin {

    private static $instance = null;

    public static function instance() {
        if ( is_null( self::$instance ) ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct() {
        add_action( 'plugins_loaded', [ $this, 'init' ] );
    }

    public function init() {
        // Check if Elementor is loaded
        if ( ! did_action( 'elementor/loaded' ) ) {
            add_action( 'admin_notices', [ $this, 'elementor_missing_notice' ] );
            return;
        }

        // Check if WooCommerce is active
        if ( ! class_exists( 'WooCommerce' ) ) {
            add_action( 'admin_notices', [ $this, 'woocommerce_missing_notice' ] );
            return;
        }

        // Register widget
        add_action( 'elementor/widgets/register', [ $this, 'register_widgets' ] );
        
        // Add widget category
        add_action( 'elementor/elements/categories_registered', [ $this, 'add_widget_category' ] );
    }

    public function elementor_missing_notice() {
        ?>
        <div class="notice notice-warning is-dismissible">
            <p><?php esc_html_e( 'Product WhatsApp Button for Elementor requires Elementor to be installed and activated.', 'pwbe' ); ?></p>
        </div>
        <?php
    }

    public function woocommerce_missing_notice() {
        ?>
        <div class="notice notice-warning is-dismissible">
            <p><?php esc_html_e( 'Product WhatsApp Button for Elementor requires WooCommerce to be installed and activated.', 'pwbe' ); ?></p>
        </div>
        <?php
    }

    public function register_widgets( $widgets_manager ) {
        require_once __DIR__ . '/widgets/class-product-whatsapp-widget.php';
        $widgets_manager->register( new PWBE_Product_WhatsApp_Widget() );
    }

    public function add_widget_category( $elements_manager ) {
        $elements_manager->add_category(
            'pwbe-category',
            [
                'title' => esc_html__( 'Product WhatsApp', 'pwbe' ),
                'icon' => 'eicon-whatsapp',
            ]
        );
    }
}

// Initialize the plugin
PWBE_Product_WhatsApp_Plugin::instance();