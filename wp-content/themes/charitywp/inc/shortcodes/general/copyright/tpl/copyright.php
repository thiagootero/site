<?php
/**
 * Template for displaying default template Copyright element.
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
?>

<div class="thim-widget-copyright-text text-<?php echo esc_attr( $params['text_align'] ); ?>">
	<?php
	if ( get_theme_mod( 'copyright_text' ) ) {
		echo '<p class="text-copyright">' . get_theme_mod( 'copyright_text' ) . '</p>';
	}
	?>
</div>