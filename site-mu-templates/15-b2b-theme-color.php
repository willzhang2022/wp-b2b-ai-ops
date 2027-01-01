<?php
/**
 * Plugin Name: B2B Theme Color (brand accent picker)
 * Description: 客户后台自助换品牌主色：外观→自定义→品牌主色。默认 #1D4432。
 * Version:     1.0
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'customize_register', function ( WP_Customize_Manager $wp_customize ) {
	$wp_customize->add_section( 'b2b_brand', array(
		'title'    => '品牌主色 / Brand Color',
		'priority' => 25,
	) );
	$wp_customize->add_setting( 'b2b_brand_color', array(
		'default'           => '#1D4432',
		'sanitize_callback' => 'sanitize_hex_color',
	) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'b2b_brand_color', array(
		'label'       => '品牌主色（影响按钮、链接高亮、页头下载按钮、页脚强调色）',
		'description' => '改动会全站生效。建议选深色系以保证白底文字对比度。',
		'section'     => 'b2b_brand',
	) ) );
} );

// 全站注入：覆盖主题默认 --brand-accent
add_action( 'wp_head', function () {
	$color = sanitize_hex_color( get_theme_mod( 'b2b_brand_color', '#1D4432' ) );
	if ( ! $color || '#1D4432' === $color ) { return; } // 默认色不注入，省一次覆盖
	printf( "<style id='b2b-brand-color'>:root{--brand-accent:%s;}</style>\n", esc_attr( $color ) );
}, 20 );
