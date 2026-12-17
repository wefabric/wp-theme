<?php

use Themosis\Core\Application;

/*
|--------------------------------------------------------------------------
| Bootstrap Theme
|--------------------------------------------------------------------------
|
| We bootstrap the theme. The following code is loading your theme
| configuration files and register theme images sizes, menus, sidebars,
| theme support features and templates.
|
*/
$theme = (Application::getInstance())->loadTheme(__DIR__, 'config');

/*
|--------------------------------------------------------------------------
| Theme i18n | l10n
|--------------------------------------------------------------------------
|
| Registers the "languages" directory for storing the theme translations.
|
| The "THEME_TD" constant is defined during bootstrap and its value is
| set based on the "style.css" [Text Domain] property located into
| the file header.
|
*/
load_theme_textdomain(
    THEME_TD,
    $theme->getPath($theme->getHeader('domain_path'))
);

/*
|--------------------------------------------------------------------------
| Theme assets locations
|--------------------------------------------------------------------------
|
| You can define your theme assets paths and URLs. You can add as many
| locations as you want. The key is your asset directory path and
| the value is its public URL.
|
*/
$theme->assets([
    $theme->getPath('dist') => $theme->getUrl('dist')
]);

/*
|--------------------------------------------------------------------------
| Theme Views
|--------------------------------------------------------------------------
|
| Register theme view paths. By default, the theme is registering
| the "views" directory but you can add as many directories as you want
| from the theme.php configuration file.
|
*/
$theme->views($theme->config('theme.views', []));

/*
|--------------------------------------------------------------------------
| Theme Service Providers
|--------------------------------------------------------------------------
|
| Register theme service providers. You can manage the list of
| services providers through the theme.php configuration file.
|
*/
$theme->providers($theme->config('theme.providers', []));

/*
|--------------------------------------------------------------------------
| Theme includes
|--------------------------------------------------------------------------
|
| Auto includes files by providing one or more paths. By default, we setup
| an "inc" directory within the theme. Use that "inc" directory to extend
| your theme features. Nested files are also included.
|
*/
$theme->includes([
    $theme->getPath('inc')
]);

/*
|--------------------------------------------------------------------------
| Theme Image Sizes
|--------------------------------------------------------------------------
|
| Register theme image sizes. Image sizes are configured in your theme
| images.php configuration file.
|
*/
$theme->images($theme->config('images'));

/*
|--------------------------------------------------------------------------
| Theme Menu Locations
|--------------------------------------------------------------------------
|
| Register theme menu locations. Menu locations are configured in your theme
| menus.php configuration file.
|
*/
$theme->menus($theme->config('menus'));

/**
 * Remove the screen reader text from the pagination.
 */
add_filter('navigation_markup_template', function($template) {
    return '
	<nav class="navigation %1$s" aria-label="%4$s">
		<div class="nav-links">%3$s</div>
	</nav>';
}, 10);

/*
|--------------------------------------------------------------------------
| Theme Sidebars
|--------------------------------------------------------------------------
|
| Register theme sidebars. Sidebars are configured in your theme
| sidebars.php configuration file.
|
*/
$theme->sidebars($theme->config('sidebars'));

/*
|--------------------------------------------------------------------------
| Theme Support
|--------------------------------------------------------------------------
|
| Register theme support. Support features are configured in your theme
| support.php configuration file.
|
*/
$theme->support($theme->config('support', []));

/*
|--------------------------------------------------------------------------
| Theme Templates
|--------------------------------------------------------------------------
|
| Register theme templates. Templates are configured in your theme
| templates.php configuration file.
|
*/
$theme->templates($theme->config('templates', []));

//Woocommerce actions

add_theme_support( 'post-thumbnails' );


//add_action( 'woocommerce_before_shop_loop', function () {
//	$terms = get_terms( 'product_cat', [
//		'parent' => get_queried_object_id(),
//		'exclude' => [
//			'24', //term id of 'uncategorized'
//		],
//	]);
//
//	if ($terms) {
//		echo view('components.slider.grid', [
//			'items' => $terms,
//			'card_type' => 'category',
//			'grid_class' => 'product-cats w-full',
//		])->render();
//
//		echo '<h2 id="products-start" class="text-36 font-head mt-4 lg:mt-0 lg:pt-20 lg:pb-12">Alle producten</h2>';
//	}
//}, 50);

add_filter( 'loop_shop_per_page', function ($number_of_posts) {
	return 12; //products per page
}, 20);
add_filter('loop_shop_columns', function () {
	return 3; //product-columns per page
}, 1); //DOESNT work, see the _product_archive.scss styling for .products as temp fix.

remove_action('woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_product_thumbnail');
add_filter('woocommerce_product_loop_title_classes', function ($class) {
	return $class .' h5 text-black pb-6';
});

// See content-single-product.php # 49
add_action('woocommerce_single_product_summary', function() {
	global $product;
	echo '<span class="h5 pb-2">'. $product->get_attribute('brand') .'</span>';
}, 3);






add_action('woocommerce_single_product_summary', function() {
    global $product;
	echo view('woocommerce.single-product.additional-summary', ['product' => $product])->render();
}, 8);
//add_action('woocommerce_single_product_summary', function() {
//	global $product;
//	echo '<div class="text-xs font-bold pt-2 pb-8">'. wc_price(wc_get_price_excluding_tax($product)) .' excl. BTW</div>';
//}, 11);
remove_action('woocommerce_single_product_summary','woocommerce_template_single_meta', 40);
add_action('woocommerce_single_product_summary', function() {
    global $product;
    echo view('woocommerce.single-product.technical-sheet', ['product' => $product])->render();
}, 20);


