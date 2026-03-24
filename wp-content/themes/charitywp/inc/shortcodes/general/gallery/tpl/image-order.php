<?php
if ( ! is_array( $params['image'] ) ) {
	$img_id = explode( ",", $params['image'] );
	
} else {
	$img_id = $params['image'];
}

$gallery_id = 'gallery_' . uniqid();

$crop_sizes   = array();
$crop_sizes[] = '331x221';
$crop_sizes[] = '491x350';
$crop_sizes[] = '238x158';
$crop_sizes[] = '280x157';
$crop_sizes[] = '338x204';
$crop_sizes[] = '243x162';

if ( $img_id ):
	?>
    <div class="thim-gallery-box" id="<?php echo esc_attr( $gallery_id ); ?>">
		<?php if ( is_page_template( 'page-templates/homepage2.php' ) ) { ?>
        <div class="container">
			<?php } ?>
            <h2 class="widget-title">
				<?php
				if ( $params['title'] ) {
					echo ent2ncr( $params['title'] );
				}
				?>
            </h2>
            <div class="gallery-wrapper">
                <ul class="grid clearfix" id="<?php echo esc_attr( $gallery_id ); ?>_items">
					<?php

					for ( $i = 0 ; $i < 6 ; $i++ ) {
						if(isset($img_id[$i])){
							$image = $img_id[$i];
							if(is_array($image)){
								$image = $image['id'];
							}
							$thumbnail_size = 'full';
							if ( isset( $crop_sizes[$i] ) ) {
								$thumbnail_size = $crop_sizes[$i];
							}
							$src           = wp_get_attachment_image_src( $image, 'full' );
							?>
							<li class="grid-item">
								<a class="grid-image" href="<?php echo esc_url( $src[0] ); ?>">
									<?php
									thim_thumbnail( $image, $thumbnail_size, 'attachment', false, 'no-lazy' );
									?>
								</a>
							</li>
					<?php } }
					?>
                </ul>
            </div>
            <div class="info-list clearfix">
				<?php
				$panel_list = $params['info_group'] ? $params['info_group'] : '';
				if ( ! empty( $panel_list ) ) {
					$columns = 12 / count( $params['info_group'] );
					foreach ( $panel_list as $key => $panel ) :
						echo '<div class="info col-sm-' . esc_attr( $columns ) . '">';
						if ( isset( $panel["title"] ) ) {
							echo ' <h3 class="title">' . $panel["title"] . '</h3>';
						} else {
							echo ' <h3 class="title">' . $panel["panel_title"] . '</h3>';
						}
						if ( isset( $panel["content"] ) ) {
							echo ' <div class="sub-title">' . $panel["content"] . '</div>';
						} else {
							echo ' <div class="sub-title">' . $panel["panel_content"] . '</div>';
						}
						echo '</div>';
					endforeach;
				} ?>
            </div>
			<?php
			$readmore_link         = $params['link'];
			$readmore_text         = $params['read_text'];
			$readmore_button_style = $params['button_style'];

			?>
            <div class="read-more">
                <a class="thim-button readmore <?php echo ent2ncr( $readmore_button_style ); ?>"
                   href="<?php echo esc_url( $readmore_link ); ?>"><?php echo esc_html( $readmore_text ); ?></a>
            </div>
			<?php if ( is_page_template( 'page-templates/homepage2.php' ) ) { ?>
        </div>
	<?php } ?>
    </div>
<?php endif; ?>
