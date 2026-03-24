<?php

function thim_get_all_plugins_require( $plugins ) {
	$plugins = array(
		array(
			'name'        => 'Thim Our Team',
			'slug'        => 'thim-our-team',
			'premium'     => true,
			'required'    => false,
			'icon'        => 'https://plugins.thimpress.com/downloads/images/thim-our-team.png',
			'version'     => '1.3.1',
			'description' => 'A plugin that allows you to show off your team members. By ThimPress.',
		),
		array(
			'name'        => 'Thim Testimonials',
			'slug'        => 'thim-testimonials',
			'premium'     => true,
			'icon'        => 'https://plugins.thimpress.com/downloads/images/thim-testimonials.png',
			'required'    => false,
			'version'     => '1.3.1',
			'description' => 'A plugin that allows you to show off your testimonials. By ThimPress.',
		),
		array(
			'name'        => 'Revolution Slider',
			'slug'        => 'revslider',
			'premium'     => true,
			'required'    => false,
			'icon'        => 'https://plugins.thimpress.com/downloads/images/revslider.png',
			'version'     => '6.2.0',
			'description' => 'Slider Revolution – Premium responsive slider By ThemePunch.',
		),
 		array(
			'name'        => 'Contact Form 7',
			'slug'        => 'contact-form-7',
			'required'    => false,
			'description' => 'Just another contact form plugin. Simple but flexible. By Takayuki Miyoshi.',
		),
		array(
			'name'        => 'MailChimp for WordPress',
			'slug'        => 'mailchimp-for-wp',
			'required'    => false,
			'description' => 'MailChimp for WordPress by ibericode. Adds various highly effective sign-up methods to your site. By ibericode.',
		),
		array(
			'name'        => 'WooCommerce',
			'slug'        => 'woocommerce',
			'required'    => false,
			'description' => 'An e-commerce toolkit that helps you sell anything. Beautifully. By WooThemes.',
		),
		array(
			'name'        => 'Thim Portfolio',
			'slug'        => 'tp-portfolio',
			'premium'     => true,
			'required'    => false,
			'icon'        => 'https://plugins.thimpress.com/downloads/images/thim-portfolio.png',
			'version'     => '1.6',
			'description' => 'A plugin that allows you to show off your portfolio. By ThimPress.',
		),
		array(
			'name'        => 'WP Events Manager',
			'slug'        => 'wp-events-manager',
			'required'    => false,
			'description' => 'WP Events Manager is a powerful Events Manager plugin with all of the most important features of an Event Website.',
		),

		array(
			'name'        => 'WP Events Manager - WooCommerce Payment ',
			'slug'        => 'wp-events-manager-woo-payment',
			'premium'     => true,
			'required'    => false,
			'description' => 'Support paying for a booking with the payment methods provided by Woocommerce',
			'add-on'      => true,
		),
		// array(
		// 	'name'        => 'Instagram Feed',
		// 	'slug'        => 'instagram-feed',
		// 	'required'    => false,
		// 	'description' => 'Display beautifully clean, customizable, and responsive Instagram feeds By Smash Balloon.',
		// 	'add-on'      => true,
		// ),
		array(
			'name'        => 'WordPress Social Sharing Plugin – Sassy Social Share',
			'slug'        => 'sassy-social-share',
			'required'    => false,
			'description' => 'Sassy Social Share enables your website users to share the content over Facebook, Twitter, Google, LinkedIn, Whatsapp, Tumblr, Pinterest, Reddit and over 100 more social sharing and bookmarking services.',
			'add-on'      => true,
		),
		array(
			'name'     => 'FundPress - WordPress Donation Plugin',
			'slug'     => 'fundpress',
			'required' => true,
			//'premium'     => true,
		),
		array(
			'name'     => 'Widget Logic',
			'slug'     => 'widget-logic',
			'required' => false,
		),
		array(
			'name'        => 'Charity WP Demo Data',
			'slug'        => 'charity-wp-demo-data',
			'version'     => '2.0.0',
			'description' => 'Demo data for the theme Charity WP.',
			'premium'     => true
		),
	);
	$demo_imported = get_option( 'thim_importer_demo_installed' ) ? explode( "/", get_option( 'thim_importer_demo_installed' ) )[0] : '';
 	if ( apply_filters( 'thim-importer-demo-so', false ) || $demo_imported == 'demo-so' ) { // support importer with
		$extra_plugin = array(
			array(
				'name'        => 'SiteOrigin Page Builder',
				'slug'        => 'siteorigin-panels',
				'required'    => false,
				'description' => 'A drag and drop, responsive page builder that simplifies building your website. By SiteOrigin.',
			),
			array(
				'name'        => 'SiteOrigin Widgets Bundle',
				'slug'        => 'so-widgets-bundle',
				'required'    => false,
				'description' => 'A collection of all widgets, neatly bundled into a single plugin. It\'s also a framework to code your own widgets on top of.',
				'add-on'      => true,
			),
		);
	}  else {
		$extra_plugin = array(

			array(
				'name'        => 'Elementor Page Builder',
				'slug'        => 'elementor',
				'required'    => false,
				//'version'     => '2.4.5',
				'description' => 'The most advanced frontend drag & drop page builder. Create high-end, pixel perfect websites at record speeds. Any theme, any page, any design.',
			),

			array(
				'name'        => 'Anywhere Elementor',
				'slug'        => 'anywhere-elementor',
				'required'    => false,
				//'version'     => '1.1',
				'description' => 'Allows you to insert elementor pages and library templates anywhere using shortcodes.',
				'add-on'      => true,
			),
		);
	}
	return array_merge( $plugins, $extra_plugin );
}

add_filter( 'thim_core_get_all_plugins_require', 'thim_get_all_plugins_require' );

add_filter( 'thim_core_plugin_icon_install', 'thim_custom_plugin_icon', 10, 2 );
if ( !function_exists( 'thim_custom_plugin_icon' ) ) {
	function thim_custom_plugin_icon( $icon, $plugin ) {
		if ( $plugin->get_slug() == 'anywhere-elementor' ) {
			$icon = 'https://ps.w.org/' . $plugin->get_slug() . '/assets/icon-128x128.jpg';
		}

		return $icon;
	}
}

function thim_envato_item_id() {
	return '15593989';
}

add_filter( 'thim_envato_item_id', 'thim_envato_item_id' );
