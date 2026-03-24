<?php
/**
 * Template for displaying default template Google Map element.
 *
 *
 * @author      ThimPress
 * @package     Thim_Builder/Templates
 * @version     1.0.0
 * @author      Thimpress, leehld
 */

/**
 * Prevent loading this file directly
 */
defined( 'ABSPATH' ) || exit;
if ( $params['title'] <> '' ) {
	echo '<h3 class="widget-title">' . esc_attr( $params['title'] ) . '</h3>';
} ?>
<?php

if ( $params['style_gg'] == 'gm_api_key' ) {
	wp_enqueue_script( 'thim-google-map', THIM_URI . '/inc/shortcodes/general/google-map/js/js-google-map.js', array( 'jquery' ), THIM_THEME_VERSION, true );
	$mrkr_src = wp_get_attachment_image_src( $params['marker_icon'] );
	$api_key  = ( ! empty( $params['api_key'] ) ) ? $params['api_key'] : '';
	$map_id   = md5( $params['map_center'] );
	$height   = $params['height'];
	$map_data = array(
		'address'          => $params['map_center'],
		'zoom'             => $params['zoom'],
		'scroll-zoom'      => $params['scroll_zoom'],
		'draggable'        => $params['draggable'],
		'marker-icon'      => ! empty( $mrkr_src ) ? $mrkr_src[0] : '',
		'marker-at-center' => $params['marker_at_center'],
		'marker-positions' => isset( $params['marker_positions']['place'] ) ? json_encode( $params['marker_positions']['place'] ) : '',
		'api-key'          => $api_key
	);

	if ( empty( $params['api_key'] ) ) {
		echo sprintf( wp_kses( __( '<p class="container">You must enter Google Map API Key. Refer on <a href="%s">Google Api Key</a></p>', 'charitywp' ),
			array(
				'a' => array( 'href' => array() ),
				'p' => array( 'class' => array() )
			) ), esc_url( 'https://developers.google.com/maps/documentation/javascript/get-api-key#get-an-api-key' ) );
	} else {
		?>
        <div class="kcf-module">
            <div
                    class="ob-google-map-canvas"
                    style="height:<?php echo intval( $height ) ?>px;"
                    id="ob-map-canvas-<?php echo esc_attr( $map_id ) ?>"
				<?php foreach ( $map_data as $key => $val ) : ?>
					<?php if ( ! empty( $val ) ) : ?>
                        data-<?php echo esc_attr( $key ) . '="' . esc_attr( $val ) . '"' ?>
					<?php endif ?>
				<?php endforeach; ?>
            ></div>
        </div>
		<?php
	}

} elseif ( $params['style_gg'] == 'gm_iframe' ) {
	?>
    <div class="kcf-module-iframe">
		<?php if ( ! empty( $params['map_iframe'] ) ) {
			echo ent2ncr( $params['map_iframe'] );
		} ?>
    </div>
	<?php
}
?>