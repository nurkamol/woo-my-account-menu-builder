<?php
/**
 * Plugin Name: Woo My Account Menu Builder
 * Plugin URI: https://github.com/nurkamol/woo-my-account-menu-builder
 * Description: Universal GUI builder for WooCommerce My Account menu. Drag & drop reorder, custom endpoints & links, icons (Dashicons + FontAwesome), role-based visibility, badges, separators, export/import JSON, and white-label mode.
 * Version: 1.1.0
 * Author: Nurkamol Vakhidov
 * Author URI: https://nurkamol.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: woo-myaccount-builder
 * Domain Path: /languages
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * WC requires at least: 5.0
 * WC tested up to: 9.6
 *
 * @package WooMyAccountMenuBuilder
 * @author  Nurkamol Vakhidov <nurkamol@gmail.com>
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'WMAB_VERSION', '1.1.0' );
define( 'WMAB_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'WMAB_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'WMAB_PLUGIN_FILE', __FILE__ );
define( 'WMAB_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

/**
 * Main plugin class.
 */
final class WooMyAccountMenuBuilder {

    private static $instance = null;

    public static function instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action( 'plugins_loaded', [ $this, 'init' ] );
        register_activation_hook( __FILE__, [ $this, 'activate' ] );
        register_deactivation_hook( __FILE__, [ $this, 'deactivate' ] );
    }

    /**
     * Initialize plugin.
     */
    public function init() {
        if ( ! class_exists( 'WooCommerce' ) ) {
            add_action( 'admin_notices', [ $this, 'wc_missing_notice' ] );
            return;
        }

        require_once WMAB_PLUGIN_DIR . 'includes/class-wmab-settings.php';
        require_once WMAB_PLUGIN_DIR . 'includes/class-wmab-frontend.php';
        require_once WMAB_PLUGIN_DIR . 'includes/class-wmab-endpoints.php';

        WMAB_Settings::instance();
        WMAB_Frontend::instance();
        WMAB_Endpoints::instance();

        // Plugin action links.
        add_filter( 'plugin_action_links_' . WMAB_PLUGIN_BASENAME, [ $this, 'action_links' ] );

        // White-label: hide plugin from list if enabled.
        $wl = WMAB_Settings::get_white_label();
        if ( ! empty( $wl['enabled'] ) && ! empty( $wl['hide_plugin'] ) ) {
            add_filter( 'all_plugins', [ $this, 'hide_plugin' ] );
        }
    }

    /**
     * Plugin action links.
     */
    public function action_links( $links ) {
        $settings_link = '<a href="' . admin_url( 'admin.php?page=wc-settings&tab=wmab' ) . '">' . __( 'Settings', 'woo-myaccount-builder' ) . '</a>';
        array_unshift( $links, $settings_link );
        return $links;
    }

    /**
     * Hide plugin from plugins list (white-label).
     */
    public function hide_plugin( $plugins ) {
        $plugin_file = plugin_basename( __FILE__ );
        if ( isset( $plugins[ $plugin_file ] ) ) {
            unset( $plugins[ $plugin_file ] );
        }
        return $plugins;
    }

    /**
     * WooCommerce missing notice.
     */
    public function wc_missing_notice() {
        echo '<div class="notice notice-error"><p><strong>' .
            esc_html__( 'Woo My Account Menu Builder', 'woo-myaccount-builder' ) .
            '</strong>: ' .
            esc_html__( 'WooCommerce is required. Please install and activate WooCommerce.', 'woo-myaccount-builder' ) .
            '</p></div>';
    }

    /**
     * Activation.
     */
    public function activate() {
        update_option( 'wmab_flush_rewrite', true );
    }

    /**
     * Deactivation.
     */
    public function deactivate() {
        flush_rewrite_rules();
    }
}

WooMyAccountMenuBuilder::instance();
