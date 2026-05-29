<?php
/**
 * Plugin Name:       Elementor Widgets
 * Plugin URI:        https://example.com/elementor-widgets
 * Description:       A professional Elementor widget that displays client testimonials in Grid and Carousel layouts with full style controls.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      8.0
 * Author:            Abu Nesar
 * Author URI:        https://example.com
 * License:           GPL-2.0+
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       elementor-widgets
 * Domain Path:       /languages
 *
 * @package ElementorWidgets
 */

if (! defined('ABSPATH')) {
    exit;
}

/**
 * Define plugin constants.
 */
define('EW_VERSION', '1.0.0');
define('EW_FILE', __FILE__);
define('EW_PATH', plugin_dir_path(__FILE__));
define('EW_URL', plugin_dir_url(__FILE__));
define('EW_ASSETS_URL', EW_URL . 'assets/');

/**
 * Main plugin bootstrap class.
 */
final class Elementor_Widgets {
    /**
     * Single instance.
     *
     * @var self|null
     */
    private static ?self $instance = null;

    /**
     * Return single instance.
     */
    public static function instance(): self {
        if (null === self::$instance) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    /**
     * Constructor.
     */
    private function __construct() {
        $this->init_hooks();
    }

    /**
     * Register hooks.
     */
    private function init_hooks(): void {
        add_action('elementor/elements/categories_registered', [$this, 'register_widget_category']);

        add_action('elementor/widgets/register', [$this, 'register_widgets']);

        add_action('wp_enqueue_scripts', [$this, 'enqueue_frontend_styles']);

        add_action('wp_enqueue_scripts', [$this, 'register_frontend_scripts']);

        add_action('init', [$this, 'load_textdomain']);
    }

    /**
     * Register custom widget category.
     */
    public function register_widget_category(\Elementor\Elements_Manager $elements_manager): void {
        $elements_manager->add_category(
            'ew-widgets',
            [
                'title' => esc_html__('My Widgets', 'elementor-widgets'),
                'icon'  => 'fa fa-plug',
            ]
        );
    }

    /**
     * Register Elementor widgets.
     */
    public function register_widgets(\Elementor\Widgets_Manager $widgets_manager): void {
        require_once EW_PATH . 'widgets/class-testimonial-widget.php';

        $widgets_manager->register(
            new \ElementorWidgets\Widgets\Testimonial_Widget()
        );
    }

    /**
     * Enqueue frontend styles.
     */
    public function enqueue_frontend_styles(): void {
        wp_enqueue_style(
            'ew-testimonial-style',
            EW_ASSETS_URL . 'css/testimonial.min.css',
            [],
            EW_VERSION
        );
    }

    /**
     * Register frontend scripts.
     */
    public function register_frontend_scripts(): void {
        wp_register_script(
            'ew-testimonial-script',
            EW_ASSETS_URL . 'js/testimonial.min.js',
            ['jquery'],
            EW_VERSION,
            true
        );
    }

    /**
     * Load plugin translations.
     */
    public function load_textdomain(): void {
        load_plugin_textdomain(
            'elementor-widgets',
            false,
            dirname(plugin_basename(EW_FILE)) . '/languages'
        );
    }
}

/**
 * Initialize plugin.
 */
Elementor_Widgets::instance();
