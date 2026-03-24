<?php

$html       = '';
$group_id   = 'causes-support_' . uniqid();
$title      = $params['title'] ? $params['title'] : '';
$sub_title  = $params['sub-title'] ? $params['sub-title'] : '';
$panel_list = $params['panel'] ? $params['panel'] : '';
?>

<div class="thim-causes-support layout-1">
	<?php if ( is_page_template( 'page-templates/homepage2.php' ) ) { ?>
	<div class="container">
		<?php } ?>
		<?php
		if ( $title != '' ) {
			echo '<h3 class="widget-title">' . esc_html($title) . '</h3>';
		}

		if ( $sub_title != '' ) {
			echo '<p class="sub-title">' . esc_html($sub_title) . '</p>';
		}
		?>
		<!-- List Panel -->
		<div class="contain-box clearfix">
			<?php foreach ( $panel_list as $key => $panel ) :

				$img_src = wp_get_attachment_image_url( $panel["panel_image"], array(333, 308));
				?>

				<div class="cause-panel col-sm-3">
					<div class="cause">
						<span style="background-color: <?php echo ent2ncr( $panel["panel_color"] ); ?>"></span>
						<?php
						if ( $panel["panel_link"] != '' ) {
							echo '<a class="link" href="' . esc_url($panel["panel_link"]) . '"></a>';
						}
						?>

						<img src="<?php echo esc_url( $img_src ); ?>" alt="image">
						<div class="info">
							<div class="sub-title"><?php echo esc_html( $panel["panel_sub_title"] ); ?></div>
							<div class="title"><?php echo esc_html( $panel["panel_title"] ); ?></div>
						</div>	
					</div>
				</div>

			<?php endforeach; ?>
		</div>
		<!-- End: List Panel -->
		<?php if ( is_page_template( 'page-templates/homepage2.php' ) ) { ?>
	</div>
<?php } ?>
</div>