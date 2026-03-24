<?php
/**
 * Template for displaying default template Accordion element.
 *
 * This template can be overridden by copying it to yourtheme/builderpress/accordion/accordion.php.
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

$template_path = $params['template_path'];
$box_style     = isset( $params['box_style'] ) ? $params['box_style'] : 'base';
if ( $box_style == 'video' ) {
	$box_style = 'base';
}
?>

<?php thim_builder_get_template( $box_style, array(
	'params' => $params,
), $template_path ); ?>
