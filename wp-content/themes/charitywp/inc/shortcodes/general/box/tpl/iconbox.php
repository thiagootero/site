<?php

// CSS Style
$box_css = $title_css = $description_css = $overlay_css = $before_title = $after_title = $before_box = $after_box = '';
$description = $description_color   = '';

if ( isset( $params['title_group'] ) ) {
	//fix siteorigin
	$title       = $params['title_group']['title'];
	$title_color = $params['title_group']['text_color'];
	$line        = ( isset( $params['title_group']['line'] ) && $params['title_group']['line'] === 'false' ) ? 'not-line' : '';

} else {
	$title       = $params['title'];
	$title_color = $params['text_color'];
	$line        = ( isset( $params['line'] ) && $params['line'] === 'false' ) ? 'not-line' : '';
}

if(isset($params['desc_group'])){
	if(isset($params['desc_group']['description_content'])){
		$description           = $params['desc_group']['description_content'];
	}else{
		$description           = $params['desc_group']['content'];
	}
	
	if(isset($params['desc_group']['description_text_color'])){
		$description_color     = $params['desc_group']['description_text_color'];
	}else{
		$description_color     = $params['desc_group']['text_color'];
	}
	
}else{
	$description           = $params['description_content'];
	$description_color     = $params['description_text_color'];
}

if ( isset( $params['readmore_group'] ) ) {
	$readmore_link         = $params['readmore_group']['link'];
	$readmore_style        = $params['readmore_group']['read_more'];
	$readmore_text         = $params['readmore_group']['button_readmore_group']['read_text'];
	$readmore_button_style = $params['readmore_group']['button_readmore_group']['button_style'];
} else {
	$readmore_link         = $params['link'];
	$readmore_style        = $params['read_more_apply'];
	$readmore_text         = $params['read_text'];
	$readmore_button_style = $params['button_style'];
}
if ( isset( $params['box_style_default'] ) ) {
	$background_image_id = $params['box_style_default']['background_image'];
	$overlay_style       = $params['box_style_default']['overlay_style'];
	$overlay_color       = $params['box_style_default']['overlay_color'] != '' ? $params['box_style_default']['overlay_color'] : '#000000';
	$overlay_opacity     = $params['box_style_default']['overlay_opacity'] != '' ? $params['box_style_default']['overlay_opacity'] : 1;
} else {
	$background_image_id = $params['background_image'];
	$overlay_style       = $params['overlay_style'];
	$overlay_color       = $params['overlay_color'] != '' ? $params['overlay_color'] : '#000000';
	$overlay_opacity     = $params['overlay_opacity'] != '' ? $params['overlay_opacity'] : 1;
}


if ( $title_color ) {
	$title_css .= 'color: ' . $title_color . ';';
}

if ( $description_color ) {
	$description_css .= 'color: ' . $description_color . ';';
}

if ( $overlay_style != 'none' ) {
	if ( $overlay_style === 'overlay' ) {
		// Overlay color
		$overlay_css .= 'background-color: ' . $overlay_color . ';';
		$overlay_css .= 'opacity: ' . $overlay_opacity . ';';
	}
}

// End: CSS Style


// Link
$after_box = $after_title = $before_box = $before_title = '';
if ( $readmore_link != '' ) {
	switch ( $readmore_style ) {
		case 'complete_box':
			$before_box = '<a href="' . $readmore_link . '">';
			$after_box  = '</a>';
			break;
		case 'title':
		case 'title_more':
			$before_title = '<a href="' . $readmore_link . '">';
			$after_title  = '</a>';
			break;

		default:
			# code...
			break;
	}
}
// End: Link


$boxes_content_style = $content_style = $icon_font = '';

