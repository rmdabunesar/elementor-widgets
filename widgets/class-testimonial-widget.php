<?php
/**
 * Testimonial Widget Class
 *
 * @package ElementorWidgets
 */

namespace ElementorWidgets\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Utils;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Background;

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class Testimonial_Widget
 *
 * Renders client testimonials in either a CSS Grid or a Swiper.js carousel.
 */
class Testimonial_Widget extends Widget_Base {

    public function get_name(): string        { return 'ew_testimonial'; }
    public function get_title(): string       { return esc_html__( 'Testimonial Showcase', 'elementor-widgets' ); }
    public function get_icon(): string        { return 'eicon-testimonial-carousel'; }
    public function get_categories(): array   { return [ 'ew-widgets' ]; }
    public function get_keywords(): array     { return [ 'testimonial', 'review', 'client', 'carousel', 'grid', 'slider' ]; }
    public function get_style_depends(): array  { return [ 'swiper', 'ew-testimonial-style' ]; }
    public function get_script_depends(): array { return [ 'swiper', 'ew-testimonial-script' ]; }

    protected function register_controls(): void {
        $this->register_content_controls();
        $this->register_style_controls();
    }

    /**
     * Register all Content tab controls.
     */
    private function register_content_controls(): void {

        $this->start_controls_section(
            'section_layout',
            [
                'label' => esc_html__( 'Layout', 'elementor-widgets' ),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'layout',
            [
                'label'   => esc_html__( 'Display Layout', 'elementor-widgets' ),
                'type'    => Controls_Manager::SELECT,
                'default' => 'grid',
                'options' => [
                    'grid'     => esc_html__( 'Grid', 'elementor-widgets' ),
                    'carousel' => esc_html__( 'Carousel', 'elementor-widgets' ),
                ],
            ]
        );

        $this->add_responsive_control(
            'columns',
            [
                'label'          => esc_html__( 'Columns', 'elementor-widgets' ),
                'type'           => Controls_Manager::SELECT,
                'default'        => '3',
                'tablet_default' => '2',
                'mobile_default' => '1',
                'options'        => [
                    '1' => '1',
                    '2' => '2',
                    '3' => '3',
                    '4' => '4',
                ],
                'condition' => [ 'layout' => 'grid' ],
                'selectors' => [
                    '{{WRAPPER}} .ew-grid' => 'grid-template-columns: repeat({{VALUE}}, 1fr);',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_testimonials',
            [
                'label' => esc_html__( 'Testimonials', 'elementor-widgets' ),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'client_name',
            [
                'label'       => esc_html__( 'Client Name', 'elementor-widgets' ),
                'type'        => Controls_Manager::TEXT,
                'default'     => esc_html__( 'Jane Doe', 'elementor-widgets' ),
                'label_block' => true,
                'dynamic'     => [ 'active' => true ],
            ]
        );

        $repeater->add_control(
            'client_position',
            [
                'label'       => esc_html__( 'Position / Company', 'elementor-widgets' ),
                'type'        => Controls_Manager::TEXT,
                'default'     => esc_html__( 'CEO, Acme Corp', 'elementor-widgets' ),
                'label_block' => true,
                'dynamic'     => [ 'active' => true ],
            ]
        );

        $repeater->add_control(
            'client_image',
            [
                'label'   => esc_html__( 'Client Photo', 'elementor-widgets' ),
                'type'    => Controls_Manager::MEDIA,
                'default' => [ 'url' => Utils::get_placeholder_image_src() ],
                'dynamic' => [ 'active' => true ],
            ]
        );

        $repeater->add_control(
            'rating',
            [
                'label'   => esc_html__( 'Star Rating', 'elementor-widgets' ),
                'type'    => Controls_Manager::SELECT,
                'default' => '5',
                'options' => [
                    '1' => '★',
                    '2' => '★★',
                    '3' => '★★★',
                    '4' => '★★★★',
                    '5' => '★★★★★',
                ],
            ]
        );

        $repeater->add_control(
            'testimonial_text',
            [
                'label'      => esc_html__( 'Testimonial', 'elementor-widgets' ),
                'type'       => Controls_Manager::TEXTAREA,
                'default'    => esc_html__( 'Working with this team was an absolute pleasure. They delivered beyond our expectations and on time.', 'elementor-widgets' ),
                'rows'       => 5,
                'dynamic'    => [ 'active' => true ],
            ]
        );

        $this->add_control(
            'testimonials',
            [
                'label'       => esc_html__( 'Testimonials', 'elementor-widgets' ),
                'type'        => Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => $this->get_default_testimonials(),
                'title_field' => '{{{ client_name }}}',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_carousel',
            [
                'label'     => esc_html__( 'Carousel Options', 'elementor-widgets' ),
                'tab'       => Controls_Manager::TAB_CONTENT,
                'condition' => [ 'layout' => 'carousel' ],
            ]
        );

        $this->add_responsive_control(
            'carousel_slides',
            [
                'label'          => esc_html__( 'Slides Per View', 'elementor-widgets' ),
                'type'           => Controls_Manager::SELECT,
                'default'        => '3',
                'tablet_default' => '2',
                'mobile_default' => '1',
                'options'        => [
                    '1' => '1',
                    '2' => '2',
                    '3' => '3',
                    '4' => '4',
                ],
            ]
        );

        $this->add_control(
            'carousel_autoplay',
            [
                'label'        => esc_html__( 'Autoplay', 'elementor-widgets' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__( 'Yes', 'elementor-widgets' ),
                'label_off'    => esc_html__( 'No', 'elementor-widgets' ),
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'carousel_autoplay_speed',
            [
                'label'     => esc_html__( 'Autoplay Speed (ms)', 'elementor-widgets' ),
                'type'      => Controls_Manager::NUMBER,
                'default'   => 4000,
                'min'       => 1000,
                'max'       => 10000,
                'step'      => 500,
                'condition' => [ 'carousel_autoplay' => 'yes' ],
            ]
        );

        $this->add_control(
            'carousel_loop',
            [
                'label'        => esc_html__( 'Infinite Loop', 'elementor-widgets' ),
                'type'         => Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'show_arrows',
            [
                'label'        => esc_html__( 'Navigation Arrows', 'elementor-widgets' ),
                'type'         => Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'show_dots',
            [
                'label'        => esc_html__( 'Pagination Dots', 'elementor-widgets' ),
                'type'         => Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'carousel_gap',
            [
                'label'   => esc_html__( 'Gap Between Slides (px)', 'elementor-widgets' ),
                'type'    => Controls_Manager::NUMBER,
                'default' => 24,
                'min'     => 0,
                'max'     => 80,
            ]
        );

        $this->end_controls_section();
    }

    /**
     * Register all Style tab controls.
     */
    private function register_style_controls(): void {

        $this->start_controls_section(
            'section_card_style',
            [
                'label' => esc_html__( 'Card', 'elementor-widgets' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'card_background',
                'label'    => esc_html__( 'Background', 'elementor-widgets' ),
                'types'    => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .ew-card',
            ]
        );

        $this->add_responsive_control(
            'card_padding',
            [
                'label'      => esc_html__( 'Padding', 'elementor-widgets' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', 'rem' ],
                'default'    => [
                    'top'    => '32',
                    'right'  => '28',
                    'bottom' => '32',
                    'left'   => '28',
                    'unit'   => 'px',
                ],
                'selectors'  => [
                    '{{WRAPPER}} .ew-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'card_border_radius',
            [
                'label'      => esc_html__( 'Border Radius', 'elementor-widgets' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'default'    => [ 'top' => '16', 'right' => '16', 'bottom' => '16', 'left' => '16', 'unit' => 'px' ],
                'selectors'  => [
                    '{{WRAPPER}} .ew-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'card_box_shadow',
                'selector' => '{{WRAPPER}} .ew-card',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'card_border',
                'selector' => '{{WRAPPER}} .ew-card',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_text_style',
            [
                'label' => esc_html__( 'Testimonial Text', 'elementor-widgets' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'text_color',
            [
                'label'     => esc_html__( 'Color', 'elementor-widgets' ),
                'type'      => Controls_Manager::COLOR,
                'default'   => '#4a5568',
                'selectors' => [
                    '{{WRAPPER}} .ew-text' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'text_typography',
                'selector' => '{{WRAPPER}} .ew-text',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_name_style',
            [
                'label' => esc_html__( 'Name & Position', 'elementor-widgets' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'name_color',
            [
                'label'     => esc_html__( 'Name Color', 'elementor-widgets' ),
                'type'      => Controls_Manager::COLOR,
                'default'   => '#1a202c',
                'selectors' => [
                    '{{WRAPPER}} .ew-client-name' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'name_typography',
                'selector' => '{{WRAPPER}} .ew-client-name',
            ]
        );

        $this->add_control(
            'position_color',
            [
                'label'     => esc_html__( 'Position Color', 'elementor-widgets' ),
                'type'      => Controls_Manager::COLOR,
                'default'   => '#718096',
                'selectors' => [
                    '{{WRAPPER}} .ew-client-position' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'position_typography',
                'selector' => '{{WRAPPER}} .ew-client-position',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_avatar_style',
            [
                'label' => esc_html__( 'Avatar', 'elementor-widgets' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'avatar_size',
            [
                'label'      => esc_html__( 'Size', 'elementor-widgets' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range'      => [ 'px' => [ 'min' => 40, 'max' => 120 ] ],
                'default'    => [ 'size' => 64, 'unit' => 'px' ],
                'selectors'  => [
                    '{{WRAPPER}} .ew-avatar'     => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .ew-avatar img' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'avatar_border_radius',
            [
                'label'      => esc_html__( 'Border Radius', 'elementor-widgets' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range'      => [ '%' => [ 'min' => 0, 'max' => 50 ], 'px' => [ 'min' => 0, 'max' => 60 ] ],
                'default'    => [ 'size' => 50, 'unit' => '%' ],
                'selectors'  => [
                    '{{WRAPPER}} .ew-avatar img' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'avatar_border',
                'selector' => '{{WRAPPER}} .ew-avatar img',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_stars_style',
            [
                'label' => esc_html__( 'Star Rating', 'elementor-widgets' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'stars_color',
            [
                'label'     => esc_html__( 'Stars Color', 'elementor-widgets' ),
                'type'      => Controls_Manager::COLOR,
                'default'   => '#f6ad55',
                'selectors' => [
                    '{{WRAPPER}} .ew-stars' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'stars_size',
            [
                'label'      => esc_html__( 'Stars Size', 'elementor-widgets' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em' ],
                'range'      => [ 'px' => [ 'min' => 10, 'max' => 40 ] ],
                'default'    => [ 'size' => 18, 'unit' => 'px' ],
                'selectors'  => [
                    '{{WRAPPER}} .ew-stars' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_nav_style',
            [
                'label'     => esc_html__( 'Carousel Navigation', 'elementor-widgets' ),
                'tab'       => Controls_Manager::TAB_STYLE,
                'condition' => [ 'layout' => 'carousel' ],
            ]
        );

        $this->add_control(
            'arrow_color',
            [
                'label'     => esc_html__( 'Arrow Color', 'elementor-widgets' ),
                'type'      => Controls_Manager::COLOR,
                'default'   => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .swiper-button-next::after' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .swiper-button-prev::after' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'arrow_bg_color',
            [
                'label'     => esc_html__( 'Arrow Background', 'elementor-widgets' ),
                'type'      => Controls_Manager::COLOR,
                'default'   => '#4a5568',
                'selectors' => [
                    '{{WRAPPER}} .swiper-button-next' => 'background: {{VALUE}};',
                    '{{WRAPPER}} .swiper-button-prev' => 'background: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'dot_color',
            [
                'label'     => esc_html__( 'Dot Color', 'elementor-widgets' ),
                'type'      => Controls_Manager::COLOR,
                'default'   => '#4a5568',
                'selectors' => [
                    '{{WRAPPER}} .swiper-pagination-bullet'        => 'background: {{VALUE}};',
                    '{{WRAPPER}} .swiper-pagination-bullet-active' => 'background: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    /**
     * Output the widget HTML on the frontend (and in the editor preview).
     */
    protected function render(): void {
        $settings = $this->get_settings_for_display();

        if ( empty( $settings['testimonials'] ) ) {
            return;
        }

        if ( 'carousel' === $settings['layout'] ) {
            $this->render_carousel( $settings );
        } else {
            $this->render_grid( $settings );
        }
    }

    /**
     * Render the Grid layout.
     */
    private function render_grid( array $settings ): void {
        echo '<div class="ew-wrapper ew-grid-wrapper">';
        echo '<div class="ew-grid">';

        foreach ( $settings['testimonials'] as $item ) {
            $this->render_testimonial_card( $item, $settings );
        }

        echo '</div>';
        echo '</div>';
    }

    /**
     * Render the Swiper Carousel layout.
     * Settings are passed as data-* attributes so JS can read them safely.
     */
    private function render_carousel( array $settings ): void {
        // Build safe JSON config for JS
        $swiper_config = wp_json_encode( [
            'slidesPerView'  => (int) ( $settings['carousel_slides'] ?? 3 ),
            'spaceBetween'   => (int) ( $settings['carousel_gap'] ?? 24 ),
            'loop'           => ( 'yes' === ( $settings['carousel_loop'] ?? 'yes' ) ),
            'autoplay'       => ( 'yes' === ( $settings['carousel_autoplay'] ?? 'yes' ) )
                                ? [ 'delay' => (int) ( $settings['carousel_autoplay_speed'] ?? 4000 ), 'disableOnInteraction' => false ]
                                : false,
            'navigation'     => ( 'yes' === ( $settings['show_arrows'] ?? 'yes' ) )
                                ? [ 'nextEl' => '.swiper-button-next', 'prevEl' => '.swiper-button-prev' ]
                                : false,
            'pagination'     => ( 'yes' === ( $settings['show_dots'] ?? 'yes' ) )
                                ? [ 'el' => '.swiper-pagination', 'clickable' => true ]
                                : false,
            'breakpoints'    => [
                0       => [ 'slidesPerView' => 1 ],
                768     => [ 'slidesPerView' => (int) ( $settings['carousel_slides_tablet'] ?? 2 ) ],
                1024    => [ 'slidesPerView' => (int) ( $settings['carousel_slides'] ?? 3 ) ],
            ],
        ] );

        $show_arrows = 'yes' === ( $settings['show_arrows'] ?? 'yes' );
        $show_dots   = 'yes' === ( $settings['show_dots'] ?? 'yes' );

        echo '<div class="ew-wrapper ew-carousel-wrapper">';
        printf( '<div class="swiper ew-swiper" data-swiper-config=\'%s\'>', esc_attr( $swiper_config ) );
        echo '<div class="swiper-wrapper">';

        foreach ( $settings['testimonials'] as $item ) {
            echo '<div class="swiper-slide">';
            $this->render_testimonial_card( $item, $settings );
            echo '</div>';
        }

        echo '</div>'; // .swiper-wrapper

        if ( $show_dots ) {
            echo '<div class="swiper-pagination"></div>';
        }
        if ( $show_arrows ) {
            echo '<div class="swiper-button-prev"></div>';
            echo '<div class="swiper-button-next"></div>';
        }

        echo '</div>'; // .ew-swiper
        echo '</div>'; // .ew-carousel-wrapper
    }

    /**
     * Render a single testimonial card.
     * All dynamic output is properly escaped.
     */
    private function render_testimonial_card( array $item, array $settings ): void {
        $rating  = isset( $item['rating'] ) ? (int) $item['rating'] : 5;
        $stars   = str_repeat( '★', $rating ) . str_repeat( '☆', 5 - $rating );
        $has_img = ! empty( $item['client_image']['url'] );

        ?>
        <div class="ew-card">

            <div class="ew-stars" aria-label="<?php printf( esc_attr__( '%d out of 5 stars', 'elementor-widgets' ), $rating ); ?>">
                <?php echo esc_html( $stars ); ?>
            </div>

            <blockquote class="ew-text">
                <?php echo wp_kses_post( $item['testimonial_text'] ?? '' ); ?>
            </blockquote>

            <div class="ew-client">
                <?php if ( $has_img ) : ?>
                <div class="ew-avatar">
                    <?php
                    echo wp_get_attachment_image(
                        $item['client_image']['id'] ?? 0,
                        'thumbnail',
                        false,
                        [
                            'alt'     => esc_attr( $item['client_name'] ?? '' ),
                            'loading' => 'lazy',
                            'class'   => 'ew-avatar-img',
                        ]
                    );
                    // Fallback: if attachment ID is 0, use raw URL
                    if ( empty( $item['client_image']['id'] ) ) {
                        printf(
                            '<img src="%s" alt="%s" loading="lazy" class="ew-avatar-img">',
                            esc_url( $item['client_image']['url'] ),
                            esc_attr( $item['client_name'] ?? '' )
                        );
                    }
                    ?>
                </div>
                <?php endif; ?>

                <div class="ew-client-info">
                    <span class="ew-client-name"><?php echo esc_html( $item['client_name'] ?? '' ); ?></span>
                    <?php if ( ! empty( $item['client_position'] ) ) : ?>
                    <span class="ew-client-position"><?php echo esc_html( $item['client_position'] ); ?></span>
                    <?php endif; ?>
                </div>
            </div>

        </div>
        <?php
    }

    /**
     * Return sample testimonials for the widget's default state.
     */
    private function get_default_testimonials(): array {
        return [
            [
                'client_name'      => 'Sarah Johnson',
                'client_position'  => 'CTO, TechVision Inc.',
                'testimonial_text' => 'The team delivered an exceptional product. Their attention to detail and commitment to quality is truly remarkable. I wouldn\'t hesitate to recommend them.',
                'rating'           => '5',
                'client_image'     => [ 'url' => Utils::get_placeholder_image_src() ],
            ],
            [
                'client_name'      => 'Michael Chen',
                'client_position'  => 'Founder, StartupHub',
                'testimonial_text' => 'Outstanding results and professional service from start to finish. They understood exactly what we needed and exceeded our expectations every step of the way.',
                'rating'           => '5',
                'client_image'     => [ 'url' => Utils::get_placeholder_image_src() ],
            ],
            [
                'client_name'      => 'Emily Rodriguez',
                'client_position'  => 'Marketing Director, GrowthCo',
                'testimonial_text' => 'Truly a game-changer for our business. The new website has increased our conversion rate by 40% in just three months. Incredible work!',
                'rating'           => '5',
                'client_image'     => [ 'url' => Utils::get_placeholder_image_src() ],
            ],
        ];
    }
}