<?php
/**
 * Template for displaying default template Gallery element.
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

$template_path = $params['template_path'];
$source        = isset( $params['source'] ) ? $params['source'] : 'images';
?>

<?php thim_builder_get_template( $source, array(
	'params' => $params,
), $template_path ); ?>
