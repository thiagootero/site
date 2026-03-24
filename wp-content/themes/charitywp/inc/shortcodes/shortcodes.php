<?php

add_filter( 'thim_register_shortcode', 'thim_register_elements' );

if ( ! function_exists( 'thim_register_elements' ) ) {
	/**
	 * @param $elements
	 *
	 * @return mixed
	 */
	function thim_register_elements() {

		// elements want to add
		$elements = array(
			'general' => array(
				'box',
				'button',
				'heading',
				'campaign',
				'list-post',
				'counters-box',
				'empty-space',
				'causes-support',
				'client-logo',
				'copyright',
				'single-images',
				'accordion',
				'gallery',
				'event-info',
				'social',
				'google-map',
				'search-box',
				'campaign-categories',
				'testimonials',
				'team',
				'portfolio',
				'events',
				'event-info',
				'single-post',
				'main-slider',
				'price-table',
				'list-product'
			),
			'widgets' => array(
				'search-box',
				'campaign',
				'list-post',
				'events',
				'campaign-categories',
				'client-logo',
				'social',
				'copyright',
				'single-images',
			),

		);

		return $elements;
	}
}

add_filter( 'thim_shortcode_group_name', 'thim_shortcode_group_name' );

if ( ! function_exists( 'thim_shortcode_group_name' ) ) {
	function thim_shortcode_group_name() {
		return esc_html__( 'Thim Charity', 'charitywp' );
	}
}
add_filter( 'thim-before-class-widget', 'thim_before_class_widget' );

if ( ! function_exists( 'thim_before_class_widget' ) ) {
	function thim_before_class_widget() {
		return 'Thim_';
	}
}

add_filter( 'thim-after-class-widget', 'thim_after_class_widget' );

if ( ! function_exists( 'thim_after_class_widget' ) ) {
	function thim_after_class_widget() {
		return '_Widget';
	}
}

add_filter( 'fixed_slow_function_widget', 'fixed_slow_function_widget' );

if ( ! function_exists( 'fixed_slow_function_widget' ) ) {
	function fixed_slow_function_widget() {
		return array(
			'campaign',
			'events',
			'search_box',
			'campaign_categories',
			'event-info',
			'gallery',
		);
	}
}

