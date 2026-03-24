<?php
/**
 * Template for displaying default template Social element.
 *
 *
 * @author      ThimPress
 * @package     Thim_Builder/Templates
 * @version     1.0.0
 * @author      Thimpress, leehld
 */

/**
 * Prevent loading this file directly
 */
defined( 'ABSPATH' ) || exit;


$title          = $link_face = $link_twitter = $link_google = $link_dribble = $link_pinterest = $link_youtube = $link_digg = $link_linkedin = $link_instagram = '';
$title          = isset( $params['title'] ) ? $params['title'] : '';
$link_face      = isset( $params['link_face'] ) ? $params['link_face'] : '';
$link_twitter   = isset( $params['link_twitter'] ) ? $params['link_twitter'] : '';
$link_google    = isset( $params['link_google'] ) ? $params['link_google'] : '';
$link_dribble   = isset( $params['link_dribble'] ) ? $params['link_dribble'] : '';
$link_linkedin  = isset( $params['link_linkedin'] ) ? $params['link_linkedin'] : '';
$link_pinterest = isset( $params['link_pinterest'] ) ? $params['link_pinterest'] : '';
$link_digg      = isset( $params['link_digg'] ) ? $params['link_digg'] : '';
$link_youtube   = isset( $params['link_youtube'] ) ? $params['link_youtube'] : '';
$link_flickr    = isset( $params['link_flickr'] ) ? $params['link_flickr'] : '';
$link_instagram = isset( $params['link_instagram'] ) ? $params['link_instagram'] : '';

if ( isset( $style_so ) ) {
	$style = $style_so;
} else {
	$style = isset( $params['style'] ) ? $params['style'] : 'default';
}
?>
<div class="thim-social text-<?php echo esc_attr( $params['align'] ); ?> style-<?php echo esc_attr( $style ); ?>">
	<?php
	if ( $title ) {
		echo '<h3 class="widget-title">' . $params['title'] . '</h3>';
	}
	?>
    <ul class="social_link">
		<?php
		if ( $link_face != '' ) {
			echo '<li><a class="facebook" href="' . esc_url( $link_face ) . '" target="' . esc_attr( $params['link_target'] ) . '"><i class="fa fa-facebook"></i></a></li>';
		}
		if ( $link_twitter != '' ) {
			echo '<li><a class="twitter" href="' . esc_url( $link_twitter ) . '" target="' . esc_attr( $params['link_target'] ) . '" ><i class="fa fa-twitter"></i></a></li>';
		}
		if ( $link_google != '' ) {
			echo '<li><a class="google-plus" href="' . esc_url( $link_google ) . '" target="' . esc_attr( $params['link_target'] ) . '" ><i class="fa fa-google-plus"></i></a></li>';
		}
		if ( $link_dribble != '' ) {
			echo '<li><a class="dribbble" href="' . esc_url( $link_dribble ) . '" target="' . esc_attr( $params['link_target'] ) . '" ><i class="fa fa-dribbble"></i></a></li>';
		}
		if ( $link_linkedin != '' ) {
			echo '<li><a class="linkedin" href="' . esc_url( $link_linkedin ) . '" target="' . esc_attr( $params['link_target'] ) . '" ><i class="fa fa-linkedin"></i></a></li>';
		}
		if ( $link_pinterest != '' ) {
			echo '<li><a class="pinterest" href="' . esc_url( $link_pinterest ) . '" target="' . esc_attr( $params['link_target'] ) . '" ><i class="fa fa-pinterest"></i></a></li>';
		}
		if ( $link_digg != '' ) {
			echo '<li><a class="digg" href="' . esc_url( $link_digg ) . '" target="' . esc_attr( $params['link_target'] ) . '" ><i class="fa fa-digg"></i></a></li>';
		}
		if ( $link_youtube != '' ) {
			echo '<li><a class="youtube" href="' . esc_url( $link_youtube ) . '" target="' . esc_attr( $params['link_target'] ) . '" ><i class="fa fa-youtube"></i></a></li>';
		}
		if ( $link_instagram != '' ) {
			echo '<li><a class="instagram" href="' . esc_url( $link_instagram ) . '" target="' . esc_attr( $params['link_target'] ) . '" ><i class="fa fa-instagram"></i></a></li>';
		}
		if ( $link_flickr != '' ) {
			echo '<li><a class="flickr" href="' . esc_url( $link_flickr ) . '" target="' . esc_attr( $params['link_target'] ) . '" ><i class="fa fa-flickr"></i></a></li>';
		}
		?>
    </ul>
</div>