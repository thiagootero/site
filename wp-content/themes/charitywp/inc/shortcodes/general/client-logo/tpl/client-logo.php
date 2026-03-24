<?php
/**
 * Template for displaying default template Client Logo element.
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

$template_path     = $params['template_path'];
$client_logo_style = isset( $params['template'] ) ? $params['template'] : 'base';

?>

<div class="widget-client-logo <?php echo esc_attr( $client_logo_style ); ?> ">
	<?php thim_builder_get_template( $client_logo_style, array(
		'params' => $params,
	), $template_path ); ?>
</div>