add_action('woocommerce_single_product_summary', function() {
    global $product;
    echo view('woocommerce.single-product.quote', ['product' => $product])->render();
}, 60);

add_filter('woocommerce_product_single_add_to_cart_text', function () {
	return 'In winkelwagen';
});

add_filter( 'woocommerce_page_title', function ( $page_title ) {
	$page_title = str_replace('&ldquo;', '"', $page_title);
	$page_title = str_replace('&rdquo;', '"', $page_title);
	return $page_title;
}, 10, 2 ); //Fix quotes on search page title. Would otherwise show the literal strings.

//Move the description tabs from <after the summary> to <after the thumbnails>
// remove_action('woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs');
// add_action( 'woocommerce_before_single_product_summary', 'woocommerce_output_product_data_tabs', 99 );

// Align the 'add to cart' button on the right
add_action('woocommerce_before_add_to_cart_form', function() {
	echo '<div class="flex justify-end">';
});
add_action('woocommerce_after_add_to_cart_form', function() {
	echo '</div>';
});

add_action('woocommerce_before_cart_table', function() {
	echo '<h2 class="cart-title">'. __('Cart', 'woocommerce') .'</h2>';
});
add_action('woocommerce_cart_is_empty', function() {
	echo '<h2 class="cart-title">'. __('Cart', 'woocommerce') .'</h2>';
}, 1);

add_action('woocommerce_before_add_to_cart_button', function() {
	echo '<input type="hidden" name="_token" value="'. csrf_token() .'">';
});

add_filter('woocommerce_dropdown_variation_attribute_options_args',function ( $args)
{
    if(count($args['options']) === 1) { //Check the count of available options in dropdown
        $args['selected'] = $args['options'][0];
    }
    return $args;
},10,1);


add_action('init', function () {
	remove_action('woocommerce_before_main_content', 'woocommerce_breadcrumb', 20, 0);
});
add_filter( 'woocommerce_breadcrumb_defaults', function () {
	return array(
		'delimiter'   => '<span class="breadcrumb-separator">/</span>',
		'wrap_before' => '<nav class="woocommerce-breadcrumb" itemprop="breadcrumb">',
		'wrap_after'  => '</nav>',
		'before'      => '',
		'after'       => '',
		'home'        => _x( 'Home', 'breadcrumb', 'woocommerce' ),
	);
});
add_action('woocommerce_archive_description', function() {
	// woocommerce_breadcrumb();
}, 1);

add_action('woocommerce_before_single_product', function() {
    // echo view('woocommerce.single-product.breadcrumbs')->render();
}, 1);

// add_action('wp', function () {
// 	remove_theme_support( 'wc-product-gallery-zoom' ); //also removes zoom icon on main image.
// }, 99 );

add_filter( 'woocommerce_checkout_fields' , function ( $fields ) {

    unset($fields['billing']['billing_address_2']);
    unset($fields['shipping']['shipping_address_2']);
    return $fields;

//    unset($fields['billing']['billing_first_name']);
//    unset($fields['billing']['billing_last_name']);
//    unset($fields['billing']['billing_company']);
//    unset($fields['billing']['billing_address_1']);
//
//    unset($fields['billing']['billing_city']);
//    unset($fields['billing']['billing_postcode']);
//    unset($fields['billing']['billing_country']);
//    unset($fields['billing']['billing_state']);
//    unset($fields['billing']['billing_phone']);
//    unset($fields['order']['order_comments']);
//    unset($fields['billing']['billing_email']);
//    unset($fields['account']['account_username']);
//    unset($fields['account']['account_password']);
//    unset($fields['account']['account_password-2']);
} );

add_filter( 'woocommerce_reset_variations_link', function ($html){
    return '<a class="reset_variations" href="#">' . esc_html__( 'Selectie wissen', 'woocommerce' ) . '</a>';
});

add_filter( 'woocommerce_ajax_variation_threshold', function() { return 200; } );

add_action('woocommerce_before_cart', function (){
   echo sprintf('<a href="%s" class="no-underline text-sm hover:text-primary mb-4 inline-block"><i class="fa-solid fa-chevron-left pr-2 text-xs"></i> Verder winkelen</a>', get_permalink( wc_get_page_id( 'shop' ) ));
});

// Fix for redirection adding two slashes in front of redirect.
add_action('redirection_url_target', function ($url){
   if(str_starts_with($url, '//')) {
       return str_replace(substr($url, 0, 2), '/', $url);
   }
   return $url;
}, 999);

// Always show sku of product in mail
add_filter( 'woocommerce_email_order_items_args', function ($args){
    $args['show_sku'] = true;
    return $args;
}, 10, 2 );

/**
 * Filter RankMath breadcrumbs for products
 */
