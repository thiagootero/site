<?php
/**
 * Section Custom CSS
 * 
 * @package Thim_Starter_Theme
 */

thim_customizer()->add_field(
	array(
		'type'     => 'switch',
		'id'       => 'thim_remove_query_string',
		'label'    => esc_html__( 'Remove Query String', 'charitywp' ),
		'section'  => 'advanced',
		'default'  => false,
		'priority' => 25,
		'choices'  => array(
			true  => esc_html__( 'On', 'charitywp' ),
			false => esc_html__( 'Off', 'charitywp' ),
		),
	)
);

thim_customizer()->add_section(
	array(
		'id'       => 'custom_css',
		'panel'    => 'general',
        'title' => esc_html__('Custom CSS', 'charitywp'),
		'priority' => 100,
	)
);