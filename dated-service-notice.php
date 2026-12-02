<?php
/**
 * Plugin Name: Dated Service Notice
 * Description: Display a temporary notice through its final day in the site's time zone.
 * Version: 1.0.0
 * Requires at least: 5.3
 * Requires PHP: 7.4
 * License: GPL-2.0-or-later
 */

namespace Lycheen\DatedServiceNotice;

defined( 'ABSPATH' ) || exit;

function render_notice( $attributes, $content = null ) {
	$attributes = shortcode_atts( array( 'through' => '' ), $attributes, 'dated_service_notice' );
	$through    = $attributes['through'];
	$message    = trim( wp_strip_all_tags( (string) $content, true ) );

	if ( '' === $message || ! preg_match( '/^\d{4}-\d{2}-\d{2}$/D', $through ) ) {
		return '';
	}

	$last_day = \DateTimeImmutable::createFromFormat( '!Y-m-d', $through, wp_timezone() );
	if ( ! $last_day || $last_day->format( 'Y-m-d' ) !== $through ) {
		return '';
	}

	// Calendar midnight follows the site's local rules, including daylight-saving changes.
	$expires = $last_day->modify( '+1 day' )->getTimestamp();
	if ( current_datetime()->getTimestamp() >= $expires ) {
		return '';
	}

	wp_enqueue_script( 'lycheen-dated-service-notice', plugins_url( 'expiry.js', __FILE__ ), array(), '1.0.0', true );
	$label_id = wp_unique_id( 'dated-service-notice-' );
	return sprintf(
		'<aside class="dated-service-notice" aria-labelledby="%1$s" data-dated-notice-expires="%2$d"><p><strong id="%1$s">%3$s</strong><br>%4$s</p></aside>',
		esc_attr( $label_id ),
		$expires,
		esc_html__( 'Service notice', 'dated-service-notice' ),
		esc_html( $message )
	);
}

add_shortcode( 'dated_service_notice', __NAMESPACE__ . '\\render_notice' );