add_filter( 'rank_math/frontend/breadcrumb/items', function( $crumbs, $class ) {
	$new_crumbs = [];
	
	// Add Home icon
	$new_crumbs[] = [
		'Home',
		home_url()
	];

	if ( function_exists( 'is_product' ) && is_product() ) {
		// Find the shop page
		$shop_page_id = function_exists( 'wc_get_page_id' ) ? wc_get_page_id( 'shop' ) : 0;
		if ( $shop_page_id > 0 ) {
			$new_crumbs[] = [
				get_the_title( $shop_page_id ),
				get_permalink( $shop_page_id )
			];
		}

		// Add categories
		global $post;
		$terms = get_the_terms( $post->ID, 'product_cat' );
		if ( $terms && ! is_wp_error( $terms ) ) {
			// Get the first category (or primary if RankMath has one set)
			$main_term = $terms[0];
			if ( class_exists( 'RankMath\Post' ) ) {
				$primary_cat = get_post_meta( $post->ID, 'rank_math_primary_product_cat', true );
				if ( $primary_cat ) {
					foreach ( $terms as $term ) {
						if ( $term->term_id == $primary_cat ) {
							$main_term = $term;
							break;
						}
					}
				}
			}

			// Add ancestors if any
			$ancestors = get_ancestors( $main_term->term_id, 'product_cat' );
			if ( ! empty( $ancestors ) ) {
				$ancestors = array_reverse( $ancestors );
				foreach ( $ancestors as $ancestor ) {
					$ancestor_term = get_term( $ancestor, 'product_cat' );
					$new_crumbs[] = [
						$ancestor_term->name,
						get_term_link( $ancestor_term )
					];
				}
			}
			
			$new_crumbs[] = [
				$main_term->name,
				get_term_link( $main_term )
			];
		}

		// Add product title
		$new_crumbs[] = [
			get_the_title( $post->ID ),
			get_permalink( $post->ID )
		];
		
		return $new_crumbs;
	}

	if ( is_tax() ) {
		$queried_object = get_queried_object();
		$taxonomy       = $queried_object ? $queried_object->taxonomy : '';

		// Voeg post type archive toe als tussenstap (bijv. Projecten voor project_categories)
		if ( $taxonomy ) {
			$tax_object   = get_taxonomy( $taxonomy );
			$object_types = $tax_object ? (array) $tax_object->object_type : [];
			foreach ( $object_types as $post_type ) {
				$archive_link = get_post_type_archive_link( $post_type );
				if ( $archive_link ) {
					$pt_object = get_post_type_object( $post_type );
					$new_crumbs[] = [
						$pt_object->labels->name,
						$archive_link,
					];
					break;
				}
			}
		}

		if ( $queried_object ) {
			$ancestors = get_ancestors( $queried_object->term_id, $taxonomy );
			if ( ! empty( $ancestors ) ) {
				$ancestors = array_reverse( $ancestors );
				foreach ( $ancestors as $ancestor_id ) {
					$ancestor_term = get_term( $ancestor_id, $taxonomy );
					$new_crumbs[] = [
						$ancestor_term->name,
						get_term_link( $ancestor_term ),
					];
				}
			}

			$new_crumbs[] = [
				$queried_object->name,
				get_term_link( $queried_object ),
			];
		}

		return $new_crumbs;
	}

	if ( function_exists( 'is_shop' ) && ( is_shop() || ( function_exists( 'is_product_category' ) && is_product_category() ) || ( function_exists( 'is_product_tag' ) && is_product_tag() ) ) ) {
		// Voor shop/archive pagina's
		$shop_page_id = function_exists( 'wc_get_page_id' ) ? wc_get_page_id( 'shop' ) : 0;
		if ( $shop_page_id > 0 ) {
			$new_crumbs[] = [
				get_the_title( $shop_page_id ),
				get_permalink( $shop_page_id )
			];
		}

		if ( ( function_exists( 'is_product_category' ) && is_product_category() ) || ( function_exists( 'is_product_tag' ) && is_product_tag() ) ) {
			$queried_object = get_queried_object();
			if ( $queried_object ) {
				// Voor categorieën: ook ancestors toevoegen
				if ( function_exists( 'is_product_category' ) && is_product_category() ) {
					$ancestors = get_ancestors( $queried_object->term_id, 'product_cat' );
					if ( ! empty( $ancestors ) ) {
						$ancestors = array_reverse( $ancestors );
						foreach ( $ancestors as $ancestor ) {
							$ancestor_term = get_term( $ancestor, 'product_cat' );
							$new_crumbs[] = [
								$ancestor_term->name,
								get_term_link( $ancestor_term )
							];
						}
					}
				}

				$new_crumbs[] = [
					$queried_object->name,
					get_term_link( $queried_object )
				];
			}
		}
		
		return $new_crumbs;
	}

	// Voor andere pagina's (blog, etc), probeer Home icoon te forceren als het er niet is
	// Of gewoon de bestaande crumbs gebruiken maar de eerste (Home) vervangen door icoon
	if ( ! empty( $crumbs ) ) {
		foreach ( $crumbs as $index => $crumb ) {
			$name = is_array( $crumb ) ? ( $crumb[0] ?? '' ) : $crumb;
			if ( $index === 0 && in_array( strtolower( strip_tags( $name ) ), [ 'home' ] ) ) {
				$crumbs[ $index ][0] = 'Home';
				return $crumbs;
			}
		}
		// Als Home niet de eerste is, voegen we hem toe
		return array_merge( [ $new_crumbs[0] ], $crumbs );
	}

	return $new_crumbs;
}, 10, 2);

/**
 * @snippet       Show SKU @ WooCommerce Cart
 * @how-to        Get CustomizeWoo.com FREE
 * @author        Rodolfo Melogli
 * @testedwith    WooCommerce 5
 * @donate $9     https://businessbloomer.com/bloomer-armada/
 */

// First, let's write the function that returns a given product SKU
function renderSku( $product ) {
    if ( ! is_object( $product ) || ! method_exists( $product, 'get_sku' ) ) {
        return '';
    }
    $sku = $product->get_sku();
    if ( ! empty( $sku ) ) {
        return '<span class="inline-block pl-2"> - ' . $sku . '</span>';
    } else {
        return '';
    }
}

// This adds the SKU under cart/checkout item name
add_filter( 'woocommerce_cart_item_name', 'sku_cart_checkout_pages', 9999, 3 );

