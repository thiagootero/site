<?php
/**
 * Template for displaying default template Counters Box element.
 *
 *
 * @author      ThimPress
 * @package     Thim_Builder/Templates
 * @version     1.0.0
 * @author      Thimpress, leehld
 */

/**
 * Prevent loading this file directly
 */
defined( 'ABSPATH' ) || exit;

$counters_value = $counters_label = $icon = $label = $counter_color = $border_color = '';

if ( $params['counters_label'] <> '' ) {
	$counters_label = $params['counters_label'];
}

if ( $params['border_color'] <> '' ) {
	$border_color = 'style="border:1px solid ' . $params['border_color'] . '"';
}

if ( $params['counter_color'] <> '' ) {
	$counter_color = 'style="color:' . $params['counter_color'] . '"';
}

$e = '';
if ( $params['counters_value'] <> '' ) {
	$counters_value = (int) $params['counters_value'];
	$length_number  = (int) $params['display_number'];
	if ( $counters_value >= 1000 && strlen( $counters_value ) > $length_number ) {
		$mod            = $counters_value % 1000;
		$counters_value = $counters_value / 1000;
		$e              = esc_html__( 'K', 'charitywp' );
		if ( $mod ) {
			$e .= esc_html__( '+', 'charitywp' );
		}
	}
}
if ( $params['icon'] == '' ) {
	$params['icon'] = 'none';
}
if ( $params['icon'] != 'none' ) {
	if ( strpos( $params['icon'], 'fa' ) !== false ) {
		$icon ='<i class="' . $params['icon'] . '" '.ent2ncr( $border_color ).'></i>';
	} else {
		$icon = '<i class="fa fa-' . $params['icon'] . '"'.ent2ncr( $border_color ).'></i>';
	}
}

$line    = isset( $params['show_line'] ) ? $params['show_line'] : 'no-line';
$padding = isset( $params['padding'] ) ? $params['padding'] : 'has-padding';

$counter_id = 'counter_' . uniqid();

$before_counters_value = ( isset( $params['before_counters_value'] ) && $params['before_counters_value'] != '' ) ? $params['before_counters_value'] : '';

echo '<div id="' . esc_attr( $counter_id ) . '" class="counter-box ' . esc_attr( $padding ) . ' ' . esc_attr( $line ) . '" ' . ent2ncr( $counter_color ) . '>';
if ( $icon ) {
	echo '<div class="icon-counter-box">' . ent2ncr( $icon ) . '</div>';
}
if ( $counters_label != '' ) {
	$label = '<span class="counter-box-content">' . esc_html( $counters_label ) . '</span>';
}
if ( $counters_value != '' ) {
	echo '<div class="content-box-percentage">
			<div class="counter-number"><span class="before">' . esc_html( $before_counters_value ) . '</span><span class="display-percentage" data-from="0" data-to="' . esc_attr( $counters_value ) . '" data-speed="20000" >' . esc_html( $counters_value ) . '</span>' . esc_html( $e ) . '</div><div class="counter-label">' . ent2ncr( $label ) . '</div></div>';
}

echo '</div>';
?>