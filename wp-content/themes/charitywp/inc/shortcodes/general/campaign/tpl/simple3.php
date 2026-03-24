<?php

$number = 1;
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
$campaign_box = 'thim_' . uniqid();

$campaigns = new WP_Query( $campaign_args );

if ( $campaigns->have_posts() ) { ?>
    <div class="thim-campaign tpl-campaign-3" id="<?php echo esc_attr( $campaign_box ); ?>">
       <?php if ( is_page_template( 'page-templates/homepage2.php' )) {?>
        <div class="container">
        <?php } ?>
            <?php
            if ( $campaigns->have_posts() ) {
                while ( $campaigns->have_posts() ) {
                    $campaigns->the_post();
                    ?>
                    <div <?php post_class( 'campaign' ) ?> >
                        <div class="inner">
                            <div class="content">
                                <?php the_title( sprintf( '<a href="%s" rel="bookmark" class="title">', esc_url( get_permalink() ) ), '</a>' ); ?>
                                <div class="campaign-content"><?php echo  get_the_content() ?></div>
                                <div class="line"></div>
                                <div class="excerpt"><?php the_excerpt() ?></div>
                                <?php
                                do_action( 'donate_single_campaign_countdown' );
                                do_action( 'donate_loop_campaign_goal_raised' );
                                do_action( 'donate_single_campaign_donate' );
                                ?>
                            </div>
                        </div>
                    </div>
                    <?php
                }
                wp_reset_postdata();
            }
            ?>
    <?php if ( is_page_template( 'page-templates/homepage2.php' )) {?>
    </div>
<?php } ?>
    </div>
    <?php
}
?>