function sku_cart_checkout_pages( $item_name, $cart_item, $cart_item_key  ) {
    $product = $cart_item['data'];
    $item_name .= renderSku( $product );
    return $item_name;
}

add_filter('woocommerce_product_variation_get_sku', function ($sku){
    preg_match_all('/\.(.*)/m', $sku, $matches, PREG_SET_ORDER, 0);
    if(isset($matches[0], $matches[0][1])) {
        return $matches[0][1];
    }
    return $sku;
});

function hideFlatRateWhenFreeIsAvailable( $rates ) : array
{
    $shipmentRateKey = '';
    $removeOtherShipmentMethod = false;
    foreach ( $rates as $rateId => $rate ) {
        if ( 'free_shipping' === $rate->get_method_id() ) {
            $removeOtherShipmentMethod = true;
            continue;
        }
        if ( 'flat_rate' === $rate->get_method_id() ) {
            $shipmentRateKey = $rateId;
        }

    }

    if(true === $removeOtherShipmentMethod && $shipmentRateKey) {
        unset($rates[$shipmentRateKey]);
    }

    return $rates;
}
add_filter( 'woocommerce_package_rates', 'hideFlatRateWhenFreeIsAvailable', 100 );


//if ( !is_plugin_active( 'woocommerce/woocommerce.php' ) ) {
//    function wc_get_page_id() {
//        return '';
//    }
//}

// Enable the login form by default for unlogged users
add_action( 'woocommerce_before_checkout_form', 'force_checkout_login_for_unlogged_customers', 4 );
function force_checkout_login_for_unlogged_customers() {
    if( ! is_user_logged_in() ) {
        remove_action( 'woocommerce_before_checkout_form', 'woocommerce_checkout_login_form', 10 );
    }
}

remove_action('woocommerce_checkout_order_review', 'woocommerce_checkout_payment', 20 );

add_filter('woocommerce_cart_shipping_method_full_label', function ($label, WC_Shipping_Rate $method){
    if($method->get_method_id() === 'local_pickup' || $method->get_method_id() === 'free_shipping') {
        $label .= '<span class="woocommerce-Price-amount amount"><bdi>Gratis</bdi></span>';
    }

    return $label;
}, 5, 2);

/**
 * Accepts a zone name and returns its threshold for free shipping.
 *
 * @param $zone_name The name of the zone to get the threshold of. Case-sensitive.
 * @return int The threshold corresponding to the zone, if there is any. If there is no such zone, or no free shipping method, null will be returned.
 */
function get_free_shipping_minimum($zone_name = 'Netherlands') {
    if ( ! isset( $zone_name ) || ! class_exists( 'WC_Shipping_Zones' ) ) return null;

    $result = null;
    $zone = null;

    $zones = WC_Shipping_Zones::get_zones();
    foreach ( $zones as $z ) {
        if ( $z['zone_name'] == $zone_name ) {
            $zone = $z;
        }
    }

    if ( $zone ) {
        $shipping_methods_nl = $zone['shipping_methods'];

        $free_shipping_method = null;
        foreach ( $shipping_methods_nl as $method ) {
            if ( $method->id == 'free_shipping' ) {
                $free_shipping_method = $method;
                break;
            }
        }
        if ( $free_shipping_method ) {
            $result = $free_shipping_method->min_amount;
        }
    }

    return $result;
}

// Disable WP rocket comments in files
define ('WP_ROCKET_WHITE_LABEL_FOOTPRINT', false);


/**
 * Set 'with_front' to false for the 'experts' post type.
 */
add_filter( 'register_post_type_args', function( $args, $post_type )
{
    if( 'experts' === $post_type && is_array( $args ) ) {
        $args['rewrite'] = [
            'with_front' => false,
        ];
    }


    return $args;
}, 99, 2 );

add_filter('rank_math/frontend/breadcrumb/html', function ($html){
    return str_replace(['Home', 'home', 'HOME'], '', $html);
});


/** *
 * Allow editing the robots.txt & htaccess data. *
 * @param bool Can edit the robots & htaccess data.
 */
add_filter( 'rank_math/can_edit_file', '__return_true' );

/**
 * Serve /sitemap.xml directly with the Rank Math sitemap index instead of a 301 redirect
 * to /sitemap_index.xml, so crawlers/Search Console that request /sitemap.xml don't hit a redirect.
 * Uses the `request` filter, so no rewrite flush is needed.
 */
add_filter( 'request', function ( $query_vars ) {
    if ( ! class_exists( '\\RankMath\\Sitemap\\Sitemap' ) ) {
        return $query_vars;
    }

    $path = wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH );
    $home = trailingslashit( (string) wp_parse_url( home_url(), PHP_URL_PATH ) );

    if ( untrailingslashit( (string) $path ) === untrailingslashit( $home ) . '/sitemap.xml' ) {
        $query_vars = [ 'sitemap' => 1 ];
    }

    return $query_vars;
} );

/**
 * Disable Rank Math's "Add missing image title" feature.
 * It adds titles like "Home 1", "Home 2" to every image, which show up as a tooltip on hover.
 */
add_filter( 'option_rank-math-options-general', function ( $options ) {
    if ( is_array( $options ) ) {
        $options['add_img_title'] = 'off';
    }

    return $options;
} );

add_action( 'after_setup_theme', function () {
    if ( function_exists( 'rank_math' ) && isset( rank_math()->settings ) ) {
        rank_math()->settings->reset();
    }
} );


// Hide Wordpress version
remove_action('wp_head', 'wp_generator');


function add_excerpt_to_pages() {
    add_post_type_support('page', 'excerpt');
}
add_action('init', 'add_excerpt_to_pages');



