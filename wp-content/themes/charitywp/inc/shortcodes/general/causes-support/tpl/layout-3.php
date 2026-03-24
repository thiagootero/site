<?php

$html       = '';
$group_id   = 'causes-support_' . uniqid();
$panel_list = $params['panel'] ? $params['panel'] : '';
$title      = $params['title'] ? $params['title'] : '';
$sub_title  = $params['sub-title'] ? $params['sub-title'] : '';
$w = $params['img-w'] ? $params['img-w'] : 380;
$h = $params['img-h'] ? $params['img-h'] : 270;
$des_column = $params['des_column'] ? $params['des_column'] : 3;
$tab_column = $params['tab_column'] ? $params['tab_column'] : 2;
$mobi_column = $params['mobi_column'] ? $params['mobi_column'] : 1;
?>

<div class="thim-causes-support layout-3">
    <?php
		if ( $title != '' ) {
			echo '<h3 class="widget-title">' . esc_html($title) . '</h3>';
		}

		if ( $sub_title != '' ) {
			echo '<p class="sub-title">' . esc_html($sub_title) . '</p>';
		}
	?>
	<!-- List Panel -->
	<div class="contain-box owl-carousel" data-des-column="<?php echo esc_attr($des_column) ?>" data-tab-column="<?php echo esc_attr($tab_column) ?>" data-mobi-column="<?php echo esc_attr($mobi_column) ?>">
		<?php foreach ( $panel_list as $key => $panel ) :
			$img_src = wp_get_attachment_image_url(  $panel['panel_image'], array($w, $h));
			?>

			<div class="cause-panel">
				<div class="cause">
					<span style="background-color: <?php echo ent2ncr( $panel["panel_color"] ); ?>"></span>
					<?php
					if ( $panel["panel_link"] != '' ) {
						$link = $panel["panel_link"];
					}else{
                        $link = '#';
                    }
					?>
                    <a class="link" href=" <?php echo esc_url($link) ?> ">
					    <img src="<?php echo esc_url( $img_src ); ?>" alt="image">
                    </a>
				</div>
                <div class="content">
                    <h4 class="title"><?php echo esc_html( $panel["panel_title"] ); ?></h4>
                    <div class="sub-title"><?php echo esc_html( $panel["panel_sub_title"] ); ?></div>
                </div>
			</div>

		<?php endforeach; ?>
	</div>
	<!-- End: List Panel -->

</div>