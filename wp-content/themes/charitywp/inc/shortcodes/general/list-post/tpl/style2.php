<?php

$number = isset( $params['number_posts'] ) ? $params['number_posts'] : 3;

$portfolio_args = array(
	'posts_per_page' => $number,
	'order'          => $params['order']
);


if ( $params['cat_id'] != 'all' ) {
	$portfolio_args['cat'] = $params['cat_id'];
}

switch ( $params['orderby'] ) {
	case 'recent' :
		$portfolio_args['orderby'] = 'post_date';
		break;
	case 'title' :
		$portfolio_args['orderby'] = 'post_title';
		break;
	case 'popular' :
		$portfolio_args['orderby'] = 'comment_count';
		break;
	default :
		$portfolio_args['orderby'] = 'rand';
}

$portfolios = new WP_Query( $portfolio_args );
$show_date  = isset( $params['date'] ) ? $params['date'] : 'show';
$columns    = isset( $params['columns'] ) ? $params['columns'] : 3;
$col        = 12 / $columns;
?>

	<div class="thim-portfolio">
		<div class="row portfolios">
			<?php
			if ( $portfolios->have_posts() ) {
				while ( $portfolios->have_posts() ) {
					$portfolios->the_post();
					?>
					<div class="portfolio col-xs-6 col-md-<?php echo ent2ncr($col); ?>">
						<div class="inner">
							<div class="media">
								<?php thim_thumbnail( get_the_ID(), '385x480', 'post', true ); ?>
							</div>
							<div class="content">
								<div class="content-inner">
									<a href="<?php echo esc_url(get_permalink( get_the_ID() )); ?>" class="title"><?php echo get_the_title(); ?> </a>
									<?php if ( $show_date === 'show' ) { ?>
										<div class="date"><?php echo get_the_date(); ?> </div>
									<?php } ?>
									<a href="<?php echo esc_url(get_permalink( get_the_ID() )); ?>" class="readmore"><?php echo esc_html( $params['button_text'] ); ?></a>
								</div>
							</div>
						</div>
					</div>
					<?php
				}
			}
			?>
		</div>
	</div>

<?php wp_reset_postdata(); ?>