// Add custom class to the body_class
function add_sitename_to_body_class( $classes ) {
    $sitename = sanitize_title( get_bloginfo( 'name' ) );
    $classes[] = $sitename;

    return $classes;
}
add_filter( 'body_class', 'add_sitename_to_body_class' );





// Remove WordPress Meta Data

// Remove WordPress version from head
remove_action('wp_head', 'wp_generator');

// Remove WordPress version from RSS feeds
add_filter('the_generator', '__return_empty_string');

function remove_wp_meta_tags() {
    remove_action('wp_head', 'rsd_link'); // Really Simple Discovery link
    remove_action('wp_head', 'wlwmanifest_link'); // Windows Live Writer manifest link
    remove_action('wp_head', 'wp_shortlink_wp_head'); // Shortlink
    remove_action('wp_head', 'rest_output_link_wp_head'); // REST API link
    remove_action('wp_head', 'wp_oembed_add_discovery_links'); // oEmbed links
    remove_action('wp_head', 'wp_oembed_add_host_js'); // oEmbed JavaScript
    remove_action('wp_head', 'adjacent_posts_rel_link_wp_head', 10, 0); // Previous/Next post links
}
add_action('init', 'remove_wp_meta_tags');

function remove_version_from_assets($src) {
    if (strpos($src, 'ver=')) {
        $src = remove_query_arg('ver', $src);
    }
    return $src;
}
add_filter('style_loader_src', 'remove_version_from_assets', 9999);
add_filter('script_loader_src', 'remove_version_from_assets', 9999);


function disable_wp_emojis() {
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('admin_print_styles', 'print_emoji_styles');
    remove_filter('the_content_feed', 'wp_staticize_emoji');
    remove_filter('comment_text_rss', 'wp_staticize_emoji');
    remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
}
add_action('init', 'disable_wp_emojis');

/**
 * Disable RSS Feeds based on ACF setting
 */
function maybe_disable_rss_feeds() {
    if (!function_exists('get_field')) {
        return;
    }
    $rss_feeds_settings = get_field('rss_feeds', 'option');
    if (empty($rss_feeds_settings) || empty($rss_feeds_settings['disable_rss'])) {
        return;
    }

    $disable_rss_callback = function() {
        wp_die( __( 'No feed available, please visit the <a href="'. esc_url( home_url( '/' ) ) .'">homepage</a>!' ) );
    };

    add_action('do_feed', $disable_rss_callback, 1);
    add_action('do_feed_rdf', $disable_rss_callback, 1);
    add_action('do_feed_rss', $disable_rss_callback, 1);
    add_action('do_feed_rss2', $disable_rss_callback, 1);
    add_action('do_feed_atom', $disable_rss_callback, 1);
    add_action('do_feed_rss2_comments', $disable_rss_callback, 1);
    add_action('do_feed_atom_comments', $disable_rss_callback, 1);

    // Remove RSS feed links from header
    remove_action('wp_head', 'feed_links', 2);
    remove_action('wp_head', 'feed_links_extra', 3);
}
add_action('init', 'maybe_disable_rss_feeds');



/**
 * Calculate the estimated reading time of a post by counting words in Gutenberg blocks.
 *
 * @param WP_Post|int $post The post object or post ID.
 * @param int $wordsPerMinute The average reading speed. Default is 238 words per minute.
 *
 * @return int Estimated reading time in minutes.
 */

function getReadingTime(int|WP_Post $post, int $wordsPerMinute = 238): int
{
    // Do not render in WP Json because the content filter has memory leaks in WP admin
    if(str_contains(request()->url(), '/wp-json')) {
        return 0;
    }

    if (is_numeric($post)) {
        $post = get_post($post);
    }

    if (!$post instanceof WP_Post) {
        return 0;
    }

    if(!$post->post_content) {
        return 0;
    }

    $content = apply_filters('the_content', $post->post_content);

    if (empty($content)) {
        return 0;
    }

    $textContent = trim(preg_replace('/\s+/', ' ', wp_strip_all_tags($content)));
    return max(1, ceil(str_word_count($textContent) / $wordsPerMinute));
}


add_filter('acf/load_field/name=cardblock_post_type', 'acf_load_cardblock_post_types');
function acf_load_cardblock_post_types($field) {
    // Haal alle publieke custom post types op (geen ingebouwde zoals post/page)
    $args = [
        'public'   => true,
        '_builtin' => false
    ];
    $post_types = get_post_types($args, 'objects');

    // Voeg optioneel 'post' en 'page' toe als je die ook wil tonen:
    $post_types['post'] = get_post_type_object('post');
    $post_types['page'] = get_post_type_object('page');

    // Reset keuzes
    $field['choices'] = [];

    // Voeg CPT’s toe aan het selectveld
    foreach ($post_types as $post_type) {
        $field['choices'][$post_type->name] = $post_type->labels->singular_name;
    }

    return $field;
}

add_filter('acf/load_field/name=category', 'acf_load_cardblock_categories');
function acf_load_cardblock_categories($field) {
    $field['choices'] = [];

    $post_types = get_post_types(['public' => true], 'objects');

    foreach ($post_types as $post_type_name => $post_type_object) {
        // Sla post types over die we niet willen (optioneel)
        if (in_array($post_type_name, ['attachment', 'revision', 'nav_menu_item', 'custom_css', 'customize_changeset', 'oembed_cache', 'user_request', 'wp_block', 'wp_template', 'wp_template_part', 'wp_navigation'])) {
            continue;
        }

        $taxonomies = get_object_taxonomies($post_type_name, 'objects');
        foreach ($taxonomies as $taxonomy_name => $taxonomy_object) {
            if (!$taxonomy_object->public || !$taxonomy_object->show_ui) {
                continue;
            }

            $terms = get_terms([
                'taxonomy' => $taxonomy_name,
                'hide_empty' => false,
            ]);

            if (!is_wp_error($terms) && !empty($terms)) {
                $group_label = $post_type_object->labels->singular_name . ' - ' . $taxonomy_object->labels->singular_name;
                foreach ($terms as $term) {
                    $field['choices'][$group_label][$term->term_id] = $term->name;
                }
            }
        }
    }

    return $field;
}

