<?php
if ( is_admin() ) {
	/*
	   * prefix of meta keys, optional
	   */
	$prefix = 'thim_';
	/*
	   * configure your meta box
	   */
	$config = array(
		'id'             => 'category_meta_box',
		// meta box id, unique per meta box
		'title'          =>  esc_html__('Category Meta Box','charitywp' ),
		// meta box title
		'pages'          => array( 'category','dn_campaign_cat' ),
		// taxonomy name, accept categories, post_tag and custom taxonomies
		'context'        => 'normal',
		// where the meta box appear: normal (default), advanced, side; optional
		'fields'         => array(),
		// list of meta fields (can be added by field arrays)
		'local_images'   => false,
		// Use local or hosted images (meta box images for add/remove)
		'use_with_theme' => get_template_directory_uri() . '/inc/libs/Tax-meta-class'
		//change path if used with theme set to true, false for a plugin or anything else for a custom path(default false).
	);

	$my_meta          = new Tax_Meta_Class( $config );
	$taxonomy = ! empty( $_REQUEST['taxonomy'] ) ? $_REQUEST['taxonomy'] : 'category';
	if ( $taxonomy == 'dn_campaign_cat' ) {
		$my_meta->addText( 'campaign_cat_icon', array( 'name' => __( 'Enter Class Icon ', 'charitywp' ),'desc' => esc_html__( 'Support with Line Awesome : https://icons8.com/line-awesome', 'charitywp' ) ) );
		$my_meta->addColor( 'campaign_cat_icon_color', array( 'name' => esc_html__( 'Color Icon', 'charitywp' ) ) );
		$my_meta->addColor( 'bg_campaign_cat_icon_color', array( 'name' => esc_html__( 'Background Color Icon', 'charitywp' ) ) );
	}
	$my_meta->Finish();
}
