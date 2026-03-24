<?php
$per_row = $params['per_row'] ? $params['per_row'] : 4;
$col     = 12 / $per_row;
$number  = $params['number'] ? $params['number'] : 4;
$columns  = $params['columns'] ? $params['columns'] : 3;

switch ( $params['source'] ) {
	case 'id':
		$ids       = explode( ',', $params['member_ids'] );
		$team_args = array(
			'post_type' => 'our_team',
			'post__in'  => $ids,
			'order'     => $params['order']
		);
		break;

	case 'category':
		$team_args = array(
			'post_type'      => 'our_team',
			'posts_per_page' => (int) $number,
			'order'          => $params['order'],
			'tax_query'      => array(
				array(
					'taxonomy' => 'our_team_category',
					'field'    => 'slug',
					'terms'    => $params['cat_id'],
				),
			),
		);
		break;
	default:
		$team_args = array(
			'post_type'      => 'our_team',
			'posts_per_page' => (int) $number,
			'order'          => $params['order']
		);
		break;
}

switch ( $params['orderby'] ) {
	case 'recent' :
		$team_args['orderby'] = 'post_date';
		break;
	case 'title' :
		$team_args['orderby'] = 'post_title';
		break;
	default :
		$team_args['orderby'] = 'rand';
}


$members = new WP_Query( $team_args );
$box_id  = 'id_' . uniqid();
$html    = '';

if ( $members->have_posts() ): ?>
	<div class="thim-our-team team-carousel carousel-new " id="<?php echo esc_attr( $box_id ); ?>">
		<div class="owl-carousel members" data-column= "<?php echo esc_attr($columns) ?>">
			<?php
			$i = 0;
			while ( $members->have_posts() ):
				$i ++;
				$members->the_post();
				$regency     = get_post_meta( get_the_ID(), 'regency', true );
				$show_social = false;

				$link_detail = '<li><a href="' . ( get_permalink() ) . '"><i class="fa fa-link"></i></a></li>';
				if ( 'show' === $params['link'] ) {
					$show_social = true;
				}
				if ( $regency != '' ) {
					$regency     = '<div class="regency">' . $regency . '</div>';
					$show_social = true;
				}
				$face_url = get_post_meta( get_the_ID(), 'face_url', true );
				if ( $face_url != '' ) {
					$face_url    = '<li><a href="' . ( $face_url ) . '"><i class="fa fa-facebook"></i></a></li>';
					$show_social = true;
				}
				$twitter_url = get_post_meta( get_the_ID(), 'twitter_url', true );
				if ( $twitter_url != '' ) {
					$twitter_url = '<li><a href="' . ( $twitter_url ) . '"><i class="fa fa-twitter"></i></a></li>';
					$show_social = true;
				}
				
				$skype_url = get_post_meta( get_the_ID(), 'skype_url', true );
				if ( $skype_url != '' ) {
					$skype_url   = '<li><a href="' . ( $skype_url ) . '"><i class="fa fa-skype"></i></a></li>';
					$show_social = true;
				}
				$dribbble_url = get_post_meta( get_the_ID(), 'dribbble_url', true );
				if ( $dribbble_url != '' ) {
					$dribbble_url = '<li><a href="' . ( $dribbble_url ) . '"><i class="fa fa-dribbble"></i></a></li>';
					$show_social  = true;
				}
				$linkedin_url = get_post_meta( get_the_ID(), 'linkedin_url', true );
				if ( $linkedin_url != '' ) {
					$linkedin_url = '<li><a href="' . ( $linkedin_url ) . '"><i class="fa fa-linkedin"></i></a></li>';
					$show_social  = true;
				}
				$our_team_phone = get_post_meta( get_the_ID(), 'our_team_phone', true );
				if ( $our_team_phone != '' ) {
					$our_team_phone = '<div class="phone"><i class="fa fa-phone"></i> ' . $our_team_phone . '</div>';
				}
				$our_team_email = get_post_meta( get_the_ID(), 'our_team_email', true );
				if ( $our_team_email != '' ) {
					$our_team_email = '<div class="email"><i class="fa fa-envelope"></i> ' . $our_team_email . '</div>';
				}
				$html .= '<div class="member">';
				$html .= '	<div class="inner">';
				if ( has_post_thumbnail() ) {
					$html .= '<div class="avatar-wrapper">';
					$html .= '	<div class="avatar-inner">';
					$html .= thim_get_thumbnail( get_the_ID(), '370x500', 'post', false );
					$html .= '	</div>';
                    $html .= ' 		<div class="author-info">';
                    $html .= ' 		<div class="info">';
                    $html .= '			<div class="name"><a href="' . get_the_permalink() . '">' . the_title( ' ', ' ', false ) . '</a></div>';
                    $html .= $regency;
                    if ( 'show' === $params['phone'] ) {
                        $html .= $our_team_phone;
                    }
                    if ( 'show' === $params['email'] ) {
                        $html .= $our_team_email;
                    }
                    $html .= '</div>';
					if ( $show_social ) {
						$html .= '<div class="social"><ul>';

						if ( 'show' === $params['link'] ) {
							$html .= $link_detail;
						}
						if ( 'show' === $params['facebook'] ) {
							$html .= $face_url;
						}
						if ( 'show' === $params['twitter'] ) {
							$html .= $twitter_url;
						}
						
						if ( 'show' === $params['skype'] ) {
							$html .= $skype_url;
						}
						if ( 'show' === $params['dribbble'] ) {
							$html .= $dribbble_url;
						}
						if ( 'show' === $params['linkedin'] ) {
							$html .= $linkedin_url;
						}

						$html .= '</ul></div>';
					}
                    
                    $html .= '</div>';
					$html .= '</div>';
				}


				

				if ( 'show' === $params['content'] ) {
					$html .= '<div class="description">';
					$html .= get_the_excerpt();
					$html .= '</div>';
				}

				$html .= '	</div>';
				$html .= '</div>';
			endwhile;
			echo ent2ncr( $html );
			?>
		</div>
	</div>
<?php endif;
wp_reset_postdata();
?>