$html_icon = $icon_style = 	$style ='';
if ( isset( $params['box_style_iconbox'] ) ) {
	//fix siteorigin
	$icon_pos   = isset( $params['box_style_iconbox']['pos'] ) ? $params['box_style_iconbox']['pos'] : 'top';
	$icon_font  = $params['box_style_iconbox']['icon'];
	$icon_style .= ( $params['box_style_iconbox']['icon_width'] != '' ) ? 'width: ' . $params['box_style_iconbox']['icon_width'] . 'px;height: ' . $params['box_style_iconbox']['icon_height'] . 'px;' : '';
	$icon_style .= 'line-height: ' . $params['box_style_iconbox']['icon_line_height'] . 'px';
	$style     .= ( $params['box_style_iconbox']['icon_color'] != '' ) ? 'color:' . $params['box_style_iconbox']['icon_color'] . ';' : '';
	$style     .= ( $params['box_style_iconbox']['icon_size'] != '' ) ? ' font-size:' . $params['box_style_iconbox']['icon_size'] . 'px; line-height:' . $params['box_style_iconbox']['icon_size'] . 'px; vertical-align: middle;' : '';
} else {
	$icon_pos   = isset( $params['pos'] ) ? $params['pos'] : 'top';
	$icon_font  = $params['icon'];
	$icon_style .= ( $params['icon_width'] != '' ) ? 'width: ' . $params['icon_width'] . 'px;height: ' . $params['icon_height'] . 'px;' : '';
	$icon_style .= 'line-height: ' . $params['icon_line_height'] . 'px';
	$style     .= ( $params['icon_color'] != '' ) ? 'color:' . $params['icon_color'] . ';' : '';
	$style     .= ( $params['icon_size'] != '' ) ? ' font-size:' . $params['icon_size'] . 'px; line-height:' . $params['icon_size'] . 'px; vertical-align: middle;' : '';
}

if ( $icon_pos != 'top' ) {
	if ( isset( $params['box_style_iconbox'] ) ) {
		//fix siteorigin
		$boxes_content_style .= ( $params['box_style_iconbox']['icon_width'] != '' && $params['box_style_iconbox']['icon'] != 'none' ) ? 'width: calc( 100% - ' . $params['box_style_iconbox']['icon_width'] . 'px);' : '';
	} else {
		$boxes_content_style .= ( $params['icon_width'] != '' && $params['icon'] != 'none' ) ? 'width: calc( 100% - ' . $params['icon_width'] . 'px);' : '';
	}
}
if ( $boxes_content_style ) {
	$content_style = ' style="' . $boxes_content_style . '"';
}

$icon_at = 'icon-at-' . $icon_pos;
if ( $icon_font == '' ) {
	$icon_font = 'none';
}


if ( $icon_font != 'none' ) {
	$html_icon .= '<div class="boxes-icon" style="' . $icon_style . '"><span class="inner-icon"><span class="icon">';

	if ( strpos( $icon_font, 'fa' ) !== false ) {
		$class = $icon_font;
	} else {
		if(isset($params['box_style_iconbox'])){
			$class = 'fa fa-' . $params['box_style_iconbox']['icon'];
		}else{
			$class = 'fa fa-' . $params['icon'];
		}
	}

	$html_icon .= '<i class="' . $class . '" style="' . $style . '"></i>';
	$html_icon .= '</span></span></div>';
}
/* end show icon or custom icon */


if ( isset( $params['title_group'] ) ) {
	// Font Family
	$title_tag = ( isset( $params['title_group']['font_family'] ) && $params['title_group']['font_family'] === 'default' ) ? 'div' : 'h3';
 	$title_css .= isset( $params['title_group']['font_size'] ) ? 'font-size: ' . $params['title_group']['font_size'] . 'px;' : 'font-size: 24px;';
	$title_css .= isset( $params['title_group']['font_weight'] ) ? 'font-weight: ' . $params['title_group']['font_weight'] . ';' : 'font-weight: 700;';
} else {
	$title_tag = ( isset( $params['font_family'] ) && $params['font_family'] === 'default' ) ? 'div' : 'h3';
 	$title_css .= isset( $params['font_size'] ) ? 'font-size: ' . $params['font_size'] . 'px;' : 'font-size: 24px;';
	$title_css .= isset( $params['font_weight'] ) ? 'font-weight: ' . $params['font_weight'] . ';' : 'font-weight: 700;';
}

$html = '';
$html .= '<div class="thim-box ' . $params['box_style'] . ' ' . $line . '" style="' . $box_css . '">';
$html .= '	<div class="inner ' . $icon_at . '">';

$html .= $html_icon;

$html .= '<div class="box-content" ' . $content_style . '>';
if ( $title != '' ) :
	$html .= $before_title . $before_box;
	$html .= '<' . $title_tag . ' class="title" style="' . $title_css . '">' . $title . '</' . $title_tag . '>';
	$html .= $after_title . $after_box;
endif;

if ( $description != '' ) :
	$html .= '<div class="description" style="' . $description_css . '">' . $before_box . $description . $after_box . '</div>';
endif;

if ( $readmore_link != '' && $readmore_style != 'title' && $readmore_text != 'title' ) :
	$html .= '<a class="thim-button readmore ' . $readmore_button_style . '" href="' . $readmore_link . '">' . esc_html( $readmore_text ) . '</a>';
endif;

$html .= '</div>';

$html .= '	</div>';

$html .= '</div>';

echo ent2ncr( $html );

