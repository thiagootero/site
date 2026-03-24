<?php
/**
 * The Template for displaying all single posts.
 *
 * @package    thimpress
 */

/**
 * This script to get portfolio data.
 *
 * @author kien16
 */


/* end get portfolio data */
?>
<session class="portfolio-content">
    <div class="portfolio-content single-content">
		<?php
		while ( have_posts() ) :
			the_post();
  				tp_portfolio_get_template_type( 'content-portfolio' );
 			?>

			<?php
			// If comments are open or we have at least one comment, load up the comment template
			if ( comments_open() || '0' != get_comments_number() ) :
				comments_template();
			endif;
			?>
		<?php
		endwhile; // end of the loop.
		?>
    </div>
</session>
