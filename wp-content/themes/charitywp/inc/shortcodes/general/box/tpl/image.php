<?php
$box_css = $title_css = $description_css = $overlay_css = $before_title = $after_title = $before_box = $after_box = $image_id='';
$description = $description_color   = '';
if ( isset( $params['title_group'] ) ) {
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

// CSS Style

if ( isset( $params['box_style_simple'] ) ) {
	$layout   = isset( $params['box_style_simple']['layout'] ) ? $params['box_style_simple']['layout'] : 'image-at-top';
	$image_id = $params['box_style_simple']['background_image'];
} else {
	$layout   = isset( $params['simple_layout'] ) ? $params['simple_layout'] : 'image-at-top';
	$image_id = $params['simple_background_image'];

}

if ( $title_color ) {
	$title_css .= 'color: ' . $title_color . ';';
}

if ( $description_color ) {
	$description_css .= 'color: ' . $description_color . ';';
}
// End: CSS Style

// Link
$before_box = $after_box = $after_title = $before_title = '';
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
if ( isset( $params['title_group'] ) ) {
	// Font Family
	$title_tag = ( isset( $params['title_group']['font_family'] ) && $params['title_group']['font_family'] === 'default' ) ? 'div' : 'h3';
// Title Style
	$title_css .= isset( $params['title_group']['font_size'] ) ? 'font-size: ' . $params['title_group']['font_size'] . 'px;' : 'font-size: 24px;';
	$title_css .= isset( $params['title_group']['font_weight'] ) ? 'font-weight: ' . $params['title_group']['font_weight'] . ';' : 'font-weight: 700;';
} else {
	$title_tag = ( isset( $params['font_family'] ) && $params['font_family'] === 'default' ) ? 'div' : 'h3';
// Title Style
	$title_css .= isset( $params['font_size'] ) ? 'font-size: ' . $params['font_size'] . 'px;' : 'font-size: 24px;';
	$title_css .= isset( $params['font_weight'] ) ? 'font-weight: ' . $params['font_weight'] . ';' : 'font-weight: 700;';
}
?>

<div class="thim-box-<?php echo esc_attr( $params['box_style'] . ' ' . $line . ' ' . $layout ); ?>"
     style="<?php echo esc_attr( $box_css ); ?>">
    <div class="inner">

		<?php if ( $image_id ) :
			$src = wp_get_attachment_image_src( $image_id, 'full' );
			$images_size = @getimagesize( $src['0'] );
			$img_src = $src['0'];

			?>

            <div class="media">
				<?php
				echo ent2ncr( $before_box . '<img src="' . $img_src . '" alt="' . get_the_title( $image_id ) . '">' . $after_box );
				?>
            </div>
		<?php endif; ?>

        <div class="box-content">
			<?php
			if ( $title != '' ) :
				echo ent2ncr( $before_box . $before_title . '<' . $title_tag . ' class="title" style="' . $title_css . '">' . $title . '</' . $title_tag . '>' . $after_box . $after_title );
			endif;

			if ( $description != '' ) :
				echo ent2ncr( '<div class="description" style="' . $description_css . '">' . $before_box . $description . $after_box . '</div>' );
			endif;

			if ( $readmore_link != '' && $readmore_style != 'title' && $readmore_text != 'title' ) :
				echo ent2ncr( '<a class="thim-button readmore ' . $readmore_button_style . '" href="' . $readmore_link . '">' . esc_html( $readmore_text ) . '</a>' );
			endif;
			if ( $params['box_style'] === 'video' ):
				if ( isset( $params['box_style_video'] ) ) {
					$video_url = $params['box_style_video']['url'];
				} else {
					$video_url = $params['url'];
				}
				echo '<a href="' . esc_url( $video_url ) . '" class="toggle-video"></a>';
			endif;

			if ( $params['box_char_background'] ) {
				echo '<div class="char_background">' . esc_html( $params['box_char_background'] ) . '</div>';
			}
			?>
        </div>

    </div>

</div>

