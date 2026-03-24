<?php
$number      = $params['number'] ? $params['number'] : 1;
$time_format = isset( $params['time_format'] ) ? $params['time_format'] : '';

if ( $time_format == '24h' ) {
	$tim_fm = 'H:i';
} else {
	$tim_fm = 'h:i A';
}
?>

<div class="thim-events style6">
        <div class="event-tab">
            <ul class="nav nav-tabs">
                <li class="active">
                    <a href="#tab-happening" data-toggle="tab"><?php esc_html_e( 'Happening', 'charitywp' ); ?>
                    </a></li>
                <li >
                    <a href="#tab-upcoming" data-toggle="tab"><?php esc_html_e( 'Upcoming', 'charitywp' ); ?>
                    </a></li>
                <li>
                    <a href="#tab-expired" data-toggle="tab"><?php esc_html_e( 'Expired', 'charitywp' ); ?>
                    </a></li>
            </ul>
        </div>
		<div class="events-content tab-content ">
            
			<?php
			foreach ( array( 'tab-happening', 'tab-upcoming', 'tab-expired' ) as $k => $type ) :
                if($k == 0){
                    $class = 'active in';
                }else{
                    $class = '';
                }
			?>

                <div role="tabpanel" class="tab-pane fade <?php echo $class ?>" id="<?php echo esc_attr($type) ?>">

                    <?php
                        if(defined( 'WPEMS_VER' )){
                            if ( $type == 'tab-happening' ) {
                                $status = 'happening';
                            } elseif ( $type == 'tab-upcoming' ) {
                                $status = 'upcoming';
                            } else {
                                $status = 'expired';
                            }
                            $event_args = array(
                                'post_type'      => array( 'tp_event' ),
                                'posts_per_page' => $number,
                                'order'          => $params['order'],
                                'meta_query'     => array(
                                    array(
                                        'key'     => 'tp_event_status',
                                        'value'   => $status,
                                        'compare' => '=',
                                    ),
                                ),
                            );
                            switch ( $params['orderby'] ) {
                                case 'recent' :
                                    $event_args['orderby'] = 'post_date';
                                    break;
                                case 'title' :
                                    $event_args['orderby'] = 'post_title';
                                    break;
                                case 'tp_event_date_start' :
                                case 'tp_event_date_end' :
                                    $event_args['orderby']  = 'meta_value';
                                    $event_args['meta_key'] = $params['orderby'];
                                    break;
                                default :
                                    $event_args['orderby'] = 'rand';
                            }
                            
                            $events = new WP_Query( $event_args );
                            if ( $events->have_posts() ) {
                                while ( $events->have_posts() ) {
                                    $events->the_post();
                                    ?>
                                        <div class="content-inner">

                                            <?php
                                            $img_src_crop = wp_get_attachment_image_url( get_post_thumbnail_id( get_the_ID() ), array(120, 120));
                                            $img_src_full = wp_get_attachment_image_url( get_post_thumbnail_id( get_the_ID() ), 'full');
                                            if(!empty($img_src_full)){ ?>
                                                <div class="bg-img">
                                                    <img src="<?php echo esc_attr( $img_src_full ); ?>" alt="<?php echo get_the_title( get_the_ID() ) ?>"/>
                                                </div>
                                            <?php }
                                            if ( $img_src_crop ) {
                                                ?>
                                                <div class="thumbnail">
                                                    <a href="<?php echo esc_url( get_permalink() ) ?>">
                                                        <img src="<?php echo esc_attr( $img_src_crop ); ?>"
                                                                alt="<?php echo get_the_title( get_the_ID() ) ?>"/>
                                                    </a>
                                                </div>
                                            <?php } ?>
                                            <div class="event-content">
                                                <div class="entry-header">
                                                    <?php the_title( sprintf( '<h2 class="event-title"><a href="%s">', esc_url( get_permalink() ) ), '</a></h2>' ); ?>
                                                </div>
                                                <div class="time">
                                                    <p><?php echo esc_html__('Time:','charitywp') ?></p>
                                                    <i class="las la-clock"></i>
                                                    <span class="start">
                                                        <?php
                                                        if ( class_exists( 'WPEMS' ) ) {
                                                            echo wpems_event_start( $tim_fm );
                                                        } elseif ( class_exists( 'TP_Event' ) ) {
                                                            echo tp_event_start( $tim_fm );
                                                        }
                                                        ?>
                                                    </span> - <span class="end">
                                                        <?php
                                                        if ( class_exists( 'WPEMS' ) ) {
                                                            echo wpems_event_end( $tim_fm );
                                                        } elseif ( class_exists( 'TP_Event' ) ) {
                                                            echo tp_event_end( $tim_fm );
                                                        }
                                                        ?>
                                                    </span>
                                                </div>
                                                <div class="location">
                                                    <p><?php echo esc_html__('Location:','charitywp') ?></p>
                                                    <i class="las la-map-marker"></i>
                                                    <?php
                                                    if ( class_exists( 'WPEMS' ) ) {
                                                        echo wpems_event_location();
                                                    } elseif ( class_exists( 'TP_Event' ) ) {
                                                        echo tp_event_location();
                                                    } ?>
                                                </div>
                                                <a href="<?php echo esc_url( get_permalink() ) ?>"class="event-button"><?php echo esc_html__( ' view', 'charitywp' ); ?></a>
                                            </div>
                                        </div>
                                    <?php
                                }
                                wp_reset_postdata();
                            }
                        }
                    ?>

                </div>

            <?php
			endforeach;
			?>
		</div>
	</div>