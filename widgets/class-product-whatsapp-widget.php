<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! class_exists( 'Elementor\Widget_Base' ) ) {
    return;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Background;

class PWBE_Product_WhatsApp_Widget extends Widget_Base {

    public function get_name() {
        return 'pwbe_whatsapp_button';
    }

    public function get_title() {
        return esc_html__( 'Product WhatsApp Button', 'pwbe' );
    }

    public function get_icon() {
        return 'eicon-whatsapp';
    }

    public function get_categories() {
        return [ 'pwbe-category', 'general' ];
    }

    public function get_keywords() {
        return [ 'whatsapp', 'product', 'woocommerce', 'contact', 'button' ];
    }

    /**
     * Format phone number for WhatsApp API
     * Removes all non-numeric characters and ensures proper format
     */
    private function format_phone_number( $phone ) {
        // Remove all non-numeric characters except plus
        $phone = preg_replace( '/[^0-9+]/', '', $phone );
        
        // Remove any leading plus if exists (will add back)
        $phone = ltrim( $phone, '+' );
        
        // Remove any leading zeros
        $phone = ltrim( $phone, '0' );
        
        // For Bangladesh numbers (starts with 880 or 1)
        if ( preg_match( '/^880/', $phone ) ) {
            $phone = $phone; // Keep as is
        } 
        // For Israeli numbers (starts with 972)
        elseif ( preg_match( '/^972/', $phone ) ) {
            $phone = $phone; // Keep as is
        }
        // If number starts with 0 (local format)
        elseif ( preg_match( '/^0/', $phone ) ) {
            $phone = preg_replace( '/^0/', '', $phone );
        }
        
        return $phone;
    }

    protected function register_controls() {

        /* ---------------- CONTENT SECTION ---------------- */
        $this->start_controls_section(
            'content_section',
            [
                'label' => esc_html__( 'Content', 'pwbe' ),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'phone',
            [
                'label' => esc_html__( 'WhatsApp Number', 'pwbe' ),
                'type' => Controls_Manager::TEXT,
                'default' => '972532461714',
                'description' => esc_html__( 'Enter phone number with country code. Examples: 972532461714, 8801750396604, +972532461714', 'pwbe' ),
                'label_block' => true,
                'placeholder' => '972532461714 or 8801750396604',
            ]
        );

        $this->add_control(
            'phone_note',
            [
                'type' => Controls_Manager::RAW_HTML,
                'raw' => '<strong style="color: #25D366;">📱 Phone Number Format Tips:</strong><br>• Israeli: 972532461714<br>• Bangladesh: 8801750396604<br>• Use country code without + sign',
                'content_classes' => 'elementor-descriptor',
            ]
        );

        $this->add_control(
            'agent_name',
            [
                'label' => esc_html__( 'Agent Name', 'pwbe' ),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__( 'Customer Support', 'pwbe' ),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'status',
            [
                'label' => esc_html__( 'Status Text', 'pwbe' ),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__( 'Online', 'pwbe' ),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'button_text',
            [
                'label' => esc_html__( 'Button Text', 'pwbe' ),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__( 'Contact on WhatsApp', 'pwbe' ),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'message_template',
            [
                'label' => esc_html__( 'Message Template', 'pwbe' ),
                'type' => Controls_Manager::TEXTAREA,
                'default' => "Hi, I'm interested in: {product_name}\nProduct URL: {product_url}",
                'description' => esc_html__( 'Available variables: {product_name}, {product_id}, {product_url}, {product_price}', 'pwbe' ),
                'label_block' => true,
                'rows' => 4,
            ]
        );

        $this->add_control(
            'icon',
            [
                'label' => esc_html__( 'Custom Icon', 'pwbe' ),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => '',
                ],
                'description' => esc_html__( 'Leave empty to use default WhatsApp icon', 'pwbe' ),
            ]
        );

        $this->add_control(
            'show_agent',
            [
                'label' => esc_html__( 'Show Agent Name', 'pwbe' ),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'yes',
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'show_status',
            [
                'label' => esc_html__( 'Show Status', 'pwbe' ),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'layout',
            [
                'label' => esc_html__( 'Layout', 'pwbe' ),
                'type' => Controls_Manager::SELECT,
                'default' => 'horizontal',
                'options' => [
                    'horizontal' => esc_html__( 'Horizontal', 'pwbe' ),
                    'vertical' => esc_html__( 'Vertical', 'pwbe' ),
                ],
            ]
        );

        $this->end_controls_section();

        /* ---------------- STYLE SECTION ---------------- */
        $this->start_controls_section(
            'style_wrapper',
            [
                'label' => esc_html__( 'Button Style', 'pwbe' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'background',
                'label' => esc_html__( 'Background', 'pwbe' ),
                'types' => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .pwbe-btn',
                'fields_options' => [
                    'background' => [
                        'default' => 'classic',
                    ],
                    'color' => [
                        'default' => '#25D366',
                    ],
                ],
            ]
        );

        $this->add_control(
            'hover_bg',
            [
                'label' => esc_html__( 'Hover Background Color', 'pwbe' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .pwbe-btn:hover' => 'background-color: {{VALUE}} !important;',
                ],
                'default' => '#128C7E',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'border',
                'selector' => '{{WRAPPER}} .pwbe-btn',
            ]
        );

        $this->add_control(
            'border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'pwbe' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .pwbe-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'default' => [
                    'top' => '8',
                    'right' => '8',
                    'bottom' => '8',
                    'left' => '8',
                    'unit' => 'px',
                    'isLinked' => true,
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'shadow',
                'selector' => '{{WRAPPER}} .pwbe-btn',
            ]
        );

        $this->add_responsive_control(
            'padding',
            [
                'label' => esc_html__( 'Padding', 'pwbe' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .pwbe-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'default' => [
                    'top' => '12',
                    'right' => '20',
                    'bottom' => '12',
                    'left' => '20',
                    'unit' => 'px',
                    'isLinked' => false,
                ],
            ]
        );

        $this->end_controls_section();

        /* ---------------- TYPOGRAPHY SECTION ---------------- */
        $this->start_controls_section(
            'style_text',
            [
                'label' => esc_html__( 'Typography', 'pwbe' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'agent_heading',
            [
                'label' => esc_html__( 'Agent Name', 'pwbe' ),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'agent_typo',
                'selector' => '{{WRAPPER}} .agent-name',
            ]
        );

        $this->add_control(
            'agent_color',
            [
                'label' => esc_html__( 'Agent Color', 'pwbe' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .agent-name' => 'color: {{VALUE}};',
                ],
                'default' => '#ffffff',
            ]
        );

        $this->add_control(
            'status_heading',
            [
                'label' => esc_html__( 'Status Text', 'pwbe' ),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'status_typo',
                'selector' => '{{WRAPPER}} .status-text',
            ]
        );

        $this->add_control(
            'status_color',
            [
                'label' => esc_html__( 'Status Color', 'pwbe' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .status-text' => 'color: {{VALUE}};',
                ],
                'default' => '#e0e0e0',
            ]
        );

        $this->add_control(
            'btn_text_heading',
            [
                'label' => esc_html__( 'Button Text', 'pwbe' ),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'btn_typo',
                'selector' => '{{WRAPPER}} .btn-text',
            ]
        );

        $this->add_control(
            'btn_color',
            [
                'label' => esc_html__( 'Button Text Color', 'pwbe' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .btn-text' => 'color: {{VALUE}};',
                ],
                'default' => '#ffffff',
            ]
        );

        $this->end_controls_section();

        /* ---------------- ICON SECTION ---------------- */
        $this->start_controls_section(
            'style_icon',
            [
                'label' => esc_html__( 'Icon', 'pwbe' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'icon_size',
            [
                'label' => esc_html__( 'Icon Size', 'pwbe' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em' ],
                'range' => [
                    'px' => [
                        'min' => 16,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .pwbe-icon img' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .pwbe-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 24,
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_gap',
            [
                'label' => esc_html__( 'Icon Spacing', 'pwbe' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .pwbe-btn' => 'gap: {{SIZE}}{{UNIT}};',
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 10,
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        // Check if we're on a product page
        $is_edit_mode = \Elementor\Plugin::$instance->editor->is_edit_mode();
        $is_preview_mode = \Elementor\Plugin::$instance->preview->is_preview_mode();
        
        if ( ! is_product() && ! $is_edit_mode && ! $is_preview_mode ) {
            if ( current_user_can( 'edit_posts' ) ) {
                echo '<div class="pwbe-notice">⚠️ ' . esc_html__( 'This widget only works on WooCommerce product pages.', 'pwbe' ) . '</div>';
            }
            return;
        }

        global $product;
        
        // Get product data
        if ( ! $product && function_exists( 'wc_get_product' ) ) {
            $product_id = get_the_ID();
            $product = wc_get_product( $product_id );
        }
        
        if ( ! $product && ! $is_edit_mode && ! $is_preview_mode ) {
            return;
        }

        $settings = $this->get_settings_for_display();

        // Format phone number properly
        $raw_phone = ! empty( $settings['phone'] ) ? $settings['phone'] : '';
        $formatted_phone = $this->format_phone_number( $raw_phone );
        
        // Debug info for admin
        if ( $is_edit_mode && empty( $raw_phone ) ) {
            echo '<div class="pwbe-notice">⚠️ ' . esc_html__( 'Please enter a WhatsApp number in the Content section.', 'pwbe' ) . '</div>';
            return;
        }

        // Prepare product data
        $product_id = $product ? $product->get_id() : '123';
        $title = $product ? $product->get_name() : 'Sample Product';
        $url = $product ? get_permalink( $product_id ) : home_url();
        $price = $product ? $product->get_price() : '$99.99';

        // Process message template
        $message = $settings['message_template'];
        $message = str_replace( '{product_id}', $product_id, $message );
        $message = str_replace( '{product_name}', $title, $message );
        $message = str_replace( '{product_url}', $url, $message );
        $message = str_replace( '{product_price}', $price, $message );

        // Build WhatsApp URL - using wa.me which handles numbers better
        $wa_url = "https://wa.me/{$formatted_phone}?text=" . rawurlencode( $message );

        // Check for custom icon or use default
        $icon_html = '';
        if ( ! empty( $settings['icon']['url'] ) ) {
            $icon_html = '<div class="pwbe-icon"><img src="' . esc_url( $settings['icon']['url'] ) . '" alt="WhatsApp"></div>';
        } else {
            $icon_html = '<div class="pwbe-icon">' . $this->get_default_icon() . '</div>';
        }

        // Layout class
        $layout_class = 'pwbe-layout-' . $settings['layout'];

        ?>
        
        <a class="pwbe-btn <?php echo esc_attr( $layout_class ); ?>" href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer nofollow">
            
            <?php echo $icon_html; ?>
            
            <div class="pwbe-content">
                
                <?php if ( $settings['show_agent'] === 'yes' && ! empty( $settings['agent_name'] ) ) : ?>
                    <div class="agent-name"><?php echo esc_html( $settings['agent_name'] ); ?></div>
                <?php endif; ?>
                
                <?php if ( $settings['show_status'] === 'yes' && ! empty( $settings['status'] ) ) : ?>
                    <div class="status-text"><?php echo esc_html( $settings['status'] ); ?></div>
                <?php endif; ?>
                
                <?php if ( ! empty( $settings['button_text'] ) ) : ?>
                    <div class="btn-text"><?php echo esc_html( $settings['button_text'] ); ?></div>
                <?php endif; ?>
                
            </div>
            
        </a>

        <style>
            .pwbe-btn {
                display: inline-flex;
                align-items: center;
                text-decoration: none;
                transition: all 0.3s ease;
                cursor: pointer;
            }
            
            .pwbe-btn:hover {
                text-decoration: none;
                transform: translateY(-2px);
            }
            
            .pwbe-layout-vertical {
                flex-direction: column;
                text-align: center;
            }
            
            .pwbe-layout-horizontal {
                flex-direction: row;
            }
            
            .pwbe-content {
                display: flex;
                flex-direction: column;
                justify-content: center;
            }
            
            .pwbe-layout-vertical .pwbe-content {
                align-items: center;
            }
            
            .pwbe-icon {
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }
            
            .pwbe-icon svg {
                display: block;
            }
            
            .agent-name, .status-text, .btn-text {
                line-height: 1.4;
            }
            
            .pwbe-notice {
                padding: 10px 15px;
                background: #f8d7da;
                color: #721c24;
                border-radius: 4px;
                font-size: 14px;
                border-left: 4px solid #dc3545;
            }
        </style>

        <?php
    }

    private function get_default_icon() {
        return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white" width="24" height="24">
            <path d="M12.032 2.002c-5.524 0-9.996 4.472-9.996 9.996 0 1.764.46 3.498 1.348 5.008l-1.38 4.988 5.125-1.35c1.462.79 3.124 1.21 4.903 1.21 5.524 0 9.996-4.472 9.996-9.996s-4.472-9.996-9.996-9.996zm0 18.392c-1.5 0-2.98-.408-4.27-1.186l-.306-.182-3.045.802.814-2.966-.198-.316c-.876-1.37-1.34-2.95-1.34-4.604 0-4.6 3.746-8.346 8.346-8.346s8.346 3.746 8.346 8.346-3.746 8.346-8.346 8.346zm5.68-6.25c-.31-.156-1.83-.903-2.114-1.006-.284-.104-.49-.156-.696.156-.206.312-.796 1.006-.976 1.212-.18.206-.36.232-.67.076-.31-.156-1.31-.483-2.494-1.538-.922-.82-1.544-1.834-1.724-2.144-.18-.31-.02-.478.135-.632.14-.14.31-.36.466-.54.156-.18.208-.31.312-.516.104-.206.052-.386-.026-.54-.078-.156-.696-1.676-.954-2.296-.25-.604-.504-.522-.696-.532-.18-.01-.386-.01-.592-.01-.206 0-.54.078-.822.39-.282.312-1.076 1.052-1.076 2.564s1.102 2.974 1.256 3.18c.154.206 2.168 3.308 5.248 4.638.732.316 1.304.504 1.75.646.736.234 1.406.2 1.936.122.59-.086 1.82-.744 2.076-1.462.256-.718.256-1.332.18-1.462-.076-.13-.28-.208-.59-.364z"/>
        </svg>';
    }

    protected function content_template() {
        ?>
        <#
        var raw_phone = settings.phone || '';
        var formatted_phone = raw_phone.replace(/[^0-9+]/g, '').replace(/^\+/, '').replace(/^0/, '');
        
        var message = settings.message_template;
        message = message.replace('{product_id}', '123');
        message = message.replace('{product_name}', 'Sample Product');
        message = message.replace('{product_url}', 'https://example.com/product');
        message = message.replace('{product_price}', '$99.99');
        
        var wa_url = 'https://wa.me/' + formatted_phone + '?text=' + encodeURIComponent(message);
        var layout_class = 'pwbe-layout-' + settings.layout;
        #>
        
        <a class="pwbe-btn {{ layout_class }}" href="{{ wa_url }}" target="_blank" rel="noopener noreferrer">
            
            <div class="pwbe-icon">
                <# if (settings.icon && settings.icon.url) { #>
                    <img src="{{ settings.icon.url }}" alt="WhatsApp">
                <# } else { #>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white" width="24" height="24">
                        <path d="M12.032 2.002c-5.524 0-9.996 4.472-9.996 9.996 0 1.764.46 3.498 1.348 5.008l-1.38 4.988 5.125-1.35c1.462.79 3.124 1.21 4.903 1.21 5.524 0 9.996-4.472 9.996-9.996s-4.472-9.996-9.996-9.996zm0 18.392c-1.5 0-2.98-.408-4.27-1.186l-.306-.182-3.045.802.814-2.966-.198-.316c-.876-1.37-1.34-2.95-1.34-4.604 0-4.6 3.746-8.346 8.346-8.346s8.346 3.746 8.346 8.346-3.746 8.346-8.346 8.346zm5.68-6.25c-.31-.156-1.83-.903-2.114-1.006-.284-.104-.49-.156-.696.156-.206.312-.796 1.006-.976 1.212-.18.206-.36.232-.67.076-.31-.156-1.31-.483-2.494-1.538-.922-.82-1.544-1.834-1.724-2.144-.18-.31-.02-.478.135-.632.14-.14.31-.36.466-.54.156-.18.208-.31.312-.516.104-.206.052-.386-.026-.54-.078-.156-.696-1.676-.954-2.296-.25-.604-.504-.522-.696-.532-.18-.01-.386-.01-.592-.01-.206 0-.54.078-.822.39-.282.312-1.076 1.052-1.076 2.564s1.102 2.974 1.256 3.18c.154.206 2.168 3.308 5.248 4.638.732.316 1.304.504 1.75.646.736.234 1.406.2 1.936.122.59-.086 1.82-.744 2.076-1.462.256-.718.256-1.332.18-1.462-.076-.13-.28-.208-.59-.364z"/>
                    </svg>
                <# } #>
            </div>
            
            <div class="pwbe-content">
                <# if (settings.show_agent === 'yes' && settings.agent_name) { #>
                    <div class="agent-name">{{ settings.agent_name }}</div>
                <# } #>
                
                <# if (settings.show_status === 'yes' && settings.status) { #>
                    <div class="status-text">{{ settings.status }}</div>
                <# } #>
                
                <# if (settings.button_text) { #>
                    <div class="btn-text">{{ settings.button_text }}</div>
                <# } #>
            </div>
            
        </a>
        <?php
    }
}