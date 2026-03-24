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

?>
<div class="wrap-element owl-carousel">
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
<?php if(!empty($params['small_image'])){ ?>
    <div class="small-image">
        <img src="<?php echo esc_url(wp_get_attachment_image_url( $params['small_image'],'full')) ?>" alt="<?php echo esc_html__('IMG','charitywp') ?>">
    </div>
<?php } ?>
<div class="swapper-content container">
    <div class="slider-content">
        <div class="img">
            <?php
                if(($params['enable_icon_img'] == 'true' || $params['enable_icon_img'] =='yes') && !empty($params['icon_image']) ){
            ?>
                <img src="<?php echo esc_url(wp_get_attachment_image_url( $params['icon_image'],array(100,100))) ?>" alt="<?php echo esc_html__('IMG','charitywp') ?>">
            <?php } ?>
        </div>
        <div class="content-heading">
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
        </div>
        <div class="link">
            <?php if(!empty($params['link'])){ ?>
                <a href="<?php echo esc_url($params['link']) ?>"><i class="las la-arrow-right"></i></a>
            <?php } ?>    
        </div>
    </div>
</div>
