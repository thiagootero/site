<?php
$thim_animation = $des = $html = $css = $subtitle = $line_heading = $class = $no_title = $title='';
if ( $params['textcolor'] ) {
	$css .= 'color:' . $params['textcolor'] . ';';
}

if ( $params['font_heading'] == 'custom' ) {
	if ( isset( $params['custom_font_heading'] ) ) {
		$css .= ( $params['custom_font_heading']['custom_font_size'] <> '' ) ? 'font-size:' . $params['custom_font_heading']['custom_font_size'] . 'px;' : '';
	} else {
		$css .= ( $params['custom_font_size'] <> '' ) ? 'font-size:' . $params['custom_font_size'] . 'px;' : '';
	}

	if ( isset( $params['custom_font_heading'] ) ) {
		$css .= ( $params['custom_font_heading']['custom_font_style'] <> '' ) ? 'font-style:' . $params['custom_font_heading']['custom_font_style'] . ';' : '';
	} else {
		$css .= ( $params['custom_font_style'] <> '' ) ? 'font-style:' . $params['custom_font_style'] . ';' : '';
	}

	if ( isset( $params['custom_font_heading'] ) ) {
		$css .= ( $params['custom_font_heading']['custom_font_weight'] <> '' ) ? 'font-weight:' . $params['custom_font_heading']['custom_font_weight'] : '';
	} else {
		$css .= ( $params['custom_font_weight'] <> '' ) ? 'font-weight:' . $params['custom_font_weight'] : '';
	}
}

if ( $css ) {
	$css = ' style="' . $css . '"';
}

if ( $params['line'] ) {
	$border_color = $params['textcolor'] ? ' style="border-color: ' . $params['textcolor'] . '"' :'';
	$line_heading = '<span class="line-heading" ' . $border_color . '></span>';
	$class        = ' wrapper-line-heading';
}

$show_line = ( $params['show_line'] != false ) ? 'show_line' : '';

if ( $params['title'] ) {
	$title = '<' . $params['size'] . $css . ' class="heading__primary' . $class . '"><span></span><span>' . $params['title'] . '</span><span></span></' . $params['size'] . '>';
} else {
	$no_title = ' no-title';
}
if ( $params['sub-title'] ) {
	$subtitle = '<p class="heading__secondary"  ' . $css . ' >' . $params['sub-title'] . '</p>';
}
$heading_padding = '';
if ( $params['heading_padding'] != '' ) {
	$heading_padding = 'padding: ' . $params['heading_padding'];
}
$align = $params['align'] ? $params['align'] : 'center';
echo '<div class="thim-heading text-' . esc_attr( $align ) . ' ' . esc_attr( $show_line ) . '">';
echo '<div class="sc-heading article_heading' . esc_attr( $thim_animation ) . esc_attr( $no_title ) . ' " style="' . esc_attr( $heading_padding ) . ';">';
echo ent2ncr( $title );
echo ent2ncr( $subtitle );
echo ent2ncr( $line_heading );
echo '</div>';
echo '</div>';