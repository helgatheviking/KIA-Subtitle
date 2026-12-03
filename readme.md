# KIA Subtitle #
**Contributors:** [helgatheviking](https://profiles.wordpress.org/helgatheviking/)  
**Donate link:** https://www.paypal.me/kathyisawesome  
**Tags:** subtitle, simple  
**Requires at least:** 6.3  
**Requires PHP:** 7.4  
**Tested up to:** 7.1  
**Stable tag:** 4.2.0  
**License:** GPLv3 or later  
**License URI:** http://www.gnu.org/licenses/gpl-3.0.html  

This is a developmental repo. Clone this repo and run `npm install && npm run release`  
OR  
[Download latest release](https://github.com/helgatheviking/KIA-Subtitle/releases/latest)

The KIA Subtitle plugin allows you to add a subtitle to your posts.

## Description ##

KIA subtitle allows you to add a subtitle to your posts and retrieve it in the loop in the same manner as the post title. Use the Subtitle block, or the `the_subtitle()` and `get_the_subtitle()` template tags.

It adds an input field right under the title field of posts, pages and any custom post type.  It also adds a subtitle column to the edit screen and to quick edit.

WooCommerce products are supported out of the box.

You can also use the Subtitle block or the shortcode `[the-subtitle]` to display it within the post content.

## Installation ##

1. Upload the `kia-subtitle` folder to the `/wp-content/plugins/` directory
1. Activate the plugin through the 'Plugins' menu in WordPress
1. *For Block Themes:* Add the subtitle block to your template in the Site Editor
1. *For Classic Themes:* Add the `the_subtitle()` tag to your theme

## Site Editor ##

The plugin provides a Subtitle block in the editor. In the post editor, this doesn't make a lot of sense, but mimics the core Title block. The ideal use case for the Subtitle block is when editing your theme.

1. Click Edit Site in the WordPress toolbar
1. Select the template you wish to edit, commonly this might be called Single Post, or Singular.
1. Insert the Subtitle block where needed, commonly right after the Title block.

## Template Tags ##

In general, this plugin does _not_ attempt to output the subtitle. With an infinite number of themes, it is not possible for us to support that. The onus is on the user to customize their theme accordingly. The plugin provides two template tags that can be used to customize your theme as desired.

The only place this plugin outputs the subtitle automatically is WooCommerce's classic (PHP) templates: the single product page, shop loops and shop page on classic themes, the classic cart and checkout, and product names in orders and emails. It does not add the subtitle to WooCommerce blocks, such as the Product Collection, Single Product, Cart or Checkout blocks. In block templates, add the Subtitle block yourself via the Site Editor. 

If your theme or custom code already shows the subtitle in the classic templates, you can turn this off with the filters described under WooCommerce support below, for example `add_filter( 'kia_subtitle_woocommerce_template_hooks', '__return_false' );`.

### the_subtitle() ###

Displays or retrieves the current post subtitle with optional markup.

`the_subtitle( string $before = '', string $after = '', bool $display = true ): void|string`

*Parameters*

* `$before` (string) Optional. Markup to prepend to the subtitle. Default `''`.
* `$after` (string) Optional. Markup to append to the subtitle. Default `''`.
* `$display` (bool) Optional. Whether to echo or return the subtitle. Default `true` (echo).

Example usage:

`if ( function_exists( 'the_subtitle' ) ) the_subtitle( '<h2 class="subtitle">', '</h2>' );`

### get_the_subtitle() ###

Retrieves the post subtitle.

`get_the_subtitle( int|WP_Post $post = 0 ): string`

*Parameters*

* `$post` (int|WP_Post) Optional. Post ID or WP_Post object. Default is the global `$post`.

### WooCommerce support ###

WooCommerce support is built in. The separate KIA Subtitle + WooCommerce Bridge plugin is no longer needed and can be deactivated and deleted.

With a block theme, add the Subtitle block to your product templates in the Site Editor, for example after the Product Title in the Single Product template or inside the Product Collection.

With a classic theme, the subtitle is shown automatically on the single product page, in shop loops, and on the shop page, using WooCommerce's default template hooks. Themes that replace those hooks (such as Ocean WP) may need custom code.

In both cases the subtitle is also shown after the product name in the cart, checkout, orders and emails.

You can switch these off with filters:

* `kia_subtitle_woocommerce_template_hooks` - return `false` to stop the subtitle being added to the single product page, shop loops and shop page.
* `kia_subtitle_woocommerce_show_in_cart` - return `false` to hide it in the cart and checkout.
* `kia_subtitle_woocommerce_show_in_orders` - return `false` to hide it in orders and emails.


### WPML Ready ###

KIA Subtitle has been tested by WPML and will allow you to translate the subtitle on multilingual sites.

### Support ###

Support is handled in the [WordPress forums](http://wordpress.org/support/plugin/kia-subtitle). Please note that support is limited and does not cover any custom implementation of the plugin.

Please report any bugs, errors, warnings, code problems to [Github](https://github.com/helgatheviking/KIA-Subtitle/issues)

## Screenshots ##

1. This is what the input will look like in the Block Editor.
1. Insert a subtitle block into your block theme's template, such as the Singular template for displaying Posts.
1. This is what the input will look like in the Classic Editor.

## Frequently Asked Questions ##

### How do I display the subtitle in my theme? ###

The intended way is with the `the_subtitle()` template tag as follows:

	if ( function_exists( 'the_subtitle' ) ) the_subtitle();


You can wrap the string in some markup using the *$before* and *$after* parameters.

	if ( function_exists( 'the_subtitle' ) ) the_subtitle( '<h2 class="subtitle">', '</h2>' );


As an absolute worst case fallback you could also add the following snippet to your functions.php in order to prepend the subtitle to the content. 

	/**
	 * Prepend the subtitle to the post content. 
	 *
	 * @param string $content The post content
	 * @return string
	 */
	function kia_prepend_subtitle_to_content( $content ) {
		if ( ! is_admin() ) {
	
			$subtitle = function_exists( 'get_the_subtitle' ) ? get_the_subtitle() : '';
	
			if ( ! empty( $subtitle ) ) {
				$content = '<h2 class="subtitle">' . wp_kses_post( $subtitle ) . '</h2>' . $content;
			}
		}
		return $content;
	}
	add_filter( 'the_content', 'kia_prepend_subtitle_to_content' );


You could also filter `the_title`, but it would have to be part of the post title's markup and could not have its own markup as nesting header elements is invalid HTML markup.

	/**
	 * Append the subtitle to the title. 
	 *
	 * @param string $title The post title
	 * @return string
	 */
	function kia_append_subtitle_to_title( $title ) {
		if ( ! is_admin() ) {
			$subtitle = function_exists( 'get_the_subtitle' ) ? get_the_subtitle() : '';
	
			if ( ! empty( $subtitle ) ) {
				$title .= ' &mdash; ' . wp_kses_post( $subtitle );
			}
		}
		return $title;
	}
	add_filter( 'the_title', 'kia_append_subtitle_to_title' );


### Where do I add this code? ###

Unfortunately, I cannot tell you *exactly* what file to place the above code in because 1. I don't know where you want to display the subtitle and 2. every theme's structure is different.

However, in general, `the_subtitle()` is a template tag so you will want to put it in a template file.  Probably, you are looking for the file that contains your post loop.  For most themes it's *single.php* ( or *page.php* for pages ), but for many it could also be *content.php*.  Assuming you want the subtitle to display directly after your main title, you'd place the above code after:


	<h1 class="entry-title"><?php the_title(); ?></h1>


As an *example* if you wanted to display the subtitle on standard single posts, in the Twenty Twenty theme you'd create a copy of the entry-header.php template in your child theme and modify it as shown in this [gist](https://gist.github.com/helgatheviking/6754a8a381ace9aef325ca3f7b4128c1)

### How do I style the subtitle? ###

If you have wrapped the subtitle in an H2 tag with the class of subtitle like in the gist above, you can then style it any way you'd like.

	.subtitle { color: pink; }


### Can I display the subtitle for my WooCommerce products? ###

Yes! WooCommerce support is built in since version 4.2.0, so the old bridge plugin is no longer needed. See the WooCommerce support section in the description.

### Why do I see the subtitle twice on my WooCommerce products? ###

Since version 4.2.0, KIA Subtitle adds the subtitle to WooCommerce's default template hooks on classic themes. If you already show the subtitle another way, you'll get it twice. Common causes are:

* Custom code in your theme's `functions.php` or a code snippets plugin, such as code copied from the old KIA Subtitle + WooCommerce Bridge plugin.
* A theme (such as Ocean WP) or page builder that outputs the subtitle through its own WooCommerce hooks or templates.

You can remove that custom code, or keep it and switch off KIA Subtitle's built-in output by adding this to your `functions.php`:

	add_filter( 'kia_subtitle_woocommerce_template_hooks', '__return_false' );


That covers the single product page, shop loops and shop page. If the subtitle is also doubled in the cart, checkout, orders or emails, add these too:

	add_filter( 'kia_subtitle_woocommerce_show_in_cart', '__return_false' );
	add_filter( 'kia_subtitle_woocommerce_show_in_orders', '__return_false' );


### Can I add the subtitle to the page title tag? ###

	function kia_add_subtitle_to_document_title( $parts ) {
		if ( is_singular() && function_exists( 'get_the_subtitle' ) ) {
			$subtitle = get_the_subtitle();
			if ( $subtitle ) {
				$parts['title'] .= ' - ' . wp_strip_all_tags( $subtitle );
			}
		}
		return $parts;
	}
	add_filter( 'document_title_parts', 'kia_add_subtitle_to_document_title' );


### Is this translation ready? ###

WPML supports KIA Subtitle!

## Changelog ##

### 4.2.0 ###
* Important: Requires PHP 7.4
* New: WooCommerce support, merged from the KIA Subtitle + WooCommerce Bridge plugin. Shows the subtitle on the single product page, in shop loops and on the shop page with classic themes, and after product names in the cart, checkout, orders and emails. Use the `kia_subtitle_woocommerce_template_hooks`, `kia_subtitle_woocommerce_show_in_cart` and `kia_subtitle_woocommerce_show_in_orders` filters to switch parts off.
* Deprecated: The KIA Subtitle + WooCommerce Bridge plugin. When it is active, its hooks are removed so subtitles are not shown twice, and admins are asked to deactivate it.
* New: `kia_subtitle_post_context_blocks` filter to list blocks that display a specific post to their inner blocks, like a query loop.
* Fix: Typing in the subtitle field had no effect when editing a page in the site editor.
* Fix: On the WooCommerce shop archive, the Subtitle block shows the shop page's subtitle instead of the first product's. The same applies to the posts page.
* Fix: Outside a query loop, the Subtitle block no longer shows the first post's subtitle on archives, search results, or a front page that lists the latest posts.
* Fix: The Subtitle admin column shows the subtitle of the correct post, escaped.
* Fix: `KIA_Subtitle::is_wp_gte()` compared against a fixed version instead of the one passed in.
* Update: Use `PluginDocumentSettingPanel` from `@wordpress/editor`, where it moved in WordPress 6.6.

### 4.1.0 ###
* Important: Requires WordPress 6.3
* New: Edit the subtitle directly beneath the post title in the block editor. The sidebar panel is used as a fallback when the title area is not available.
* New: Subtitle block can be displayed as a paragraph instead of a heading.
* Update: In the editor, make it clearer when a post has no subtitle and nothing will be displayed.
* Fix: Load the correct asset file for the block editor script so its dependencies and version are registered properly.
* Update: Tested up to WordPress 7.1.

### 4.0.2 ###
* Fix: Escape the before and after attributes using wp_kses_post() in the shortcode() method before passing them to the_subtitle().

### 4.0.1 ###
* Fix: Fix script errors when using site editor, by preventing the sidebar panel from rendering if NOT editing a post.

### 4.0.0 ###
* Important: Requires WordPress 6.1
* New: Subtitle block
* New: Introduce `kia_subtitle_sanitize_subtitle` for adding your own custom sanitization rules.

### 3.0.3 ###
* Fix: Check subtitle is set before updating.

### 3.0.2 ###
* Fix: Do not load Gutenberg assets if CPT does not support 'custom-fields'. Replace with fallback metabox.

### 3.0.1 ###
* Fix: Remove the duplicate metabox for post types using Classic Editor.

### 3.0.0 ###
* Add subtitle as a panel in the Gutenberg editor

### 2.0.0 ###
* Add subtitle as a metabox that is compatible with Gutenberg editor

### 1.6.8 ###
* Add width to column for WooCommerce products

### 1.6.7 ###
* Update donation link
* Update required and tested against versions
* Fix column location for WooCommerce products
* Minify admin script

### 1.6.6 ###
* Insert subtitle after title, or at end if subtitle does not exist

### 1.6.5 ###
* Add wpml-config.xml for compatibility with WPML

### 1.6.4 ###
* Add link to plugin settings
* testing against WP4.4

### 1.6.3 ###
* fix docblock

### 1.6.2 ###
* save subtitles on attachments. Apparently attachments don't fire save_post hook

### 1.6.1 ###
* resolve PHP warnings in strict-standards mode

### 1.6 ###
* switch to KIA_Subtitle() instance versus global variable

### 1.5.4 ###
* restored accidentally deleted script for quick edit

### 1.5.4 ###
* remove unneeded script code now that input is using 'placeholder'
* remove tabindex on input (wasn't doing anything anyway)
* add script to tab from title to subtitle, to content. props @Giuseppe Mazzapica
* add readme.md

### 1.5.3 ###
* verify WP3.8 compatibility
* remove backcompat on edit_form_after_title hook
* better docbloc

### 1.5.2 ###
* Move changelog back to readme.txt #facepalm

### 1.5.1 ###
* Switch sanitization to less restrictive sanitize_post_field, which matches how the main post title is sanitized by WordPress
* Move changelog to separate file

### 1.5 ###
* Switch options to "check to enable" instead of "check to disable" (all post types are enabled by default)
* Include upgrade routine to switch any old options to new format
* Update FAQ with example for Twenty Twelve

### 1.4.3 ###
* Adjust $args for get_post_types()
* Fix buggy conditional logic for users with no post types excluded

### 1.4.2 ###
* Adjust $args for get_post_types()
* switch 'kia_subtitle_post_types' filter to 'kia_subtitle_post_type_args'

### 1.4.1 ###
* Adjust $args for get_post_types()
* add 'kia_subtitle_post_types' filter to plugin's options

### 1.4 ###
* Add ability to exclude subtitle from certain post types

### 1.3.4 ###
* Add filter `the_subtitle` to allow subtitle content to be modified

### 1.3.3 ###
* Fix Notice: Undefined property
* Clean up enqueue scripts

### 1.3.2 ###
* Fix for back-compatibility

### 1.3.1 ###
* Add example code to FAQ

### 1.3 ###
* Better escaping of HTML attributes thanks to @nealpoole
* Take advantage of new action hook in WP 3.5

### 1.2 ###
* Mimic the_title(), so the_subtitle() now accepts before, after and echo parameters:
	`the_subtitle( $before = '', $after = '', $echo = true )`

### 1.1.2 ###
* Fixed quick edit refresh ( second click on quick edit for same item and the value still reflected the original )

### 1.1.1 ###
* Fix ability to remove subtitle

### 1.1 ###
* Add column to edit.php screen
* Add subtitle to quick edit
* Load script on edit.php screen again

### 1.0.2 ###
* update donate link

### 1.0.1 ###
* Don't load script on edit.php screen

### 1.0 ###
* Initial release.