// custom option of widget box for siteorigin
add_filter( 'thim_so_custom_option_box', 'thim_so_custom_option_box' );
if ( ! function_exists( 'thim_so_custom_option_box' ) ) {
	function thim_so_custom_option_box() {
		return array(
			array(
				'type'       => 'dropdown',
				'heading'    => __( 'Box Style', 'charitywp' ),
				'param_name' => 'box_style',
				'value'      => array(
					esc_html__( 'Default', 'charitywp' )    => 'base',
					esc_html__( 'Video Box', 'charitywp' )  => 'video',
					esc_html__( 'Simple Box', 'charitywp' ) => 'simple',
					esc_html__( 'Icon Box', 'charitywp' )   => 'iconbox',
					esc_html__( 'List Box', 'charitywp' )   => 'list',
					esc_html__( 'Image Box', 'charitywp' )  => 'image',
				),
				'std'        => 'base',
			),
			array(
				'type'       => 'section',
				'heading'    => __( 'Title Options', 'charitywp' ),
				'param_name' => 'title_group',
				'hide'       => true,
				'params'     => array(
					array(
						'type'        => 'textfield',
						'heading'     => esc_html__( 'Title', 'charitywp' ),
						'param_name'  => 'title',
						'description' => esc_html__( 'Select type of box.', 'charitywp' ),
						'std'         => 'This is an box.',

					),

					array(
						'type'       => 'dropdown',
						'heading'    => esc_html__( 'Font Family', 'charitywp' ),
						'param_name' => 'font_family',
						'value'      => array(
							esc_html__( 'Default', 'charitywp' ) => 'default',
							esc_html__( 'Custom', 'charitywp' )  => 'custom',
						),
						'std'        => 'custom',

					),

					array(
						'type'       => 'colorpicker',
						'heading'    => esc_html__( 'Text Color', 'charitywp' ),
						'param_name' => 'text_color',

					),

					array(
						'type'       => 'number',
						'heading'    => esc_html__( 'Font Size', 'charitywp' ),
						'param_name' => 'font_size',
						'std'        => '24',

					),

					array(
						'type'       => 'dropdown',
						'heading'    => esc_html__( 'Font Weight', 'charitywp' ),
						'param_name' => 'font_weight',
						'value'      => array(
							esc_html__( 'Normal', 'charitywp' ) => 'normal',
							esc_html__( 'Bold', 'charitywp' )   => 'bold',
							esc_html__( '100', 'charitywp' )    => '100',
							esc_html__( '200', 'charitywp' )    => '200',
							esc_html__( '300', 'charitywp' )    => '300',
							esc_html__( '400', 'charitywp' )    => '400',
							esc_html__( '500', 'charitywp' )    => '500',
							esc_html__( '600', 'charitywp' )    => '600',
							esc_html__( '700', 'charitywp' )    => '700',
							esc_html__( '800', 'charitywp' )    => '800',
							esc_html__( '900', 'charitywp' )    => '900',

						),
						'std'        => '700',

					),

					array(
						'type'       => 'dropdown',
						'heading'    => esc_html__( 'Show Separator', 'charitywp' ),
						'param_name' => 'line',
						'value'      => array(
							esc_html__( 'Yes', 'charitywp' ) => 'true',
							esc_html__( 'No', 'charitywp' )  => 'false',
						),
						'std'        => 'true',
						
					),
				)
			),

			array(
				'type'       => 'section',
				'heading'    => __( 'Description Options', 'charitywp' ),
				'param_name' => 'desc_group',
				'hide'       => true,
				'params'     => array(
					array(
						'type'        => 'textarea',
						'heading'     => esc_html__( 'Description Content', 'charitywp' ),
						'param_name'  => 'description_content',
						'description' => esc_html__( 'Add description content', 'charitywp' ),
					),

					array(
						'type'       => 'colorpicker',
						'heading'    => esc_html__( 'Description Text Color', 'charitywp' ),
						'param_name' => 'description_text_color',

					),
				),
				'dependency' => array(
					'element' => 'box_style',
					'value'   => array( 'base', 'video', 'simple', 'iconbox', 'list' )
				),
			),
			array(
				'type'       => 'section',
				'heading'    => __( 'List Options', 'charitywp' ),
				'param_name' => 'list_group',
				'hide'       => true,
				'params'     => array(
					array(
						'type'        => 'textarea',
						'heading'     => esc_html__( 'List Content', 'charitywp' ),
						'param_name'  => 'content',
						'description' => esc_html__( 'Add list content', 'charitywp' ),
					),

					array(
						'type'       => 'colorpicker',
						'heading'    => esc_html__( 'List Text Color', 'charitywp' ),
						'param_name' => 'text_color',
					),
				),
				'dependency' => array(
					'element' => 'box_style',
					'value'   => array( 'list' )
				),
			),
			array(
				'type'       => 'section',
				'heading'    => __( 'Read More Options', 'charitywp' ),
				'param_name' => 'readmore_group',
				'hide'       => true,
				'params'     => array(
					array(
						'type'        => 'textfield',
						'heading'     => esc_html__( 'Add Link', 'charitywp' ),
						'param_name'  => 'link',
						'description' => esc_html__( 'Provide the link that will be applied to this box.', 'charitywp' ),
					),

					array(
						'type'       => 'dropdown',
						'heading'    => esc_html__( 'Apply link to:', 'charitywp' ),
						'param_name' => 'read_more',
						'value'      => array(
							esc_html__( 'Complete Box', 'charitywp' )      => 'complete_box',
							esc_html__( 'Title', 'charitywp' )             => 'title',
							esc_html__( 'Read More', 'charitywp' )         => 'more',
							esc_html__( 'Title & Read More', 'charitywp' ) => 'title_more',
						),
						'std'        => 'complete_box',
					),

					array(
						'type'       => 'section',
						'heading'    => __( 'Option Button Read More', 'charitywp' ),
						'param_name' => 'button_readmore_group',
						'hide'       => true,
						'params'     => array(
							array(
								'type'        => 'textfield',
								'heading'     => esc_html__( 'Read More Text', 'charitywp' ),
								'param_name'  => 'read_text',
								'description' => esc_html__( 'Customize the read more text.', 'charitywp' ),

							),

							array(
								'type'       => 'dropdown',
								'heading'    => esc_html__( 'Button Style:', 'charitywp' ),
								'param_name' => 'button_style',
								'value'      => array(
									esc_html__( 'Default', 'charitywp' ) => 'default',
									esc_html__( 'Style 2', 'charitywp' ) => 'style2',
									esc_html__( 'Style 3', 'charitywp' ) => 'style3',
									esc_html__( 'Style 4', 'charitywp' ) => 'style4',
									esc_html__( 'Style 5', 'charitywp' ) => 'style5',
									esc_html__( 'Style 6', 'charitywp' ) => 'style6',
									esc_html__( 'Style 7', 'charitywp' ) => 'style7',
								),
								'std'        => 'default',
							),
						),
						'dependency' => array(
							'element' => 'read_more_apply',
							'value'   => array( 'title_more', 'complete_box', 'more' )
						),
					),

				)
			),

			array(
				'type'       => 'section',
				'heading'    => __( 'Background Options', 'charitywp' ),
				'param_name' => 'box_style_default',
				'hide'       => true,
				'params'     => array(
					array(
						'type'       => 'attach_image',
						'heading'    => esc_html__( 'Background Image', 'charitywp' ),
						'param_name' => 'background_image',
					),

					array(
						'type'       => 'dropdown',
						'heading'    => esc_html__( 'Overlay', 'charitywp' ),
						'param_name' => 'overlay_style',
						'value'      => array(
							esc_html__( 'Yes', 'charitywp' ) => 'overlay',
							esc_html__( 'No', 'charitywp' )  => 'none',
						),
						'std'        => 'overlay',
					),

					array(
						'type'       => 'colorpicker',
						'heading'    => esc_html__( 'Overlay color', 'charitywp' ),
						'param_name' => 'overlay_color',
						'std'        => '#000000',
						'dependency' => array(
							'element' => 'overlay_style',
							'value'   => array( 'overlay' )
						),
					),

					array(
						'type'       => 'number',
						'heading'    => esc_html__( 'Overlay Opacity', 'charitywp' ),
						'param_name' => 'overlay_opacity',
						'std'        => '0.5',
						'dependency' => array(
							'element' => 'overlay_style',
							'value'   => array( 'overlay' )
						),
					),
				),
				'dependency' => array(
					'element' => 'box_style',
					'value'   => array( 'base', 'video' )
				),
			),

			array(
				'type'       => 'section',
				'heading'    => __( 'Video Options', 'charitywp' ),
				'param_name' => 'box_style_video',
				'hide'       => true,
				'params'     => array(
					array(
						'type'        => 'textfield',
						'heading'     => esc_html__( 'Video Url', 'charitywp' ),
						'param_name'  => 'url',
						'description' => esc_html__( 'Support: youtube.com, vimeo.com', 'charitywp' ),
						'dependency'  => array(
							'element' => 'box_style',
							'value'   => array( 'video' )
						),
					),
				),
				'dependency' => array(
					'element' => 'box_style',
					'value'   => array( 'video' )
				),
			),

			array(
				'type'       => 'section',
				'heading'    => __( 'Simple Box Options', 'charitywp' ),
				'param_name' => 'box_style_simple',
				'hide'       => true,
				'params'     => array(
					array(
						'type'       => 'attach_image',
						'heading'    => esc_html__( 'Image', 'charitywp' ),
						'param_name' => 'background_image',
					),

					array(
						'type'       => 'dropdown',
						'heading'    => esc_html__( 'Layout', 'charitywp' ),
						'param_name' => 'layout',
						'value'      => array(
							esc_html__( 'Image At Top', 'charitywp' )     => 'image-at-top',
							esc_html__( 'Image At Left', 'charitywp' )    => 'image-at-left',
							esc_html__( 'Box align center', 'charitywp' ) => 'center',
						),
						'std'        => 'image-at-top',
					),
					array(
						'type'       => 'dropdown',
						'heading'    => esc_html__( 'Image Overflow', 'charitywp' ),
						'param_name' => 'overflow',
						'value'      => array(
							esc_html__( 'Hidden', 'charitywp' )  => 'hidden',
							esc_html__( 'Visible', 'charitywp' ) => 'visible'
						),
						'std'        => 'hidden',
					),
				),
				'dependency' => array(
					'element' => 'box_style',
					'value'   => array( 'simple' )
				),
			),

			array(
				'type'       => 'section',
				'heading'    => __( 'Icon Box Options', 'charitywp' ),
				'param_name' => 'box_style_iconbox',
				'hide'       => true,
				'params'     => array(
					array(
						'type'        => 'iconpicker',
						'heading'     => esc_html__( 'Select Icon:', 'charitywp' ),
						'param_name'  => 'icon',
						'description' => esc_html__( 'Select the icon from the list.', 'charitywp' ),
					),
					array(
						'type'       => 'number',
						'heading'    => esc_html__( 'Icon Font Size', 'charitywp' ),
						'param_name' => 'icon_size',
						'std'        => '14',
					),
					array(
						'type'       => 'colorpicker',
						'heading'    => esc_html__( 'Icon color', 'charitywp' ),
						'param_name' => 'icon_color',
						'std'        => '#333333',
					),
					array(
						'type'       => 'number',
						'heading'    => esc_html__( 'Icon Font Line-Height', 'charitywp' ),
						'param_name' => 'icon_line_height',
						'std'        => '14',
					),
					array(
						'type'       => 'number',
						'heading'    => esc_html__( 'Width Box Icon', 'charitywp' ),
						'param_name' => 'icon_width',
						'std'        => '100',
					),
					array(
						'type'       => 'number',
						'heading'    => esc_html__( 'Height Box Icon', 'charitywp' ),
						'param_name' => 'icon_height',
						'std'        => '100',
					),
					array(
						'type'       => 'dropdown',
						'heading'    => esc_html__( 'Box Style', 'charitywp' ),
						'param_name' => 'pos',
						'value'      => array(
							esc_html__( 'Icon at Left', 'charitywp' )  => 'left',
							esc_html__( 'Icon at Right', 'charitywp' ) => 'right',
							esc_html__( 'Icon at Top', 'charitywp' )   => 'top'
						),
						'std'        => 'top',
					),
				),
				'dependency' => array(
					'element' => 'box_style',
					'value'   => array( 'iconbox' )
				),
			),

			array(
				'type'        => 'textfield',
				'heading'     => esc_html__( 'Alphabet Background', 'charitywp' ),
				'param_name'  => 'box_char_background',
				'description' => esc_html__( 'Add one alphabet background', 'charitywp' ),
				'dependency'  => array(
					'element' => 'box_style',
					'value'   => array( 'image' )
				),
			),

		);
	}
}

