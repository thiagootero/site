<?php
$post_id = $params['post_id'];
$position_content = $params['position_content'];
$image_width = $params['image_width'] ? $params['image_width'] : '780';
$image_height = $params['image_height'] ? $params['image_height'] : '400';
$query_args = array(
	'post_type'      => 'post',
	'post_status' => 'publish',
);

$query_args['post__in'] = explode(',', $post_id);

$posts_display = new WP_Query( $query_args );
echo '<div class="single-post-swapper base">';
	if ( $posts_display->have_posts() ) {
		echo '<div class="thim-single-post '. esc_attr($position_content) .'">';
		while ( $posts_display->have_posts() ) {
			$posts_display->the_post();
			global $post;
			echo '<div class="post-item">';
				
				if ( has_post_thumbnail() ) {
					echo '<div class="article-image">';
					echo '<a href="'.get_the_permalink().'">';
					the_post_thumbnail( array($image_width,$image_height) );
					echo '<i class="las la-camera"></i>';
					echo '</a>';
					echo '</div>';
				}
				
				echo '<div class="post-info">';
				echo '<h3 class="title"><a href="'. get_the_permalink().'">' . get_the_title() . '</a></h3>';
				echo '<div class="post-extra">';
				echo ' <span class="author"><i class="las la-user"></i>'. esc_html__('By ','sailing') . esc_html(get_the_author()) .'</span>';
				echo ' <span class="comment-total"><i class="las la-comments"></i>' ;
				comments_popup_link( esc_html__( '0 Comment', 'charitywp' ), esc_html__( '1 Comment', 'charitywp' ), esc_html__( '% Comments', 'charitywp' ) );
				echo '</span>';
				echo '</div>';
				echo '<div class="des">' . get_the_content() . '</div>';
				if(!empty($params['text_link'])){
					echo '<a class="link" href="'.esc_url(get_the_permalink()).'">' . esc_html($params['text_link']) . '<i class="las la-angle-right"></i></a>';
				}
				echo '</div>';
			echo '</div>';	
		}
		echo '</div>';
		wp_reset_postdata();
	}
echo '</div>'	
?>