/**
 * Change Open Graph type to 'website' for all pages except single news posts
 * and specifically set Open Graph types (like jobPosting).
 */
function force_og_type_website($type) {
    // Behoud 'article' voor individuele nieuwsberichten.
    if (is_singular('post')) {
        return 'article';
    }

    // Als het type al iets anders is dan 'article', dan is dit waarschijnlijk 
    // specifiek ingesteld door Rank Math (zoals 'product' of 'profile') en behouden we dit.
    if ($type !== 'article') {
        return $type;
    }

    // Controleer of de huidige post een specifiek Schema Type heeft ingesteld in Rank Math.
    // Dit is nodig omdat Rank Math's og:type standaard op 'article' staat voor CPT's,
    // zelfs als er een specifiek Schema (zoals JobPosting) is gekoppeld.
    if (is_singular() && class_exists('\RankMath\Helper')) {
        $post_id = get_the_ID();
        $schema_type = \RankMath\Helper::get_default_schema_type($post_id);
        
        if ($schema_type && !in_array(strtolower($schema_type), ['article', 'blogposting', 'newsarticle'], true)) {
            return strtolower($schema_type);
        }

        // Check ook handmatig ingestelde schemas
        if (class_exists('\RankMath\Schema\DB')) {
            $schemas = \RankMath\Schema\DB::get_schemas($post_id);
            if (!empty($schemas)) {
                foreach ($schemas as $schema) {
                    if (isset($schema['@type']) && !in_array(strtolower($schema['@type']), ['article', 'blogposting', 'newsarticle'], true)) {
                        return strtolower($schema['@type']);
                    }
                }
            }
        }
    }

    // Voor alle overige gevallen die Rank Math standaard op 'article' zet (pagina's, CPT's zonder specifiek ingesteld type),
    // forceren we 'website'.
    return 'website';
}
add_filter('rank_math/opengraph/type', 'force_og_type_website', 999);
add_filter('rank_math/opengraph/facebook/type', 'force_og_type_website', 999);
add_filter('rank_math/opengraph/facebook/og_type', 'force_og_type_website', 999);

/**
 * Rank Math laat Organization, WebSite en WebPage weg op een pagina zonder eigen
 * schema: bij pagina's met schema "Uit" en bij CPT's met een standaardtype dat het
 * niet automatisch plaatst (Service, Product). Daar bleef alleen een BreadcrumbList
 * over, zonder te zeggen van welk bedrijf of welke site de pagina is. Ook de
 * @id-verwijzingen van medewerkers en vestigingen naar #organization liepen dan dood.
 */
add_filter('rank_math/schema/add_global_entities', function ($canAdd) {
    return is_singular() ? true : $canAdd;
}, 99);

/**
 * Custom translation file located in htdocs/content/languages
 */

load_theme_textdomain('themosis', WP_CONTENT_DIR . '/languages');

// ── Admin sidebar: Patronen menu-item ─────────────────────────────────────────
add_action('admin_menu', function () {
    add_menu_page(
        'Patronen',
        'Patronen',
        'edit_posts',
        'edit.php?post_type=wp_block',
        '',
        'dashicons-screenoptions',
        19
    );
});