// custom option of widget heading for siteorigin
add_filter( 'thim_so_custom_option_heading', 'thim_so_custom_option_heading' );
if ( ! function_exists( 'thim_so_custom_option_heading' ) ) {
	function thim_so_custom_option_heading() {
		return array(
			array(
				'type'       => 'textfield',
				'heading'    => esc_html__( 'Heading Text', 'charitywp' ),
				'param_name' => 'title',
				'std'        => ''
			),

			array(
				'type'       => 'textfield',
				'heading'    => esc_html__( 'Sub Heading', 'charitywp' ),
				'param_name' => 'sub-title',
				'std'        => ''
			),

			array(
				'type'       => 'checkbox',
				'heading'    => esc_html__( 'Show Separator', 'charitywp' ),
				'param_name' => 'line',
				'std'        => false,

			),

			array(
				'type'       => 'checkbox',
				'heading'    => esc_html__( 'Show Line', 'charitywp' ),
				'param_name' => 'show_line',
				'std'        => false,

			),

			array(
				'type'       => 'colorpicker',
				'heading'    => esc_html__( 'Text Heading color', 'charitywp' ),
				'param_name' => 'textcolor',
				'std'        => '',

			),

			array(
				'type'       => 'dropdown',
				'heading'    => esc_html__( 'Size Heading', 'charitywp' ),
				'param_name' => 'size',
				'std'        => 'h3',
				'value'      => array(
					esc_html__( 'h2', 'charitywp' ) => 'h2',
					esc_html__( 'h3', 'charitywp' ) => 'h3',
					esc_html__( 'h4', 'charitywp' ) => 'h4',
					esc_html__( 'h5', 'charitywp' ) => 'h5',
					esc_html__( 'h6', 'charitywp' ) => 'h6',

				),
			),

			array(
				'type'       => 'textfield',
				'heading'    => esc_html__( 'Heading Padding', 'charitywp' ),
				'param_name' => 'heading_padding',
				'std'        => '',

			),


			array(
				'type'        => 'dropdown',
				'heading'     => esc_html__( 'Font Heading', 'charitywp' ),
				'param_name'  => 'font_heading',
				'std'         => 'default',
				'value'       => array(
					esc_html__( 'Default', 'charitywp' ) => 'default',
					esc_html__( 'Custom', 'charitywp' )  => 'custom',
				),
				'description' => esc_html__( 'Select Font heading.', 'charitywp' ),
			),
			array(
				'type'       => 'section',
				'heading'    => __( 'Custom Font Heading', 'charitywp' ),
				'param_name' => 'custom_font_heading',
				'hide'       => true,
				'params'     => array(
					array(
						'type'        => 'number',
						'heading'     => esc_html__( 'Font Size', 'charitywp' ),
						'param_name'  => 'custom_font_size',
						'std'         => 14,
						'description' => esc_html__( 'Custom font size', 'charitywp' ),
					),
					array(
						'type'        => 'dropdown',
						'heading'     => esc_html__( 'Custom Font Weight', 'charitywp' ),
						'param_name'  => 'custom_font_weight',
						'std'         => 'normal',
						'value'       => array(
							esc_html__( 'Normal', 'charitywp' ) => 'normal',
							esc_html__( 'Bold', 'charitywp' )   => 'bold',
							esc_html__( '100', 'charitywp' )    => '100',
							esc_html__( '200', 'charitywp' )    => '200',
							esc_html__( '300', 'charitywp' )    => '300',
							esc_html__( '400', 'charitywp' )    => '400',
							esc_html__( '500', 'charitywp' )    => '500',
							esc_html__( '600', 'charitywp' )    => '600',
							esc_html__( '700', 'charitywp' )    => '700',
							esc_html__( '800', 'charitywp' )    => '800',
							esc_html__( '900', 'charitywp' )    => '900',
						),
						'description' => esc_html__( 'Select Custom Font Weight', 'charitywp' ),
					),
					array(
						'type'        => 'dropdown',
						'heading'     => esc_html__( 'Custom Font Style', 'charitywp' ),
						'param_name'  => 'custom_font_style',
						'std'         => 'inherit',
						'value'       => array(
							esc_html__( 'Inherit', 'charitywp' ) => 'inherit',
							esc_html__( 'Initial', 'charitywp' ) => 'initial',
							esc_html__( 'Italic', 'charitywp' )  => 'italic',
							esc_html__( 'Normal', 'charitywp' )  => 'normal',
							esc_html__( 'Oblique', 'charitywp' ) => 'oblique',
						),
						'description' => esc_html__( 'Select Custom Font Style', 'charitywp' ),

					),
				),
				'dependency' => array(
					'element' => 'font_heading',
					'value'   => array( 'custom' )
				),
			),


			array(
				'type'       => 'dropdown',
				'heading'    => esc_html__( 'Text Hover Color', 'charitywp' ),
				'param_name' => 'align',
				'value'      => array(
					esc_html__( 'Center', 'charitywp' ) => 'center',
					esc_html__( 'Left', 'charitywp' )   => 'left',
					esc_html__( 'Right', 'charitywp' )  => 'right',

				),
			),
		);
	}
}

