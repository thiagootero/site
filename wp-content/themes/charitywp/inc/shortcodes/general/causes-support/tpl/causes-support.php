<?php
/**
 * Template for displaying default template Causes Support element.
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

$template_path        = $params['template_path'];
$causes_support_style = isset( $params['style'] ) ? $params['style'] : 'base';

if ( isset( $style_so ) ) {
	$causes_support_style = $style_so;
}
?>

<div class="widgets-cause-support <?php echo esc_attr( $causes_support_style ); ?>">
	<?php thim_builder_get_template( $causes_support_style, array(
		'params' => $params,
	), $template_path ); ?>
</div>