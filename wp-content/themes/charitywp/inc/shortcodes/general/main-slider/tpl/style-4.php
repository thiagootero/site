<?php
$list_images = $params['list_images'];

?>

<div class="tps-list-images owl-carousel">
<?php if(!empty($list_images)){
    foreach($list_images as $image_item){
          if(!empty($image_item['bgr_image'])){
                $image_id = $image_item['bgr_image'];
          }else{
                $image_id = $image_item;
          }
?>
        <div class="image-item" style="background-image: url('<?php echo wp_get_attachment_image_url( $image_id,'full' ) ?>');">
            <div class="content">
                <?php 
                    if(!empty($image_item['number_text'])){
                ?>
                    <div class="number"><?php echo esc_html($image_item['number_text']) ?></div>
                <?php } ?>
                <?php 
                    if(!empty($image_item['title'])){
                ?>
                    <h3 class="title"><?php echo esc_html($image_item['title']) ?></h3>
                <?php } ?>
                <?php 
                    if(!empty($image_item['content'])){
                ?>
                    <div class="description"><?php echo esc_html($image_item['content']) ?></div>
                <?php } ?>
                <?php 
                    if(!empty($image_item['link_text']) && !empty($image_item['link_url'])){
                ?>
                    <a class="link" href="<?php echo esc_url($image_item['link_url']) ?>"><?php echo esc_html($image_item['link_text']) ?></a>
                <?php } ?>
            </div>
        </div>
<?php }
}
?>
</div>