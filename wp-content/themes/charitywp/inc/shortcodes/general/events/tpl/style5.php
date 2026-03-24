<?php

$number      = $params['number'] ? $params['number'] : 1;
$status      = $params['status'] ? $params['status'] : 'tp-event-happenning';
$time_format = isset( $params['time_format'] ) ? $params['time_format'] : '';

if ( $time_format == '24h' ) {
	$tim_fm = 'H:i';
} else {
	$tim_fm = 'h:i A';
}

if(defined( 'WPEMS_VER' )){
	if ( version_compare( WPEMS_VER, '2.1.5', '>=' ) ) {
		if ( $status == 'tp-event-happenning' ) {
			$status_new = 'happening';
		} elseif ( $status == 'tp-event-upcoming' ) {
			$status_new = 'upcoming';
		} else {
			$status_new = 'expired';
		}
		$event_args = array(
			'post_type'      => array( 'tp_event' ),
			'posts_per_page' => $number,
			'order'          => $params['order'],
			'meta_query'     => array(
				array(
					'key'     => 'tp_event_status',
					'value'   => $status_new,
					'compare' => '=',
				),
			),
		);
	} else {
		$event_args = array(
			'post_type'      => array( 'tp_event' ),
			'posts_per_page' => $number,
			'order'          => $params['order'],
			'post_status'    => $status
		);
	}
}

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
$column = $params['columns'];
?>

    <div class="thim-events slider-new style5" >
        <div class="events owl-carousel" data-column = "<?php echo esc_attr($column) ?>">
			<?php
			if ( $events->have_posts() ) {
				while ( $events->have_posts() ) {
					$events->the_post();
					?>
                        <div class="content-inner">
							<?php
							$img_src = wp_get_attachment_image_url( get_post_thumbnail_id( get_the_ID() ), array(370, 470));
							if ( $img_src ) :
								
								?>
                                <div class="entry-thumbnail">
                                    <div class="thumbnail">
                                        <a href="<?php echo esc_url( get_permalink() ) ?>">
                                            <img src="<?php echo esc_attr( $img_src ); ?>"
                                                 alt="<?php echo get_the_title( get_the_ID() ) ?>"/>
                                        </a>
                                    </div>
                                    <a href="<?php echo esc_url( get_permalink() ) ?>"
                                       class="thim-button style3"><?php esc_html_e( 'Event Details', 'charitywp' ); ?></a>
                                    <div class="bg-day">
                                        <?php
                                        if ( class_exists( 'WPEMS' ) ) {
                                            echo wpems_event_start( 'j' );
                                        } elseif ( class_exists( 'TP_Event' ) ) {
                                            echo tp_event_start( 'j' );
                                        } ?>
                                    </div>
                                    <div class="event-content">
                                        <div class="entry-meta">
                                            <div class="date">
                                                <span class="day">
                                                    <?php
                                                    if ( class_exists( 'WPEMS' ) ) {
                                                        echo wpems_event_start( 'j' );
                                                    } elseif ( class_exists( 'TP_Event' ) ) {
                                                        echo tp_event_start( 'j' );
                                                    } ?>
                                                </span>
                                                <span class="month">
                                                    <?php
                                                    if ( class_exists( 'WPEMS' ) ) {
                                                        echo wpems_event_start( 'F' );
                                                    } elseif ( class_exists( 'TP_Event' ) ) {
                                                        echo tp_event_start( 'F' );
                                                    } ?>
                                                </span>
                                            </div>
                                            <div class="metas">
                                                <div class="entry-header">
                                                    <?php the_title( sprintf( '<h2 class="blog_title"><a href="%s">', esc_url( get_permalink() ) ), '</a></h2>' ); ?>
                                                </div>
                                                <div class="location">
                                                    <i class="las la-map-marker-alt"></i>
                                                    <?php
                                                    if ( class_exists( 'WPEMS' ) ) {
                                                        echo wpems_event_location();
                                                    } elseif ( class_exists( 'TP_Event' ) ) {
                                                        echo tp_event_location();
                                                    } ?>
                                                </div>
                                                <div class="time">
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
                                                <?php if(!empty($params['icon_img'])){ ?>
                                                    <img class="icon-img" src="<?php echo esc_url(wp_get_attachment_image_url($params['icon_img']),'full') ?>" alt="">
                                                 
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>   
                                </div>
							<?php endif; ?>
                        </div>
					<?php
				}
                wp_reset_postdata();
			}
			?>
        </div>
    </div>

