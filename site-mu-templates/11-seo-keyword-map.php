<?php
/**
 * Plugin Name: B2B SEO Keyword Map
 * Description: Keyword-mapped <title> + meta description for home, product categories, products and key pages. Generic template — fill the 〈placeholder〉 copy below per client before deploy.
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

function hjkm_cat_titles() {
	return array();
}

function hjkm_page_descs() {
	return array(
		'about'   => '〈法定公司名〉 — B2B 〈品类描述〉 supplier behind the 〈品牌A〉 and 〈品牌B〉 brands, supported by 〈工厂/供应链名〉. 〈核心品类词1〉, 〈核心品类词2〉, 〈核心品类词3〉 and 〈核心品类词4〉.',
		'contact' => 'Contact 〈品牌A〉 about your 〈品类〉 project — send your logo, quantity and delivery date through the inquiry form for pricing and shipping options.',
	);
}

add_filter( 'pre_get_document_title', 'hjkm_title', 99 );
function hjkm_title( $t ) {
	if ( is_front_page() ) {
		return '〈品牌A〉 & 〈品牌B〉 | 〈品类定位词〉';
	}
	if ( is_tax( 'product_cat' ) ) {
		$o = get_queried_object();
		$m = hjkm_cat_titles();
		if ( $o && isset( $m[ $o->slug ] ) ) return $m[ $o->slug ];
	}
	if ( is_singular( 'product' ) ) {
		return get_the_title() . ' | 〈品牌A〉 〈品类词〉';
	}
	if ( is_page() ) {
		$s = get_queried_object()->post_name;
		if ( 'about' === $s )   return 'About Us | 〈品牌A〉 & 〈品牌B〉 〈定位词〉';
		if ( 'contact' === $s ) return 'Contact Us | Request a 〈品类〉 Quote - 〈品牌A〉';
		if ( 'shop' === $s )    return '〈品类目录页标题词〉 | 〈品牌A〉 & 〈品牌B〉';
	}
	return $t;
}

add_action( 'wp_head', 'hjkm_meta_description', 1 );
function hjkm_meta_description() {
	$d = '';
	if ( is_front_page() ) {
		$d = '〈核心品类词列表〉 and promotional products. B2B custom solutions from 〈法定公司名〉.';
	} elseif ( is_tax( 'product_cat' ) ) {
		$o = get_queried_object();
		if ( $o && $o->description ) $d = wp_html_excerpt( wp_strip_all_tags( $o->description ), 158, '…' );
	} elseif ( is_singular( 'product' ) ) {
		$p = get_queried_object();
		$d = wp_strip_all_tags( get_the_title( $p ) ) . ' — custom product by 〈品牌A〉 & 〈品牌B〉. View photos, MOQ and pricing, then send your logo and quantity for a quotation.';
	} elseif ( is_page() ) {
		$m = hjkm_page_descs();
		$s = get_queried_object()->post_name;
		if ( isset( $m[ $s ] ) ) $d = $m[ $s ];
	}
	if ( $d ) {
		echo '<meta name="description" content="' . esc_attr( $d ) . '">' . "\n";
	}
}
