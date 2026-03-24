<?php

$html       = '';
$group_id   = 'causes-support_' . uniqid();
$panel_list = $params['panel'] ? $params['panel'] : '';
?>

<div class="thim-causes-support layout-2">

	<!-- List Panel -->
	<div class="contain-box clearfix">
		<?php foreach ( $panel_list as $key => $panel ) :
			$img_src = wp_get_attachment_image_url(  $panel['panel_image'], array(330, 282));
			?>

			<div class="cause-panel col-sm-6">
				<div class="cause">
					<span style="background-color: <?php echo ent2ncr( $panel["panel_color"] ); ?>"></span>
					<?php
					if ( $panel["panel_link"] != '' ) {
						echo '<a class="link" href="' . esc_url($panel["panel_link"]) . '"></a>';
					}
					?>

					<img src="<?php echo esc_url( $img_src ); ?>" alt="image">
					<div class="content">
						<div class="title"><?php echo esc_html( $panel["panel_title"] ); ?></div>
						<div class="sub-title"><?php echo esc_html( $panel["panel_sub_title"] ); ?></div>
					</div>

				</div>
			</div>

		<?php endforeach; ?>
	</div>
	<!-- End: List Panel -->

</div>