// custom option of widget campaign for siteorigin
add_filter( 'thim_so_custom_option_campaign', 'thim_so_custom_option_campaign' );
if ( ! function_exists( 'thim_so_custom_option_campaign' ) ) {
	function thim_so_custom_option_campaign() {
		return array(
			array(
				'type'       => 'dropdown',
				'heading'    => esc_html__( 'Template', 'charitywp' ),
				'param_name' => 'template',
				'std'        => 'base',
				'value'      => array(
					esc_html__( 'Default', 'charitywp' )          => 'base',
					esc_html__( 'Carousel', 'charitywp' )         => 'carousel',
					esc_html__( 'Simple List', 'charitywp' )      => 'simple',
					esc_html__( 'Simple Style 1', 'charitywp' )   => 'simple1',
					esc_html__( 'Simple Style 2', 'charitywp' )   => 'simple2',
					esc_html__( 'Carousel Style 2', 'charitywp' ) => 'slider',

				),
			),

			array(
				'type'       => 'textfield',
				'heading'    => esc_html__( 'Title', 'charitywp' ),
				'param_name' => 'title',
				'std'        => '',
				'dependency' => array(
					'element' => 'template',
					'value'   => array( 'base', 'carousel', 'simple', 'simple1', 'simple2' )
				),
			),

			array(
				'type'       => 'textfield',
				'heading'    => esc_html__( 'Title ', 'charitywp' ),
				'param_name' => 'slider_title',
				'std'        => esc_html__( "LATEST CAMPAIGNS.", 'charitywp' ),
				'dependency' => array(
					'element' => 'template',
					'value'   => array( 'slider' )
				),
			),

			array(
				'type'       => 'textfield',
				'heading'    => esc_html__( 'Show Line', 'charitywp' ),
				'param_name' => 'slider_sub_title',
				'std'        => esc_html__( "Our Causes.", 'charitywp' ),
				'dependency' => array(
					'element' => 'template',
					'value'   => array( 'slider' )
				),
			),

			array(
				'type'       => 'dropdown',
				'heading'    => esc_html__( 'Show Separator', 'charitywp' ),
				'param_name' => 'line',
				'value'      => array(
					esc_html__( 'Yes', 'charitywp' ) => 'true',
					esc_html__( 'No', 'charitywp' )  => 'false',
				),
				'std'        => 'false',
				'dependency' => array(
					'element' => 'template',
					'value'   => array( 'slider' )
				),

			),

			array(
				'type'        => 'textarea',
				'heading'     => esc_html__( 'Add list', 'charitywp' ),
				'param_name'  => 'content',
				'std'         => esc_html__( "Write a short list, that will describe the title or something informational and useful.", 'charitywp' ),
				"description" => esc_html__( "Provide the list for this box.", 'charitywp' ),
				'dependency'  => array(
					'element' => 'template',
					'value'   => array( 'slider' )
				),
			),

			array(
				'type'       => 'number',
				'heading'    => esc_html__( 'Numbers', 'charitywp' ),
				'param_name' => 'number',
				'std'        => 1,
				'dependency' => array(
					'element' => 'template',
					'value'   => array( 'base', 'carousel', 'simple', 'slider' )
				),
			),

			array(
				'type'       => 'dropdown',
				'heading'    => esc_html__( 'Order by', 'charitywp' ),
				'param_name' => 'orderby',
				'value'      => array(
					esc_html__( 'Popular', 'charitywp' ) => 'popular',
					esc_html__( 'Recent', 'charitywp' )  => 'recent',
					esc_html__( 'Title', 'charitywp' )   => 'title',
					esc_html__( 'Random', 'charitywp' )  => 'random',
				),
			),

			array(
				'type'       => 'dropdown',
				'heading'    => esc_html__( 'Order', 'charitywp' ),
				'param_name' => 'order',
				'value'      => array(
					esc_html__( 'ASC', 'charitywp' )  => 'asc',
					esc_html__( 'DESC', 'charitywp' ) => 'desc',
				),
			),

			array(
				'type'       => 'dropdown',
				'heading'    => esc_html__( 'Add border background for homepage wide template', 'charitywp' ),
				'param_name' => 'border',
				'std'        => 'false',
				'value'      => array(
					esc_html__( 'Yes', 'charitywp' ) => 'true',
					esc_html__( 'No', 'charitywp' )  => 'false',
				),
				'dependency' => array(
					'element' => 'template',
					'value'   => array( 'slider' )
				),
			),
			array(
				'type'       => 'section',
				'heading'    => __( 'Options', 'charitywp' ),
				'param_name' => 'default_option',
				'hide'       => true,
				'params'     => array(
					array(
						'type'       => 'dropdown',
						'heading'    => esc_html__( 'Columns', 'charitywp' ),
						'param_name' => 'columns',
						'std'        => '3',
						'value'      => array(
							esc_html__( '1', 'charitywp' )  => '1',
							esc_html__( '2', 'charitywp' )  => '2',
							esc_html__( '3', 'charitywp' )  => '3',
							esc_html__( '4', 'charitywp' )  => '4',
							esc_html__( '5', 'charitywp' )  => '5',
							esc_html__( '6', 'charitywp' )  => '6',
							esc_html__( '7', 'charitywp' )  => '7',
							esc_html__( '8', 'charitywp' )  => '8',
							esc_html__( '9', 'charitywp' )  => '9',
							esc_html__( '10', 'charitywp' ) => '10',
							esc_html__( '11', 'charitywp' ) => '11',
							esc_html__( '12', 'charitywp' ) => '12',
						),

					),
				),
				'dependency' => array(
					'element' => 'template',
					'value'   => array( 'base' )
				),
			)
		);
	}
}

