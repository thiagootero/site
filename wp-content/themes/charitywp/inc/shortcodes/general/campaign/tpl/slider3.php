<?php
$separator = $border = '';
$number = isset( $params['number'] ) ? $params['number'] : 1;
$order  = isset( $params['order'] ) ? $params['order'] : 'DESC';



$campaign_args = array(
	'post_type'      => array( 'dn_campaign' ),
	'posts_per_page' => $number,
	'order'          => $order,
);

switch ( $params['orderby'] ) {
	case 'recent' :
		$campaign_args['orderby'] = 'post_date';
		break;
	case 'title' :
		$campaign_args['orderby'] = 'post_title';
		break;
	case 'popular' :
		$campaign_args['orderby'] = 'comment_count';
		break;
	default :
		$campaign_args['orderby'] = 'rand';
}

$campaigns = new WP_Query( $campaign_args );

?>

<div class="thim-campaign template-default tpl-slider-3">
    <?php if ( is_page_template( 'page-templates/homepage2.php' )) {?>
    <div class="container">
        <?php } ?>
        <div class="campaigns archive-content owl-carousel">
            <?php
            if ( $campaigns->have_posts() ) {
                $k = 0;
                while ( $campaigns->have_posts() ) {
                    $campaigns->the_post();
                    $k = $k + 1;
                    ?>
                    <article <?php post_class( ) ?> >
                        <div class="content-inner" data-dot="<button><?php echo esc_html($k) ?></button>">
                            <?php
                            $img_src = wp_get_attachment_image_url( get_post_thumbnail_id( get_the_ID() ), array(370,500) );
                            if ( $img_src ) {
                                ?>
                                <div class="entry-thumbnail">
                                    <div class="thumbnail">
                                        <a href="<?php echo esc_url( get_permalink() ) ?>">
                                            <img src="<?php echo esc_attr( $img_src ); ?>"
                                                 alt="<?php echo esc_attr( get_the_title() ); ?>"
                                                 title="<?php echo esc_attr( get_the_title() ); ?>">
                                        </a>
                                    </div>
                                    <a href="#" class="donate_load_form thim-button style3"
                                       data-campaign-id="<?php echo esc_attr( get_the_ID() ) ?>"><?php esc_html_e( 'DONATE NOW', 'charitywp' ); ?>
                                    </a>
                                    <?php
                                        $terms = get_the_terms( get_the_ID(), 'dn_campaign_cat' );
                                        $term = $terms[0];
                                        $icon_css = '';
                                        $campaign_cat_icon = get_term_meta( $term->term_id, 'campaign_cat_icon', true );
                                        $campaign_cat_icon_color = get_term_meta( $term->term_id, 'campaign_cat_icon_color', true );
                                        $bg_campaign_cat_icon_color = get_term_meta( $term->term_id, 'bg_campaign_cat_icon_color', true );
                                        if(!empty($campaign_cat_icon)){
                                            $icon_css = 'style=" color:'. $campaign_cat_icon_color.'; background:'.  $bg_campaign_cat_icon_color .';"';
                                    ?>
                                            <div class="campaign-icon" <?php echo ent2ncr($icon_css) ?>>
                                                <i class="<?php echo esc_html($campaign_cat_icon) ?>"></i>
                                            </div>
                                    <?php } ?>
                                </div>
                            <?php } ?>
                            <div class="event-content">
                                <div class="entry-header">
                                    <?php the_title( sprintf( '<h2 class="blog_title"><a href="%s">', esc_url( get_permalink() ) ), '</a></h2>' ); ?>
                                </div>
                                <?php
                                do_action( 'donate_loop_campaign_countdown' );
                                do_action( 'donate_loop_campaign_goal_raised' );
                                ?>
                            </div>
                        </div>
                    </article>
                    <?php
                }
                wp_reset_postdata();
            }
            ?>
        </div>
        <?php if ( is_page_template( 'page-templates/homepage2.php' )) {?>
        </div>
            <?php } ?>
</div>