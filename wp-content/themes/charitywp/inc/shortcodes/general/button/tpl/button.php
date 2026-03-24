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

$button_css = '';

$custom = (isset($params['custom']) && $params['custom'] === 'yes') ? true : false;
$link = $params['link'] ? $params['link'] : '#';
$link_target = $params['link_target'] ? $params['link_target'] : '_blank';
$enable_donate_form = $params['enable_donate_form'];
if($enable_donate_form == 'yes'){
    $donate_class = 'donate_button_title';
}else{
    $donate_class = '';
}
$id = 'button_'.uniqid();
$button_style        = isset($params['style']) ? $params['style'] : 'base';
$class_icon = $params['class_icon'] ? $params['class_icon'] :'la-hand-holding-heart';
if(isset($style_so)){
	$button_style = $style_so;
}
?>

    <div id="<?php echo esc_attr($id) ?>" class="text-<?php echo esc_attr($params['align']); ?>">
        <a target="<?php echo esc_attr($link_target); ?>" href="<?php echo esc_url($link); ?>" class="<?php echo esc_attr($donate_class) ?> thim-button <?php echo esc_attr($button_style); ?> inner size-<?php echo esc_attr($params['size']); ?>"><?php if($params['show_icon'] == 'yes' && $params['icon_position'] == 'before' ){ ?> <i class="las before <?php echo esc_attr($class_icon) ?>"></i> <?php } ?><?php echo esc_attr($params['text']); ?><?php if($params['show_icon'] == 'yes' && $params['icon_position'] == 'after' ){ ?> <i class="las after <?php echo esc_attr($class_icon) ?>"></i> <?php } ?></a>
    </div>

<?php if ($custom) : ?>
    <style>
        #<?php echo esc_html($id) ?> .thim-button{
            background: <?php echo esc_html($params['button_color']) ?>;
            color: <?php echo esc_html($params['text_color']) ?>;
            text-transform:<?php echo esc_html($params['text_transform']) ?>;
            border-radius:<?php echo esc_html($params['border_radius']) . 'px'?>;
            font-size:<?php echo esc_html($params['font_size']) . 'px' ?>;
            border-color:<?php echo esc_html($params['border_color']) ?>;
        }
        #<?php echo esc_html($id) ?> .thim-button:hover{
                                         background: <?php echo esc_html($params['button_hover_color']) ?>;
                                         color: <?php echo esc_html($params['text_hover_color']) ?>;
                                         border-color:<?php echo esc_html($params['border_color_hover']) ?>;
                                     }
    </style>
<?php endif; ?>

<?php if($params['show_icon'] == 'yes'){ ?>
    <style>
         #<?php echo esc_html($id) ?>
         .thim-button i{
            font-size:<?php echo esc_html( $params['icon_size'] . 'px'  )?>;
        }
    </style>
<?php } ?>    