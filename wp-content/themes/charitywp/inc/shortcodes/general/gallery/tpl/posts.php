<?php

$column 	= (int) (isset($params['column']) ? $params['column'] : 3);
$per_page 	= isset($params['per_page']) ? $params['per_page'] : 9;
$class_col = 'col-xs-6 col-md-'.(12/$column);

$query_args = array(
	'post_type' => 'post',
	'posts_per_page' => $per_page,
	'tax_query' => array(
		array(
			'taxonomy' => 'post_format',
			'field'    => 'slug',
			'terms'    => array( 'post-format-gallery' ),
		)
	)
);
if ( ! empty( $params['cat'] ) ) {
	$query_args['cat'] = $params['cat'];
}

$gallery_id = 'gallery_'.uniqid();

$posts_display = new WP_Query( $query_args );

if ( $posts_display->have_posts() ) :

	$categories = array();
	$html       = '';

	while ( $posts_display->have_posts() ) : $posts_display->the_post();
	$img_src = wp_get_attachment_image_url( get_post_thumbnail_id( get_the_ID() ), array(370, 310));
		if ( $img_src ):
			$html .= '<div class="item '.$class_col.'">';
			$html .= '		<div class="inner">';
			$html .= '			<a class="media" href="'.get_post_permalink().'" data-title="'.get_the_title().'" data-caption="'.esc_attr(get_the_excerpt()).'" data-id="'.get_the_id().'">';
			$html .= '				<img src="'.esc_url($img_src).'" alt="'.get_the_title().'"/>';
			$html .= '			</a>';
			$html .= '			<div class="infos">';
			$html .= '				<div class="title"><a href="'.get_post_permalink().'">'.get_the_title().'</a></div>';
			$html .= '				<div class="caption">'.esc_attr(strip_tags(get_the_excerpt())).'</div>';
			$html .= '			</div>';
			$html .= '		</div>';
			$html .= '</div>';

		endif;

	endwhile;

	?>

	<div class="thim-gallery source-posts" id="<?php echo esc_attr($gallery_id); ?>" data-per_page="<?php echo esc_attr($per_page);?>">
		<div class="gallery-wrapper">
			<div class="items row" id="<?php echo esc_attr($gallery_id); ?>_items">
			<?php
				echo ent2ncr( $html );
			?>
			</div>
			<div class="gallery-pagination">
				<div class="inner-nav"></div>
			</div>
		</div>
		<div class="thim-gallery-show"></div>
	</div>

	<?php
endif;
wp_reset_postdata();
