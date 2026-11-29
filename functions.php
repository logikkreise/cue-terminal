<?php
/**
 * Cue Terminal child theme.
 *
 * Copyright (C) 2026 cloudkreise. Licensed under GPL-2.0-or-later, see LICENSE.
 * Based on Cue, (C) 2024 SiteNerdy, GPL-2.0-or-later.
 *
 * @package cue-terminal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CUE_TERMINAL_VERSION', '1.0.1' );

/**
 * Front-end assets: extra CSS that theme.json cannot express, and the small
 * script that adds language labels, copy buttons and PowerShell highlighting
 * to code blocks.
 */
function cue_terminal_assets() {
	$base = get_stylesheet_directory_uri() . '/assets';
	wp_enqueue_style( 'cue-terminal', $base . '/css/terminal.css', array(), CUE_TERMINAL_VERSION );
	wp_enqueue_script( 'cue-terminal-code', $base . '/js/code.js', array(), CUE_TERMINAL_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
}
add_action( 'wp_enqueue_scripts', 'cue_terminal_assets' );

/** Same CSS in the editor so posts look like the front end while writing. */
function cue_terminal_editor_styles() {
	add_editor_style( 'assets/css/terminal.css' );
}
add_action( 'after_setup_theme', 'cue_terminal_editor_styles' );

/** Block styles the author can pick in the editor. */
function cue_terminal_block_styles() {
	foreach ( array( 'core/group', 'core/quote', 'core/paragraph' ) as $block ) {
		register_block_style( $block, array( 'name' => 'ck-note', 'label' => __( 'Note', 'cue-terminal' ) ) );
		register_block_style( $block, array( 'name' => 'ck-important', 'label' => __( 'Important', 'cue-terminal' ) ) );
		register_block_style( $block, array( 'name' => 'ck-caution', 'label' => __( 'Caution', 'cue-terminal' ) ) );
	}
}
add_action( 'init', 'cue_terminal_block_styles' );

/**
 * Site title: colour the leading "PS >" like a prompt.
 */
function cue_terminal_site_title( $html, $block ) {
	if ( 'core/site-title' !== $block['blockName'] ) {
		return $html;
	}
	return preg_replace( '/>(\s*)PS\s*(&gt;|>)\s*/', '>$1<span class="ck-prompt">PS&nbsp;&gt;</span>', $html, 1 );
}
add_filter( 'render_block', 'cue_terminal_site_title', 10, 2 );

/**
 * Category list with class "ck-chips": add an "all" chip and show names as
 * lower-case slugs (entra-id, exchange-online).
 */
function cue_terminal_category_chips( $html, $block ) {
	if ( 'core/categories' !== $block['blockName'] || empty( $block['attrs']['className'] ) || false === strpos( $block['attrs']['className'], 'ck-chips' ) ) {
		return $html;
	}
	$html = preg_replace_callback(
		'/(<a [^>]*>)([^<]+)(<\/a>)/',
		function ( $m ) {
			$label = strtolower( trim( preg_replace( '/\s+/', '-', html_entity_decode( $m[2] ) ) ) );
			return $m[1] . esc_html( $label ) . $m[3];
		},
		$html
	);
	$current = ( is_home() || is_front_page() ) ? ' current-cat' : '';
	$all     = '<li class="cat-item ck-all' . $current . '"><a href="' . esc_url( home_url( '/' ) ) . '">all</a></li>';
	return preg_replace( '/(<ul[^>]*>)/', '$1' . $all, $html, 1 );
}
add_filter( 'render_block', 'cue_terminal_category_chips', 10, 2 );

/**
 * Callouts: a paragraph or quote that starts with "Caution:", "Important:",
 * "Note:", "Warning:" or "Tip:" (or GitHub style "[!IMPORTANT]") gets the
 * matching callout style automatically, so older posts need no edits.
 */
function cue_terminal_auto_callouts( $html, $block ) {
	if ( ! in_array( $block['blockName'], array( 'core/paragraph', 'core/quote' ), true ) || is_admin() ) {
		return $html;
	}
	$text = ltrim( wp_strip_all_tags( $html ) );
	if ( ! preg_match( '/^\[?!?(caution|warning|important|note|tip)\]?\s*:?/i', $text, $m ) ) {
		return $html;
	}
	$kind = strtolower( $m[1] );
	$map  = array(
		'caution'   => 'ck-caution',
		'warning'   => 'ck-caution',
		'important' => 'ck-important',
		'note'      => 'ck-note',
		'tip'       => 'ck-note',
	);
	// Only when the keyword is a label, not the first word of a sentence.
	if ( ! preg_match( '/^\[!|^(caution|warning|important|note|tip)\s*:|^(CAUTION|WARNING|IMPORTANT|NOTE|TIP)\b/', $text ) ) {
		return $html;
	}
	$tags = new WP_HTML_Tag_Processor( $html );
	if ( $tags->next_tag() ) {
		$tags->add_class( 'is-style-' . $map[ $kind ] );
		$tags->add_class( 'ck-auto' );
		return $tags->get_updated_html();
	}
	return $html;
}
add_filter( 'render_block', 'cue_terminal_auto_callouts', 10, 2 );

/**
 * Label buttons: older posts mark notes with a red Buttons block without a
 * link ("IMPORTANT", "CAUTION"). Turn those into a terminal-style label and
 * let CSS frame the block that follows as a callout.
 */
function cue_terminal_label_buttons( $html, $block ) {
	if ( 'core/buttons' !== $block['blockName'] || is_admin() || false !== strpos( $html, 'href=' ) ) {
		return $html;
	}
	$text = strtolower( trim( wp_strip_all_tags( $html ) ) );
	$map  = array(
		'caution'   => 'caution',
		'warning'   => 'caution',
		'important' => 'important',
		'note'      => 'note',
		'tip'       => 'note',
	);
	if ( ! isset( $map[ $text ] ) ) {
		return $html;
	}
	$tags = new WP_HTML_Tag_Processor( $html );
	if ( $tags->next_tag() ) {
		$tags->add_class( 'ck-label' );
		$tags->add_class( 'ck-label--' . $map[ $text ] );
		return $tags->get_updated_html();
	}
	return $html;
}
add_filter( 'render_block', 'cue_terminal_label_buttons', 10, 2 );

/** [ck_reading_time] for templates: "8 min read". */
function cue_terminal_reading_time() {
	$words = str_word_count( wp_strip_all_tags( get_post_field( 'post_content', get_the_ID() ) ) );
	$mins  = max( 1, (int) round( $words / 220 ) );
	/* translators: %d: minutes */
	return esc_html( sprintf( _n( '%d min read', '%d min read', $mins, 'cue-terminal' ), $mins ) );
}
add_shortcode( 'ck_reading_time', 'cue_terminal_reading_time' );

/** [ck_year] for the footer copyright line. */
add_shortcode(
	'ck_year',
	function () {
		return esc_html( wp_date( 'Y' ) );
	}
);
