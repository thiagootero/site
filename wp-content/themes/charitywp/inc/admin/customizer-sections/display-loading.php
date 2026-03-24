<?php
/**
 * Section Display Loading
 *
 * @package Charity
 */

thim_customizer()->add_section( array(
	'id'       => 'display_loading',
	'panel'    => 'display',
	'title'    => esc_html__( 'Loading', 'charitywp' ),
	'priority' => 11,
) );

// Feature: Preload
thim_customizer()->add_field( array(
	'type'     => 'radio-image',
	'id'       => 'thim_preload',
	'section'  => 'display_loading',
	'label'    => esc_html__( 'Preloading', 'charitywp' ),
	'default'  => '',
	'priority' => 70,
	'choices'  => array(
		''                => THIM_URI . 'assets/images/preloading/off.jpg',
		'style_1'         => THIM_URI . 'assets/images/preloading/style-1.gif',
		'style_2'         => THIM_URI . 'assets/images/preloading/style-2.gif',
		'style_3'         => THIM_URI . 'assets/images/preloading/style-3.gif',
		'wave'            => THIM_URI . 'assets/images/preloading/wave.gif',
		'rotating-plane'  => THIM_URI . 'assets/images/preloading/rotating-plane.gif',
		'double-bounce'   => THIM_URI . 'assets/images/preloading/double-bounce.gif',
		'wandering-cubes' => THIM_URI . 'assets/images/preloading/wandering-cubes.gif',
		'spinner-pulse'   => THIM_URI . 'assets/images/preloading/spinner-pulse.gif',
		'chasing-dots'    => THIM_URI . 'assets/images/preloading/chasing-dots.gif',
		'three-bounce'    => THIM_URI . 'assets/images/preloading/three-bounce.gif',
		'cube-grid'       => THIM_URI . 'assets/images/preloading/cube-grid.gif',
		'image'           => THIM_URI . 'assets/images/preloading/custom-image.jpg',
	),
) );

// Feature: Preload Image Upload
thim_customizer()->add_field( array(
	'type'            => 'image',
	'id'              => 'thim_preload_image',
	'label'           => esc_html__( 'Preloading Custom Image', 'charitywp' ),
	'section'         => 'display_loading',
	'priority'        => 80,
	'active_callback' => array(
		array(
			'setting'  => 'thim_preload',
			'operator' => '===',
			'value'    => 'image',
		),
	),
) );

// Feature: Preload Colors
thim_customizer()->add_field( array(
	'type'            => 'multicolor',
	'id'              => 'thim_preload_style',
	'label'           => esc_html__( 'Preloading Color', 'charitywp' ),
	'section'         => 'display_loading',
	'priority'        => 90,
	'choices'         => array(
		'background' => esc_html__( 'Background color', 'charitywp' ),
		'color'      => esc_html__( 'Icon color', 'charitywp' ),
	),
	'default'         => array(
		'background' => '#ffffff',
		'color'      => '#ffb606',
	),
	'active_callback' => array(
		array(
			'setting'  => 'thim_preload',
			'operator' => '!=',
			'value'    => '',
		),
	),
) );