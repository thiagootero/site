<?php

$number = isset( $params['number_posts'] ) ? $params['number_posts'] : 3;

$post_args = array(
	'posts_per_page' => $number,
	'order'          => $params['order']
);

if ( $params['cat_id'] != 'all' ) {
	$post_args['cat'] = $params['cat_id'];
}

switch ( $params['orderby'] ) {
	case 'recent' :
		$post_args['orderby'] = 'post_date';
		break;
	case 'title' :
		$post_args['orderby'] = 'post_title';
		break;
	case 'popular' :
		$post_args['orderby'] = 'comment_count';
		break;
	default :
		$post_args['orderby'] = 'rand';
}

$posts_display = new WP_Query( $post_args );
$show_date     = isset( $params['date'] ) ? $params['date'] : 'show';
$columns = isset( $params['columns'] ) ? $params['columns'] : 3;

if ( $posts_display->have_posts() ) { ?>
    <div class="thim-list-post-wrapper-simple slider-post list-post-<?php echo esc_attr( $params['template'] ); ?>">
        <div class="inner-list">
			<?php
			echo '<div class="list-posts  owl-carousel" data-column="'. esc_attr($columns) .'" >';
			while ( $posts_display->have_posts() ) {
				$posts_display->the_post();
				$class = 'item-post';
				?>
                <div <?php post_class( $class ); ?>>
                    <div class="article-title-wrapper">
                        <div class="article-inner" >
                            <div class="media" style="background-image: url('<?php echo wp_get_attachment_image_url(get_post_thumbnail_id(get_the_ID()),'full') ?>');">
                            </div>

                            <div class="post-content">
                                <?php if ( $params['date'] == 'show' ) : ?>
                                    <div class="date">
                                        <span class="day"><?php echo get_the_date('j') ?></span>
                                        <span class="month"><?php echo get_the_date('M') ?></span>
                                    </div>
                                    
                                <?php endif; ?>
                                <div class="post-info">
                                    <div class="author">
                                        <i class="las la-user-alt"></i>
                                        <?php echo esc_html(get_the_author()) ?>
                                    </div>
                                    <div class="comment-total"><i class="las la-comment"></i>
                                        <?php comments_popup_link( esc_html__( '0 Comment', 'charitywp' ), esc_html__( '1 Comment', 'charitywp' ), esc_html__( '% Comments', 'charitywp' ) ); ?>
                                    </div>
                                </div>
                                <h3 class="article-title">
                                    <a href="<?php echo esc_url( get_permalink( get_the_ID() ) ) ?>" class="title"><?php echo esc_attr( get_the_title() ) ?></a>
                                </h3> 
                                <?php if(!empty($params['button_text'])){ ?>    
								    <a class="link" href="<?php echo esc_url( get_permalink( get_the_ID() ) ) ?>"><?php echo esc_html($params['button_text']) ?></a>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
				<?php
			}
			wp_reset_postdata();
			echo '</div>';
			?>
        </div>
    </div>
	<?php
}
?>
