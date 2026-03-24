<?php
$link_before       = $after_link = $image = $images_size = '';
$params_image_size = $params['image_size'] != '' ? $params['image_size'] : 'full';
$src               = wp_get_attachment_image_src( $params['image'], $params_image_size );

if ( $src ) {
	$images_size = @getimagesize( $src['0'] );
	$image       = '<img src ="' . $src['0'] . '" ' . $images_size['3'] . ' alt="image"/>';
}
if ( $params['image_link'] ) {
	$link_before = '<a target="' . ( $params['link_target'] ) . '" href="' . ( $params['image_link'] ) . '">';
	$after_link  = "</a>";
}
?>

<div class="thim-single-image <?php echo esc_attr( $params['effect_hover'] ); ?>">
	<?php
	if ( $params['title'] ) {
		echo ent2ncr( '<h3 class="widget-title">' . $params['title'] . '</h3>' );
	}
	echo '<div class="wrapper-image">';
	if ( $image ) {
		echo ent2ncr( '<div class="single-image">' . $link_before . $image . $after_link . '</div>' );
	}
	if ( $params['subtitle'] ) {
		echo '<div class="subtitle">' . esc_html( $params['subtitle'] ) . '</div>';
	}
	if ( $params['description'] ) {
		echo '<div class="description">' . esc_html( $params['description'] ) . '</div>';
	}
	echo '</div>';
	?>
</div>
