<?php
/**
 * Template for displaying default template Accordion element.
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

$template_path   = $params['template_path'];
$list_post_style = isset( $params['template'] ) ? $params['template'] : 'base';

?>

<?php thim_builder_get_template( $list_post_style, array(
	'params' => $params,
), $template_path ); ?>