// ── Admin sidebar: sectie-indeling ────────────────────────────────────────────
add_action('admin_menu', function () {
    global $menu;

    // Verwijder alle standaard WordPress-separators
    foreach ($menu as $pos => $item) {
        if (strpos($item[4] ?? '', 'wp-menu-separator') !== false) {
            unset($menu[$pos]);
        }
    }

    // Verzamel en verwijder custom CPTs EERST — vendor-CPTs (bijv. faq via Themosis) krijgen
    // standaard menu_position=20, waardoor WP ze op 21/22/... plaatst. Door ze hier weg te
    // halen vóór de expliciete posities worden gezet, voorkom je dat Pagina's (→22) zo'n
    // CPT overschrijft.
    $uitgesloten = ['page', 'post', 'wp_block', 'wf_layouts', 'acf-field-group'];
    $cpt_items   = [];
    foreach ($menu as $pos => $item) {
        $slug = $item[2] ?? '';
        if (strpos($slug, 'edit.php?post_type=') === 0) {
            $type = substr($slug, strlen('edit.php?post_type='));
            if (!in_array($type, $uitgesloten, true)) {
                $cpt_items[] = $item;
                unset($menu[$pos]);
            }
        }
    }

    // Verplaats Berichten (pos 5) naar Inhoud-sectie (pos 24)
    if (isset($menu[5]) && ($menu[5][2] ?? '') === 'edit.php') {
        $menu[24] = $menu[5];
        unset($menu[5]);
    }

    // Verplaats Pagina's (pos 20) naar pos 22 — maakt pos 20 vrij voor de Inhoud-header
    // (NB: PHP converteert float keys naar int, dus 19.5 zou pos 19 = Patronen overschrijven)
    if (isset($menu[20]) && ($menu[20][2] ?? '') === 'edit.php?post_type=page') {
        $menu[22] = $menu[20];
        unset($menu[20]);
    }

    // Verplaats Weergave (themes.php, standaard pos 60) naar pos 59 — valt onder Beheer
    if (isset($menu[60]) && ($menu[60][2] ?? '') === 'themes.php') {
        $menu[59] = $menu[60];
        unset($menu[60]);
    }

    // Verplaats ACF naar Beheer-sectie (pos 60)
    foreach ($menu as $pos => $item) {
        if (($item[2] ?? '') === 'edit.php?post_type=acf-field-group') {
            $menu[60] = $item;
            unset($menu[$pos]);
            break;
        }
    }

    // Verplaats Rank Math (pos 50) naar Beheer-sectie (pos 61)
    foreach ($menu as $pos => $item) {
        if (($item[2] ?? '') === 'rank-math') {
            $menu[61] = $item;
            unset($menu[$pos]);
            break;
        }
    }

    // Verplaats Activity Log naar Beheer-sectie (pos 62)
    foreach ($menu as $pos => $item) {
        if (($item[2] ?? '') === 'activity-log-page') {
            $menu[62] = $item;
            unset($menu[$pos]);
            break;
        }
    }

    // Sorteer verzamelde CPTs alfabetisch op positie 30+
    usort($cpt_items, fn($a, $b) => strcasecmp($a[0] ?? '', $b[0] ?? ''));
    foreach ($cpt_items as $i => $item) {
        $menu[30 + $i] = $item;
    }

    // Sectie-headers: [label, capability, slug, page_title, css_classes, id, icon]
    $menu[3]  = ['Sjablonen & Media', 'edit_posts',    'wf-section-1', '', 'wf-admin-section-header', 'wf-section-header-1', 'none'];
    $menu[20] = ['Inhoud',            'edit_posts',    'wf-section-2', '', 'wf-admin-section-header', 'wf-section-header-2', 'none'];
    $menu[58] = ['Beheer',            'manage_options','wf-section-3', '', 'wf-admin-section-header', 'wf-section-header-3', 'none'];
}, 999);

// Redirect als iemand per ongeluk op een sectie-header klikt
add_action('admin_init', function () {
    if (isset($_GET['page']) && in_array($_GET['page'], ['wf-section-1', 'wf-section-2', 'wf-section-3'], true)) {
        wp_safe_redirect(admin_url());
        exit;
    }
});

// CSS voor de sectie-headers in de sidebar
add_action('admin_head', function () {
    ?>
    <style>
    #adminmenu li.wp-menu-separator {
        display: none !important;
        height: 0 !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    #adminmenu li.wf-admin-section-header {
        margin-top: 12px;
        margin-bottom: 0px;
        pointer-events: none;
    }
    #adminmenu li.wf-admin-section-header > a {
        padding: 0 12px 0 !important;
        min-height: auto !important;
        pointer-events: none;
        cursor: default;
        background: transparent !important;
    }
    #adminmenu li.wf-admin-section-header .wp-menu-image {
        display: none !important;
    }
    #adminmenu li.wf-admin-section-header .wp-menu-name {
        color: #8c8f94 !important;
        font-size: 10px !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.8px !important;
        padding: 0 !important;
        margin-bottom: 10px;
        line-height: 1.6 !important;
    }
    #adminmenu li.wf-admin-section-header:hover > a {
        background: transparent !important;
    }
    #adminmenu li.wf-admin-section-header .wp-menu-arrow {
        display: none !important;
    }
    </style>
    <?php
});

/**
 * Op sommige sites bevat de losse vacaturepagina zelf geen 'vacatures'-blok
 * (redacteuren gebruiken bijvoorbeeld alleen een header-blok), waardoor er
 * daar nooit JobPosting-schema werd uitgestuurd — enkel op de kaart in het
 * overzicht, wat Google afkeurt. Deze fallback zorgt dat JobPosting altijd
 * op de eigen vacaturepagina staat, los van de gebruikte blokken.
 */
add_action('wp', function () {
    if (!is_singular('vacatures')) {
        return;
    }

    \Theme\Helpers\VacancySchema::register((int) get_the_ID());
});


/**
 * ProfilePage-fallback: de eigen medewerkerspagina bevat vaak geen
 * werknemersblok met die persoon zelf, waardoor er geen ProfilePage-schema
 * werd uitgestuurd. Deze fallback voegt het altijd toe — maar alleen als de
 * pagina indexeerbaar is (zie Theme\Helpers\EmployeeSchema). Sites zonder
 * (of met noindex) medewerkerspagina's merken hier niets van.
 */
add_action('wp', function () {
    if (!is_singular('werknemers')) {
        return;
    }

    \Theme\Helpers\EmployeeSchema::registerProfilePage((int) get_the_ID());
});


/**
 * Nieuwe berichten van een Wefabric-account krijgen automatisch de standaard
 * auteur uit de site-instellingen. Per bericht blijft de auteur aan te passen.
 */
add_filter('wp_insert_post_data', function (array $data, array $postarr, array $unsanitizedPostarr) {
    if ($data['post_type'] !== 'post' || !empty($postarr['ID'])) {
        return $data;
    }

    // Een expliciet meegegeven auteur (import, dupliceren, code) blijft staan.
    if (!empty($unsanitizedPostarr['post_author'])) {
        return $data;
    }

    $currentUser = wp_get_current_user();

    if (!$currentUser->exists() || (int) $data['post_author'] !== $currentUser->ID) {
        return $data;
    }

    if (!\Theme\Helpers\Author::isWefabricUser($currentUser)) {
        return $data;
    }

    $defaultAuthorId = \Theme\Helpers\Author::defaultAuthorId();

    if ($defaultAuthorId) {
        $data['post_author'] = $defaultAuthorId;
    }

    return $data;
}, 10, 3);


