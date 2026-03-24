<?php
/**
 * Section Footer Setting
 *
 * @package Charity
 */

thim_customizer()->add_section( array(
	'id'       => 'display_footer_settings',
	'panel'    => 'display_footer',
	'title'    => esc_html__( 'Footer Settings', 'charitywp' ),
	'priority' => 9,
) );

thim_customizer()->add_field(
	array(
		'id'       => 'show_to_top',
		'type'     => 'switch',
		'label'    => esc_html__( 'Show To Top', 'charitywp' ),
		'tooltip'  => esc_html__( 'Show or hide back to top.', 'charitywp' ),
		'section'  => 'display_footer_settings',
		'default'  => true,
		'priority' => 11,
		'choices'  => array(
			true  => esc_html__( 'On', 'charitywp' ),
			false => esc_html__( 'Off', 'charitywp' ),
		),
	)
);

thim_customizer()->add_field(
	array(
		'id'        => 'footer_bg_color',
		'type'      => 'color',
		'label'     => esc_html__( 'Footer Background Color', 'charitywp' ),
		'tooltip'   => esc_html__( 'Background color for footer.', 'charitywp' ),
		'section'   => 'display_footer_settings',
		'default'   => '#2b2b2b',
		'priority'  => 12,
		'choices'   => array( 'alpha' => true ),
		'transport' => 'postMessage',
		'js_vars'   => array(
			array(
				'choice'   => 'color',
				'element'  => 'footer',
				'property' => 'background',
			)
		)
	)
);

thim_customizer()->add_field(
	array(
		'id'        => 'footer_text_color',
		'type'      => 'color',
		'label'     => esc_html__( 'Footer Text Color', 'charitywp' ),
		'tooltip'   => esc_html__( 'Text color for footer.', 'charitywp' ),
		'section'   => 'display_footer_settings',
		'default'   => '#999999',
		'priority'  => 13,
		'choices'   => array( 'alpha' => true ),
		'transport' => 'postMessage',
		'js_vars'   => array(
			array(
				'choice'   => 'color',
				'element'  => 'footer ul li a, footer .widget a:hover, footer .fa, footer .text-copyright, footer .text-copyright a:hover',
				'property' => 'color',
			)
		)
	)
);

thim_customizer()->add_field(
	array(
		'id'          => 'to_top_style',
		'type'        => 'select',
 		'label'    => esc_html__( 'Icon To Top Style', 'eduma' ),
 		'priority' => 14,
		'multiple' => 0,
		'section'  => 'display_footer_settings',
		'choices'  => array(
			''                => esc_html__( 'Default', 'eduma' ),
			'new_style'     => esc_html__( 'New Style', 'eduma' ),
 		),
		'active_callback' => array(
			array(
				'setting'  => 'show_to_top',
				'operator' => '===',
				'value'    => true,
			),
		),
	)
);

thim_customizer()->add_field(
	array(
		'id'          => 'to_top_position',
		'type'        => 'select',
 		'label'    => esc_html__( 'Icon To Top Position', 'eduma' ),
 		'priority' => 14,
		'multiple' => 0,
		'default'  => 'right',
		'section'  => 'display_footer_settings',
		'choices'  => array(
			'center'     => esc_html__( 'Center', 'eduma' ),
			'right'     => esc_html__( 'Right', 'eduma' ),
 		),
		'active_callback' => array(
			array(
				'setting'  => 'to_top_style',
				'operator' => '===',
				'value'    => 'new_style',
			),
		),
	)
);

thim_customizer()->add_field( array(
	'id'       => 'to_top_text',
	'type'     => 'textarea',
	'label'    => esc_html__( 'Back To Top Text', 'charitywp' ),
	'section'  => 'display_footer_settings',
	'default'  => 'Back To Top',
	'priority' => 15,
	'active_callback' => array(
		array(
			'setting'  => 'to_top_style',
			'operator' => '===',
			'value'    => 'new_style',
		),
	),
) );

thim_customizer()->add_field(
	array(
		'id'        => 'to_top_text_color',
		'type'      => 'color',
		'label'     => esc_html__( 'To Top Text Color', 'charitywp' ),
		'tooltip'   => esc_html__( ' Color for top top text.', 'charitywp' ),
		'section'   => 'display_footer_settings',
		'default'   => '#fff',
		'priority'  => 16,
		'choices'   => array( 'alpha' => true ),
		'transport' => 'postMessage',
		'js_vars'   => array(
			array(
				'choice'   => 'color',
				'element'  => 'footer',
				'property' => 'background',
			)
		),
		'active_callback' => array(
			array(
				'setting'  => 'to_top_style',
				'operator' => '===',
				'value'    => 'new_style',
			)
		),
	)
);
thim_customizer()->add_field(
	array(
		'id'        => 'to_top_icon_color',
		'type'      => 'color',
		'label'     => esc_html__( 'Icon Color', 'charitywp' ),
		'tooltip'   => esc_html__( 'Icon color for to top icon.', 'charitywp' ),
		'section'   => 'display_footer_settings',
		'default'   => '#fff',
		'priority'  => 16,
		'choices'   => array( 'alpha' => true ),
		'transport' => 'postMessage',
		'js_vars'   => array(
			array(
				'choice'   => 'color',
				'element'  => 'footer',
				'property' => 'background',
			)
		),
		'active_callback' => array(
			array(
				'setting'  => 'to_top_style',
				'operator' => '===',
				'value'    => 'new_style',
			),
		)
	)
);