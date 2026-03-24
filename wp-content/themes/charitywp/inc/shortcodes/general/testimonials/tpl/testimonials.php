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

$template_path      = $params['template_path'];
$testimonials_style = isset( $params['template'] ) ? $params['template'] : 'base';
?>

<?php thim_builder_get_template( $testimonials_style, array(
	'params' => $params,
), $template_path ); ?>
