<?php
/**
 * Template for displaying default template Slider element.
 *
 * This template can be overridden by copying it to yourtheme/builderpress/slide/slide.php.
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
// global params
$template_path   = $params['template_path'];
$slider_style          = isset( $params['slider_style'] ) ? $params['slider_style'] : 'style-1';
if($params['enable_autoplay'] =='yes' || $params['enable_autoplay'] == true){
    $enable_autoplay = 1;
    
}else{
    $enable_autoplay = 0;
}
if($params['navigation'] =='yes' || $params['navigation'] == true){
    $navigation = 1;
}else{
    $navigation = 0;
}
if($params['pagination'] =='yes' || $params['pagination'] == true){
    $pagination = 1;
}else{
    $pagination = 0;
}
$autoplay_speed = isset($params['autoplay_speed']) ? $params['autoplay_speed'] : 3000;
?>
<?php if($slider_style  == 'style-4'){ ?>
    <div class="image-slider <?php echo esc_attr( $slider_style ); ?>"  data-number="<?php echo esc_attr($navigation) ?>" data-autoplay="<?php echo esc_attr($enable_autoplay) ?>" data-speed="<?php echo esc_attr($autoplay_speed) ?>">
        <?php thim_builder_get_template( $slider_style, array(
            'params'          => $params
        ), $template_path ); ?>
    </div>
<?php }else{ ?>
    <div class="element-main-slider <?php echo esc_attr( $slider_style ); ?>" data-pag="<?php echo esc_attr($pagination) ?>" data-nav="<?php echo esc_attr($navigation) ?>" data-autoplay="<?php echo esc_attr($enable_autoplay) ?>" data-speed="<?php echo esc_attr($autoplay_speed) ?>">
        <?php thim_builder_get_template( $slider_style, array(
            'params'          => $params
        ), $template_path ); ?>
    </div>
<?php } ?>    
