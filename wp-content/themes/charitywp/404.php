<?php
/**
 * The template for displaying 404 pages (not found).
 *
 * @package thim
 */

$image_404 = get_theme_mod( '404_image');
$image = '';
$class_404 = '';
if ( $image_404 ) {
	$class_404 = 'col-xs-7';
	if ( is_numeric( $image_404 ) ) {
		$cate_top_attachment = wp_get_attachment_image_src( $image_404, 'full' );
		$image               .= '<img src="' . $cate_top_attachment[0] . '">';
	} else {
		$image .= '<img src="' . $image_404 . '">';
	}
}else{
	$class_404 = 'col-xs-12 align-center';
}
?>


<div class="row error-swapper">
	<?php if($image_404){ ?>
	    <div class="col-xs-5 media">
			<?php echo ent2ncr( $image ); ?>
	    </div>
	<?php } ?>
    <div class="<?php echo esc_attr($class_404) ?> content">
		<?php
		if(get_theme_mod( '404_content' )){
			echo ent2ncr( get_theme_mod( '404_content' ) );
		}else{
		?>
			<h2 class="title"><?php echo esc_html__('404 ','charitywp') ?><span><?php echo esc_html__('Error!','charitywp') ?></span></h2>
			<p><?php echo esc_html__('Dude, that page can\'t be found. You better go ','charitywp') ?><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html__('Home','charitywp') ?></a></p>
		<?php } ?>
    </div>
</div>