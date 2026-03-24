<?php
$number_product = $params['number_product'] ? $params['number_product'] : 6;
$columns = $params['columns'] ? $params['columns'] :3;
$category = $params['category'] ? $params['category'] : 0;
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
if ( $category == '0' ) {
    $args = array(
        'posts_per_page' => $number_product,
        'order'          => $params['order'] == 'asc' ? 'asc' : 'desc',
        'post_type'      => 'product',
    );
} else {
    $args = array(
        'posts_per_page' => $number_product,
        'product_cat'    => $category,
        'order'          => $params['order'] == 'asc' ? 'asc' : 'desc',
        'post_type'      => 'product',
    );
}
switch ( $params['orderby'] ) {
	case 'recent' :
		$args['orderby'] = 'post_date';
		break;
	case 'title' :
		$args['orderby'] = 'post_title';
		break;
	case 'popular' :
		$args['orderby'] = 'comment_count';
		break;
	default : //random
		$args['orderby'] = 'rand';
}
$products = new WP_Query( $args );

?>
 <div class="list-products style-2 owl-carousel" data-column="<?php echo esc_attr($columns) ?>" data-pag="<?php echo esc_attr($pagination) ?>" data-nav="<?php echo esc_attr($navigation) ?>">
    <?php
        if ( $products->have_posts() ) {
            $k = 0;
            while ( $products->have_posts() ){ 
                $products->the_post(); 
                global $product;
                $k = $k + 1;
            ?>
            <div class="product-woo"  data-dot="<button><?php echo esc_html($k) ?></button>">
                <div class="product-thumb">
                    <a class="feature-img" href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>" title="<?php echo esc_attr( $product->get_title() ); ?>">
                        <?php
                        $image_url      = wp_get_attachment_image_url( get_post_thumbnail_id( $product->get_id() ), array(440,600) );

                        if ( $image_url ) {
                            echo '<img src="' . esc_url($image_url) . '" alt="' . get_the_title() . '" />';
                        } 
                    
                        ?>
                    </a>
                    
                    <?php if ( $product->is_featured() ) { ?>
                        <?php echo apply_filters( 'woocommerce_featured_flash', '<div class="thim-label thim-label-new">' . esc_html__( 'New', 'charitywp' ) . '</div>', $product ); ?>
                    <?php } ?>

                    <?php if ( $product->is_on_sale() ) { ?>
                        <?php echo apply_filters( 'woocommerce_sale_flash', '<div class="thim-label thim-label-sale">' . esc_html__( 'Sale', 'charitywp' ) . '</div>', $product ); ?>
                    <?php } ?>

                    <?php if ( class_exists( 'YITH_Woocompare' ) ) {
                        echo thim_compare_button( $product->get_id() );
                    } ?>

                    <?php if ( class_exists( 'YITH_WCWL' ) ) {
                        echo thim_wishlist_button( $product->get_id() );
                    } ?>
                    <div class="add-to-card">
                        <?php echo do_shortcode( '[add_to_cart id="' . $product->get_id() . '" show_price="false"]' ) ?>
                    </div>
                </div>
                <div class="product-content">
                    <h3 class="product-name">
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h3>  
                    <div class="price-box"><?php echo( $product->get_price_html() ); ?></div>
                </div>
            </div>
            <?php    
                
            } // end of the loop.
            wp_reset_postdata();
        }
    ?>
</div>
