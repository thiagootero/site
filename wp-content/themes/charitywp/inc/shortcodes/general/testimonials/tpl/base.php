<?php
$html   = '';
$number = 4;
if ( $params['number'] <> '' ) {
	$number = $params['number'];
}

$col = 12 / $number;

$testomonial_args = array(
	'post_type'      => 'testimonials',
	'posts_per_page' => $number
);

$lop_testimonial = new WP_Query( $testomonial_args );

if ( $lop_testimonial->have_posts() ) { ?>
	<div class="sc-testimonials row">
		<?php while ( $lop_testimonial->have_posts() ): $lop_testimonial->the_post(); ?>
			<div class="testimonial-item col-sm-<?php echo esc_attr($col); ?>">
				<?php $web_link  = get_post_meta( get_the_ID(), 'website_url', true );
				$before_web_link = $after_web_link = '';
				if ( $web_link <> '' ) {
					$before_web_link = '<a href="' . $web_link . '">';
					$after_web_link  = "</a>";
				}
				$regency = get_post_meta( get_the_ID(), 'regency', true ); ?>

				<div class="testimonial-inner">
					<?php if ( has_post_thumbnail() ) { ?>
						<div class="avatar">
							<?php thim_thumbnail( get_the_ID(), '570x570', 'post', true ); ?>
						</div>
					<?php } ?>
					<div class="content">
						<?php the_content(); ?>
					</div>
					<div class="info">
						<div class="name">
							<?php echo ent2ncr($before_web_link . the_title( ' ', ' ', false ) . $after_web_link); ?>
						</div>
						<?php
						if ( $regency <> '' ) { ?>
							<div class="regency">
								<?php echo esc_html($regency); ?>
							</div>
						<?php } ?>
					</div>
				</div>
			</div>
		<?php endwhile; ?>
	</div>
<?php }
wp_reset_postdata(); ?>

