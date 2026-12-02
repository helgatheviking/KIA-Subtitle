<?php
/**
 * WooCommerce compatibility.
 *
 * Shows the subtitle on classic WooCommerce templates (single product, shop loops, the shop page)
 * and next to product names in the cart, checkout, orders and emails.
 *
 * Replaces the separate "KIA Subtitle + WooCommerce Bridge" plugin.
 *
 * @since 4.2.0
 * @package KIA_Subtitle
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * KIA_Subtitle_WooCommerce class.
 */
class KIA_Subtitle_WooCommerce {

	/**
	 * Whether the order items currently being rendered are for a plain text email.
	 *
	 * @var bool
	 */
	protected static $plain_text_email = false;

	/**
	 * Attach hooks.
	 */
	public static function init() {

		// Template hooks are added on `init` because `wp_is_block_theme()` needs the theme to be set up.
		add_action( 'init', array( __CLASS__, 'add_template_hooks' ) );

		add_filter( 'woocommerce_cart_item_name', array( __CLASS__, 'cart_item_name' ), 10, 2 );
		add_filter( 'woocommerce_order_item_name', array( __CLASS__, 'order_item_name' ), 10, 2 );
		add_action( 'woocommerce_email_before_order_table', array( __CLASS__, 'start_email_order_table' ), 10, 3 );
		add_action( 'woocommerce_email_after_order_table', array( __CLASS__, 'end_email_order_table' ) );

		// The separate bridge plugin is no longer needed.
		if ( function_exists( 'kia_add_subtitle_to_single_product' ) ) {
			self::remove_bridge_hooks();
			add_action( 'admin_notices', array( __CLASS__, 'bridge_notice' ) );
			add_action( 'network_admin_notices', array( __CLASS__, 'bridge_notice' ) );
		}
	}

	/**
	 * Remove the hooks of the KIA Subtitle + WooCommerce Bridge plugin so subtitles are not printed twice.
	 *
	 * The bridge adds its hooks when its file loads, before `plugins_loaded`, so they can be removed here.
	 */
	protected static function remove_bridge_hooks() {
		remove_action( 'woocommerce_single_product_summary', 'kia_add_subtitle_to_single_product', 7 );
		remove_action( 'woocommerce_shop_loop_item_title', 'kia_add_subtitle_to_loop_product', 20 );
		remove_action( 'woocommerce_archive_description', 'kia_add_subtitle_to_shop' );
		remove_filter( 'woocommerce_cart_item_name', 'kia_add_subtitle_to_cart_product', 10 );
		remove_filter( 'woocommerce_order_item_name', 'kia_add_subtitle_to_order_product', 10 );
	}

