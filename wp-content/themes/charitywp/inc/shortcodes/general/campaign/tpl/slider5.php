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

<div class="thim-campaign tpl-slider slider-style5">
    <?php if ( is_page_template( 'page-templates/homepage2.php' )) {?>
    <div class="container">
        <?php } ?>
        <div class="campaigns archive-content owl-carousel">
            <?php
            if ( $campaigns->have_posts() ) {
               
                while ( $campaigns->have_posts() ) {
                    $campaigns->the_post();
                   
                    ?>
                    <article <?php post_class( ) ?> >
                        <div class="content-inner">
                            <?php
                            $img_src = wp_get_attachment_image_url( get_post_thumbnail_id( get_the_ID() ), array(555,430) );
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
                                    <?php
                                        $terms = get_the_terms( get_the_ID(), 'dn_campaign_cat' );
                                        $term = $terms[0];
                                       if(!empty($term)){
                                    ?>
                                        <div class="category">
                                            <?php echo esc_html($term->name) ?>
                                        </div>      
                                    <?php } ?>
                                </div>
                            <?php } ?>
                            <div class="event-content">
                                <div class="campaign-goal-raised">
                                    <span class="campaign-raised"> <?php printf( '%s', donate_price( donate_total_campaign() ) ) ?></span>
                                    <?php echo esc_html__(' of','charitywp') ?>
                                    <span class="campaign-goal"> <?php printf( '%s', donate_price( donate_goal_campagin() ) ) ?></span>
                                    <?php echo esc_html__(' raised','charitywp') ?>
                                </div>
                                
                                <?php
                                    do_action( 'donate_loop_campaign_countdown' );
                                ?>
                                <div class="entry-header">
                                    <?php the_title( sprintf( '<h2 class="blog_title"><a href="%s">', esc_url( get_permalink() ) ), '</a></h2>' ); ?>
                                </div>
                                <div class="donate-button">
                                    <a href="#" class="donate_load_form thim-button"
                                        data-campaign-id="<?php echo esc_attr( get_the_ID() ) ?>"><?php esc_html_e( 'DONATE NOW', 'charitywp' ); ?>
                                    </a>
                                </div>
                                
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