/**
 * De werknemerspagina is de auteurspagina: stuur het WordPress-auteursarchief
 * door als de auteur aan een werknemer gekoppeld is. Het archief van een
 * Wefabric-account geeft een 404, zodat de loginnaam niet zichtbaar is.
 */
add_action('template_redirect', function () {
    if (!is_author()) {
        return;
    }

    $authorId = (int) get_queried_object_id();

    if (\Theme\Helpers\Author::isWefabricUserId($authorId)) {
        global $wp_query;

        $wp_query->set_404();
        status_header(404);
        nocache_headers();

        return;
    }

    $employeeUrl = \Theme\Helpers\Author::url($authorId);

    if ($employeeUrl) {
        wp_safe_redirect($employeeUrl, 301);
        exit;
    }
});


/**
 * Geen Wefabric-accounts en doorgestuurde auteursarchieven in de auteurs-sitemap
 * van Rank Math.
 */
add_filter('rank_math/sitemap/author/query', function (array $args) {
    $excludedUserIds = array_filter(
        get_users(['fields' => 'ID']),
        fn ($userId) => \Theme\Helpers\Author::isWefabricUserId((int) $userId) || \Theme\Helpers\Author::url((int) $userId),
    );

    $args['exclude'] = array_unique(array_merge(
        wp_parse_id_list($args['exclude'] ?? []),
        array_map('intval', $excludedUserIds),
    ));

    return $args;
});


/**
 * Gravity Forms laadt de stylesheet van het Orbital-thema als los bestand, ook
 * als dat bestand leeg is. Dat is een overbodige render-blocking request.
 */
add_action('wp_print_styles', function () {
    if (!wp_style_is('gravity_forms_orbital_theme', 'enqueued') || !defined('GF_PLUGIN_DIR_PATH')) {
        return;
    }

    $file = GF_PLUGIN_DIR_PATH . 'assets/css/dist/gravity-forms-orbital-theme.min.css';

    if (is_file($file) && filesize($file) === 0) {
        wp_dequeue_style('gravity_forms_orbital_theme');
    }
}, 100);


/**
 * Laat de auteur in het Rank Math-schema van een bericht naar de werknemer
 * verwijzen, en toon nooit een Wefabric-account als auteur.
 */
add_filter('rank_math/json_ld', function ($data) {
    if (!is_singular('post') || !is_array($data)) {
        return $data;
    }

    return \Theme\Helpers\Author::filterSchema($data, (int) get_post_field('post_author', get_the_ID()));
}, 20);


/**
 * Geen "Geschreven door wefabric" in de Slack/Twitter-labels van Rank Math.
 */
add_filter('rank_math/opengraph/slack_enhanced_data', function ($data) {
    if (!is_singular('post') || !is_array($data)) {
        return $data;
    }

    if (\Theme\Helpers\Author::shouldShow((int) get_post_field('post_author', get_the_ID()))) {
        return $data;
    }

    unset($data[__('Written by', 'seo-by-rank-math')]);

    return $data;
});


/**
 * SEO-audit: Rank Math zet standaard een Article-node op pagina's en de homepage.
 * Dat zijn geen redactionele pagina's; de WebPage-node (add_global_entities) volstaat.
 * Berichten en andere post types blijven ongemoeid.
 */
add_filter('rank_math/json_ld', function ($data) {
    if (!is_array($data) || !(is_page() || is_front_page())) {
        return $data;
    }

    $articleTypes = ['article', 'blogposting', 'newsarticle'];

    foreach ($data as $key => $node) {
        $type = is_array($node) ? ($node['@type'] ?? null) : null;
        $types = array_map('strtolower', array_map('strval', (array) $type));

        if ($types && array_intersect($types, $articleTypes)) {
            unset($data[$key]);
        }
    }

    return $data;
}, 30);

/**
 * SEO-audit: het logo in het Organization-schema wees naar een dev/staging-domein
 * (bijv. klant.wefabric.nl). Herschrijf zo'n host naar het live domein.
 */
add_filter('rank_math/json_ld', function ($data) {
    if (!is_array($data)) {
        return $data;
    }

    $siteHost = wp_parse_url(home_url(), PHP_URL_HOST);

    if (!$siteHost || str_ends_with($siteHost, '.wefabric.nl')) {
        return $data;
    }

    $fix = static function ($value) use (&$fix, $siteHost) {
        if (is_array($value)) {
            return array_map($fix, $value);
        }

        if (is_string($value) && preg_match('~^(https?://)[a-z0-9-]+\.wefabric\.nl(?=[/?#]|$)~i', $value)) {
            return preg_replace('~^(https?://)[a-z0-9-]+\.wefabric\.nl~i', '${1}' . $siteHost, $value);
        }

        return $value;
    };

    return $fix($data);
}, 40);

/**
 * SEO-audit: hoofdletter-URL's (/NIEUWS/) gaven 200 in plaats van een 301 naar de
 * kleine-letter variant.
 */
add_action('template_redirect', function () {
    if (is_admin() || is_404() || !in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true)) {
        return;
    }

    $uri = $_SERVER['REQUEST_URI'] ?? '';
    $path = (string) wp_parse_url($uri, PHP_URL_PATH);

    if ($path === '' || $path === strtolower($path) || preg_match('~/(cms|content|wp-json)(/|$)~i', $path)) {
        return;
    }

    $query = wp_parse_url($uri, PHP_URL_QUERY);
    wp_safe_redirect(home_url(strtolower($path)) . ($query ? '?' . $query : ''), 301);
    exit;
}, 1);
