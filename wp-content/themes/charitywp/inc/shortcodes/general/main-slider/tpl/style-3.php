<?php
/**
 * Template for displaying default template Baner element style-1.
 *
 * This template can be overridden by copying it to yourtheme/builderpress/banner/style-1.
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
$bg_images = $params['background_image'];
$nav_position = $params['nav_position'] ? $params['nav_position'] : 'right';

?>

<div class="wrap-element owl-carousel" data-nav-position="<?php echo esc_attr($nav_position) ?>">
<?php if(!empty($bg_images)){
    foreach($bg_images as $bg_image){ 
          if(!empty($bg_image['id'])){
                $image_id = $bg_image['id'];
          }else{
                $image_id = $bg_image;
          }
?>
        <div class="inner-banner" style="background-image: url('<?php echo wp_get_attachment_image_url( $image_id,'full' ) ?>');">
        </div>
<?php }
}
?>
</div>
<div class="swapper-content container">
    <?php if(!empty($params['small_image'])){ ?>
        <div class="small-image">
            <img src="<?php echo esc_url(wp_get_attachment_image_url( $params['small_image'],'full')) ?>" alt="<?php echo esc_html__('IMG','charitywp') ?>">
        </div>
    <?php } ?>
    <?php if(!empty($params['sub_title']) && $params['sub_title_position'] == 'before'){ ?>
        <p class="sub-title <?php echo esc_attr($params['sub_title_position']) ?>">      
            <?php echo ent2ncr($params['sub_title']) ?>
        </p>
    <?php } ?>
    <?php if(!empty($params['title'])){ ?>
        <h3 class="heading-primary">      
            <?php echo esc_html($params['title']) ?>
        </h3>
    <?php } ?>
    <?php if(!empty($params['sub_title']) && $params['sub_title_position'] == 'after'){ ?>
        <p class="sub-title <?php echo esc_attr($params['sub_title_position']) ?>">      
            <?php echo ent2ncr($params['sub_title']) ?>
        </p>
    <?php } ?>
    <?php if(!empty($params['description'])){ ?>
        <p class="description">      
            <?php echo ent2ncr($params['description']) ?>
        </p>
    <?php } ?>
    <div class="link">
        <i class="las la-angle-right"></i>
        <?php if( !empty($params['link']) && !empty($params['text_link'])){ ?>
            <a href="<?php echo esc_url($params['link']) ?>"><?php echo esc_html($params['text_link']) ?></a>
        <?php } ?>    
    </div>
</div>