	/**
	 * Ask admins to deactivate the bridge plugin.
	 *
	 * The bridge is not deactivated automatically: changing another plugin's state without the admin
	 * asking would be surprising, and with its hooks removed it does nothing.
	 */
	public static function bridge_notice() {

		try {
			$file = ( new ReflectionFunction( 'kia_add_subtitle_to_single_product' ) )->getFileName();
		} catch ( ReflectionException $e ) {
			return;
		}

		$plugin = plugin_basename( $file );

		if ( ! function_exists( 'is_plugin_active_for_network' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}

		$network = is_multisite() && is_plugin_active_for_network( $plugin );

		// Network-activated plugins can only be deactivated from the network admin, and vice versa.
		if ( $network !== is_network_admin() ) {
			return;
		}

		if ( ! current_user_can( $network ? 'manage_network_plugins' : 'deactivate_plugin', $plugin ) ) {
			return;
		}

		$url = wp_nonce_url(
			( $network ? network_admin_url( 'plugins.php' ) : admin_url( 'plugins.php' ) ) . '?action=deactivate&plugin=' . rawurlencode( $plugin ),
			'deactivate-plugin_' . $plugin
		);

		printf(
			'<div class="notice notice-warning"><p>%1$s</p><p><a class="button button-primary" href="%2$s">%3$s</a></p></div>',
			esc_html__( 'KIA Subtitle now includes WooCommerce support. The KIA Subtitle + WooCommerce Bridge plugin is deprecated and no longer does anything, so you can deactivate and delete it.', 'kia-subtitle' ),
			esc_url( $url ),
			esc_html__( 'Deactivate KIA Subtitle + WooCommerce Bridge', 'kia-subtitle' )
		);
	}

	/**
	 * Add the subtitle to the single product summary, shop loops and the shop page.
	 *
	 * Off by default on block themes: WooCommerce fires these hooks around blocks in block templates too,
	 * which would print a second subtitle wherever the Subtitle block is used.
	 */
	public static function add_template_hooks() {

		/**
		 * `kia_subtitle_woocommerce_template_hooks` filter.
		 *
		 * @since 4.2.0
		 *
		 * @param bool $enabled Default true for classic themes, false for block themes.
		 */
		if ( ! apply_filters( 'kia_subtitle_woocommerce_template_hooks', ! wp_is_block_theme() ) ) {
			return;
		}

		add_action( 'woocommerce_single_product_summary', array( __CLASS__, 'single_product' ), 7 );
		add_action( 'woocommerce_shop_loop_item_title', array( __CLASS__, 'loop_product' ), 20 );
		add_action( 'woocommerce_archive_description', array( __CLASS__, 'shop_page' ) );
	}

	/**
	 * Single product summary.
	 */
	public static function single_product() {
		self::output( get_the_ID(), '<h2 class="subtitle">', '</h2>' );
	}

	/**
	 * Product in a shop loop.
	 */
	public static function loop_product() {
		self::output( get_the_ID(), '<h4 class="subtitle">', '</h4>' );
	}

	/**
	 * Subtitle of the shop page on the shop archive.
	 */
	public static function shop_page() {
		if ( is_shop() ) {
			self::output( wc_get_page_id( 'shop' ), '<h2 class="subtitle">', '</h2>' );
		}
	}

	/**
	 * Cart item name.
	 *
	 * @param string $name      Product name.
	 * @param array  $cart_item Cart item data.
	 * @return string
	 */
	public static function cart_item_name( $name, $cart_item ) {
		/**
		 * `kia_subtitle_woocommerce_show_in_cart` filter.
		 *
		 * Show the subtitle after product names in the classic cart, mini-cart and checkout templates.
		 *
		 * @since 4.2.0
		 *
		 * @param bool  $show      Default true.
		 * @param array $cart_item Cart item data.
		 */
		if ( ! empty( $cart_item['product_id'] ) && apply_filters( 'kia_subtitle_woocommerce_show_in_cart', true, $cart_item ) ) {
			$name .= self::get_inline( $cart_item['product_id'] );
		}
		return $name;
	}

	/**
	 * Order item name.
	 *
	 * @param string        $name Product name.
	 * @param WC_Order_Item $item Order item.
	 * @return string
	 */
	public static function order_item_name( $name, $item ) {
		if ( ! is_callable( array( $item, 'get_product_id' ) ) || ! $item->get_product_id() ) {
			return $name;
		}

		/**
		 * `kia_subtitle_woocommerce_show_in_orders` filter.
		 *
		 * Show the subtitle after product names in order details, the order confirmation block and emails.
		 *
		 * @since 4.2.0
		 *
		 * @param bool          $show Default true.
		 * @param WC_Order_Item $item Order item.
		 */
		if ( ! apply_filters( 'kia_subtitle_woocommerce_show_in_orders', true, $item ) ) {
			return $name;
		}

		if ( self::$plain_text_email ) {
			$subtitle = wp_strip_all_tags( (string) get_the_subtitle( $item->get_product_id() ) );
			return '' !== $subtitle ? $name . ' - ' . $subtitle : $name;
		}

		return $name . self::get_inline( $item->get_product_id() );
	}

	/**
	 * Note whether the email's order table is plain text.
	 *
	 * @param WC_Order $order         Order.
	 * @param bool     $sent_to_admin Sent to admin.
	 * @param bool     $plain_text    Plain text email.
	 */
	public static function start_email_order_table( $order, $sent_to_admin = false, $plain_text = false ) {
		self::$plain_text_email = (bool) $plain_text;
	}

	/**
	 * Reset after the email's order table.
	 */
	public static function end_email_order_table() {
		self::$plain_text_email = false;
	}

	/**
	 * Print a product's subtitle.
	 *
	 * @param int    $post_id Post ID.
	 * @param string $before  Opening markup.
	 * @param string $after   Closing markup.
	 */
	protected static function output( $post_id, $before, $after ) {
		$subtitle = (string) get_the_subtitle( $post_id );
		if ( '' !== $subtitle ) {
			echo $before . wp_kses_post( $subtitle ) . $after; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
	}

	/**
	 * Subtitle markup to append to a product name.
	 *
	 * @param int $post_id Post ID.
	 * @return string
	 */
	protected static function get_inline( $post_id ) {
		$subtitle = (string) get_the_subtitle( $post_id );
		return '' !== $subtitle ? '<br/><span class="subtitle">' . wp_kses_post( $subtitle ) . '</span>' : '';
	}
}
