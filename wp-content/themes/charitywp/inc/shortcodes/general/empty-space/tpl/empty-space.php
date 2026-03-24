<?php
/**
 * Template for displaying default template Empty Space element.
 *
 * This template can be overridden by copying it to yourtheme/builderpress/empty-space/empty-space.php.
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
$height = '10';
if ( $params['height'] <> '' ) {
	$height = $params['height'];
}
echo '<div class="empty_space" style="height:' . esc_attr( $height ) . 'px"></div>';