// custom option of widget events for siteorigin
add_filter( 'thim_so_custom_option_events', 'thim_so_custom_option_events' );
if ( ! function_exists( 'thim_so_custom_option_events' ) ) {
	function thim_so_custom_option_events() {
		return array(
			array(
				'type'       => 'textfield',
				'heading'    => esc_html__( 'Title', 'charitywp' ),
				'param_name' => 'title',
				'std'        => ''
			),

			array(
				'type'       => 'number',
				'heading'    => esc_html__( 'Numbers', 'charitywp' ),
				'param_name' => 'number',
				'std'        => 3
			),

			array(
				'type'       => 'dropdown',
				'heading'    => esc_html__( 'Status', 'charitywp' ),
				'param_name' => 'status',
				'std'        => 'tp-event-happenning',
				'value'      => array(
					esc_html__( 'Happening', 'charitywp' ) => 'tp-event-happenning',
					esc_html__( 'Upcoming', 'charitywp' )  => 'tp-event-upcoming',
					esc_html__( 'Expired', 'charitywp' )   => 'tp-event-expired',
				),
			),

			array(
				'type'       => 'dropdown',
				'heading'    => esc_html__( 'Time Format', 'charitywp' ),
				'param_name' => 'time_format',
				'value'      => array(
					esc_html__( '24H', 'charitywp' ) => '24h',
					esc_html__( '12H', 'charitywp' ) => '12h',
				),
			),

			array(
				'type'       => 'dropdown',
				'heading'    => esc_html__( 'Order by', 'charitywp' ),
				'param_name' => 'orderby',
				'value'      => array(
					esc_html__( 'Recent', 'charitywp' )     => 'recent',
					esc_html__( 'Title', 'charitywp' )      => 'title',
					esc_html__( 'Random', 'charitywp' )     => 'random',
					esc_html__( 'Date Start', 'charitywp' ) => 'tp_event_date_start',
					esc_html__( 'Date End', 'charitywp' )   => 'tp_event_date_end',

				),

			),

			array(
				'type'       => 'dropdown',
				'heading'    => esc_html__( 'Order', 'charitywp' ),
				'param_name' => 'order',
				'value'      => array(
					esc_html__( 'ASC', 'charitywp' )  => 'asc',
					esc_html__( 'DESC', 'charitywp' ) => 'desc',
				),

			),

			array(
				'type'       => 'dropdown',
				'heading'    => esc_html__( 'Template', 'charitywp' ),
				'param_name' => 'template',
				'std'        => 'base',
				'value'      => array(
					esc_html__( 'Default', 'charitywp' )               => 'base',
					esc_html__( 'Style 2', 'charitywp' )               => 'style2',
					esc_html__( 'Style 3 - Simple List', 'charitywp' ) => 'style3',
					esc_html__( 'Style 4 - Slider', 'charitywp' )      => 'style4',
				),

			),

			array(
				'type'       => 'textfield',
				'heading'    => esc_html__( 'Thumbnail size', 'charitywp' ),
				'param_name' => 'thumbnail_size',
				'std'        => '475x276',
				'dependency' => array(
					'element' => 'template',
					'value'   => array( 'style4' )
				),
			),
			array(
				'type'       => 'section',
				'heading'    => __( 'Options', 'charitywp' ),
				'param_name' => 'default_option',
				'hide'       => true,
				'params'     => array(
					array(
						'type'       => 'dropdown',
						'heading'    => esc_html__( 'Columns', 'charitywp' ),
						'param_name' => 'columns',
						'std'        => '2',
						'value'      => array(
							esc_html__( '1', 'charitywp' )  => '1',
							esc_html__( '2', 'charitywp' )  => '2',
							esc_html__( '3', 'charitywp' )  => '3',
							esc_html__( '4', 'charitywp' )  => '4',
							esc_html__( '5', 'charitywp' )  => '5',
							esc_html__( '6', 'charitywp' )  => '6',
							esc_html__( '7', 'charitywp' )  => '7',
							esc_html__( '8', 'charitywp' )  => '8',
							esc_html__( '9', 'charitywp' )  => '9',
							esc_html__( '10', 'charitywp' ) => '10',
							esc_html__( '11', 'charitywp' ) => '11',
							esc_html__( '12', 'charitywp' ) => '12',
						)
					),
				),
				'dependency' => array(
					'element' => 'template',
					'value'   => array( 'style2' )
				),
			),

		);
	}
}