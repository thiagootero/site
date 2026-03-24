<?php
$client_logo_id = 'thim_' . uniqid();
$link_before    = $after_link = $image = $css_animation = $style_width = '';
$has_margin = $params['has_margin'] ? $params['has_margin'] : '';
$class = '';
if($has_margin == 'yes' || $has_margin == true){
	$class .= 'margin' . ' ';
}
if($params['show_nav'] == 'true'){
	$class .= 'client-nav';
}
if ( $params['image'] ) {
 	if ( $params['link_target'] ) {
		$t = 'target="_blank"';
	} else {
		$t = '';
	}

	if ( !is_array( $params['image'] ) ) {
		$img_id = explode( ",", $params['image'] );
	} else {
		$img_id = $params['image'];
	}

	if ( $params['image_link'] ) {
		$img_url = explode( ",", $params['image_link'] );
	}

	if ( $params['logo_title'] ) {
		$logo_title = explode( ",", $params['logo_title'] );
	}

	if ( $params['logo_sub_title'] ) {
		$logo_sub_title = explode( ",", $params['logo_sub_title'] );
	}
	?>

	<div id="<?php echo esc_attr( $client_logo_id ) ?>" class="thim-client-logo owl-carousel slider <?php echo esc_attr($class) ?>" data-nav="<?php echo esc_attr( $params['show_nav'] ); ?>" data-autoplay="<?php echo esc_attr( $params['autoPlay'] ); ?>" data-items="<?php echo esc_attr( $params['items'] ); ?>">
		<?php
		$i = 0;
		foreach ( $img_id as $id ) {
		    if(isset($id['id'])){
			    $id = $id['id'];
            }
			$src = wp_get_attachment_image_src( $id, $params['image_size'] );
			if ( $src ) {
				$img_size = '';
				$src_size = @getimagesize( $src['0'] );
				$image    = '<img src ="' . $src['0'] . '" ' . $src_size[3] . ' alt="image"/>';
			}
			if ( $params['image_link'] && isset( $img_url[$i] ) ) {
				$link_before = '<a ' . $t . ' href="' . ( $img_url[$i] ) . '">';
				$after_link  = "</a>";
			}
			$html = '';
			if($params['logo_title'] || $params['logo_sub_title']){
				$html .= '<div class="logo-info">';
				if ( $params['logo_title'] && isset( $logo_title[$i] ) ) {
					$html .= '<div class="logo-title">'. $logo_title[$i] .'</div>' ;
				}
				if ( $params['logo_sub_title'] && isset( $logo_sub_title[$i] ) ) {
					$html .= '<div class="logo-sub-title">'. $logo_sub_title[$i] .'</div>' ;
				}
				$html .= '</div>';
			}
			echo ent2ncr('<div class="item"' . $style_width . '>' . $link_before . $image . $after_link . $html ."</div>");
			$i ++;
		}
 		?>
	</div>
	<?php
}