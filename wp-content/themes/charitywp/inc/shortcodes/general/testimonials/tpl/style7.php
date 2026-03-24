<?php

$link         = $regency = '';
$limit        = $params['number'] ? $params['number'] : 10;
$item_visible = $params['item_visible']  ? $params['item_visible'] : 5;
$mousewheel   = $params['mousewheel'] ? 1 : 0;

$s7_args = array(
	'post_type'      => 'testimonials',
	'posts_per_page' => $limit,
	'ignore_sticky_posts' => true
);

$style7_testimonial = new WP_Query( $s7_args );

$module_id = uniqid();
$avatar_color = isset($params['border_avatar_color']) ? $params['border_avatar_color'] : '#FFF';
$custom_css = '';
$custom_css .= '.thim-testimonial-slider.style-7 .thim-content-slider .slides-wrapper .scrollable>li .slide-content{ border-color: transparent }';
$custom_css .= '.thim-testimonial-slider.style-7 .thim-content-slider .slides-wrapper .scrollable>li.mid-item .slide-content{ border-color: '.$avatar_color .' }';




$html = '<div class="thim-testimonial-slider style-7">';
if ( $style7_testimonial->have_posts() ) {
	$html .= '<div id="'.$module_id.'" class="testimonial-slider" data-visible="' . $item_visible . '" data-mousewheel="' . $mousewheel . '">';
	while ( $style7_testimonial->have_posts() ) : $style7_testimonial->the_post();
		$link    = get_post_meta( get_the_ID(), 'website_url', true );
		$regency = get_post_meta( get_the_ID(), 'regency', true );
		$html .= '<div class="item">';
		if ( has_post_thumbnail() ) {
			
			$img_src = wp_get_attachment_image_url( get_post_thumbnail_id( get_the_ID() ), array(100, 100));
			$html .= '<img src="'.esc_attr($img_src).'" alt="'.get_the_title().'" title="'.get_the_title().'"  data-heading="'.get_the_title().'" data-content="'.esc_attr( $regency ) .'" />';
		}
		
		$html .= '<div class="content">';
		$html .= '<div class="tes-content">';
        $html .= get_the_content();
		$html .= '</div>';
        $html .= '<div class="author-info">';
		$html .= '<span class="author">' . get_the_title() . '</span>';
		$html .= '<span class="regency">' . $regency . '</span>';
		$html .= '</div>';
        $html .='</div>';
		$html .='</div>';
		

	endwhile;
	$html .= '</div>';
}
$html .= '</div>';
echo ent2ncr( $html );

wp_reset_postdata();
?>

<style>
	<?php
		echo ent2ncr($custom_css);
	?>
</style>


