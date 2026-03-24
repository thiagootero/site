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
$list_post_style        = isset($params['template']) ? $params['template'] : 'base';


?>

<div class="bp-element bp-element-box js-call-box <?php echo esc_attr( $list_post_style ); ?>">
    <?php thim_builder_get_template( $list_post_style, array(
        'params'        => $params,
     ), $template_path ); ?>
</div>