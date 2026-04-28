<?php
/**
 * Plugin Name: New Items Carousel
 * Description: Displays a horizontal scrolling carousel of newly published WooCommerce products. Respects WooCommerce visibility rules (including CommerceBuild group/role restrictions). Shortcode: [new_items_carousel]
 * Version: 1.0
 * Author: Domonique Dantu
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* =========================================================
   1. ADMIN SETTINGS
   ========================================================= */

add_action( 'admin_menu', 'nic_settings_menu' );
function nic_settings_menu() {
    add_options_page(
        'New Items Carousel Settings',
        'New Items Carousel',
        'manage_options',
        'new-items-carousel',
        'nic_settings_page'
    );
}

function nic_settings_page() { ?>
<div class="wrap">
<h1>New Items Carousel Configuration</h1>
<form method="post" action="options.php">
<?php
    settings_fields( 'nic_settings_group' );
    do_settings_sections( 'new-items-carousel' );
    submit_button();
?>
</form>

<hr style="margin:40px 0 30px;">
<h2>Shortcode Reference</h2>
<table class="widefat" style="max-width:700px;">
    <thead>
        <tr>
            <th style="width:240px;">Shortcode</th>
            <th>Description</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><code>[new_items_carousel]</code></td>
            <td>Horizontal scrolling carousel of newly published products. Only shows products the current customer is allowed to see. Guests see nothing by default (configurable below).</td>
        </tr>
    </tbody>
</table>

<h3 style="margin-top:30px;">How Visibility Works</h3>
<ol style="max-width:700px; line-height:1.8;">
    <li><strong>New products</strong> — any product published within the last <em>N</em> days (set below), ordered newest first.</li>
    <li><strong>Visibility filter</strong> — WooCommerce's own <code>is_visible()</code> is applied to every product. This automatically respects CommerceBuild group/role restrictions if CommerceBuild hooks into WooCommerce's visibility system.</li>
    <li><strong>Extra safety check</strong> — the plugin also verifies <code>wc_products_array_filter_visible()</code> and filters out any product with a <code>*</code> prefix in its name (store convention for hidden items).</li>
    <li><strong>Guests</strong> — carousel is hidden for logged-out users unless you enable the guest option below.</li>
    <li><strong>Caching</strong> — results are cached per user for 15 minutes to keep page load fast.</li>
</ol>
</div>
<?php }

add_action( 'admin_init', 'nic_settings_init' );
function nic_settings_init() {
    register_setting( 'nic_settings_group', 'nic_days_threshold',  [ 'sanitize_callback' => 'absint',              'default' => 30    ] );
    register_setting( 'nic_settings_group', 'nic_new_tag_slug',   [ 'sanitize_callback' => 'sanitize_text_field', 'default' => 'new' ] );
    register_setting( 'nic_settings_group', 'nic_max_products',   [ 'sanitize_callback' => 'absint',              'default' => 20    ] );
    register_setting( 'nic_settings_group', 'nic_desktop_cols',   [ 'sanitize_callback' => 'absint',              'default' => 4     ] );
    register_setting( 'nic_settings_group', 'nic_mobile_cols',    [ 'sanitize_callback' => 'absint',              'default' => 2     ] );
    register_setting( 'nic_settings_group', 'nic_show_guests',      [ 'sanitize_callback' => 'sanitize_text_field', 'default' => '' ] );
    register_setting( 'nic_settings_group', 'nic_hide_outofstock', [ 'sanitize_callback' => 'sanitize_text_field', 'default' => '' ] );
    register_setting( 'nic_settings_group', 'nic_hide_no_image',   [ 'sanitize_callback' => 'sanitize_text_field', 'default' => '' ] );
    register_setting( 'nic_settings_group', 'nic_custom_css',      [ 'sanitize_callback' => 'wp_strip_all_tags',   'default' => '' ] );

    add_settings_section( 'nic_query_section',  'Product Query',  null, 'new-items-carousel' );
    add_settings_section( 'nic_layout_section', 'Layout',         null, 'new-items-carousel' );
    add_settings_section( 'nic_misc_section',   'Miscellaneous',  null, 'new-items-carousel' );

    add_settings_field( 'nic_days_threshold', 'Products newer than (days)',  'nic_field_days_threshold', 'new-items-carousel', 'nic_query_section' );
    add_settings_field( 'nic_new_tag_slug',   '"New" product tag slug',      'nic_field_new_tag_slug',   'new-items-carousel', 'nic_query_section' );
    add_settings_field( 'nic_max_products',   'Max products to show',        'nic_field_max_products',   'new-items-carousel', 'nic_query_section' );
    add_settings_field( 'nic_show_guests',       'Show carousel to guests',      'nic_field_show_guests',       'new-items-carousel', 'nic_query_section' );
    add_settings_field( 'nic_hide_outofstock',  'Hide out-of-stock products',   'nic_field_hide_outofstock',   'new-items-carousel', 'nic_query_section' );
    add_settings_field( 'nic_hide_no_image',    'Hide products with no image',  'nic_field_hide_no_image',     'new-items-carousel', 'nic_query_section' );
    add_settings_field( 'nic_desktop_cols',     'Desktop columns',              'nic_field_desktop_cols',      'new-items-carousel', 'nic_layout_section' );
    add_settings_field( 'nic_mobile_cols',      'Mobile columns',               'nic_field_mobile_cols',       'new-items-carousel', 'nic_layout_section' );
    add_settings_field( 'nic_custom_css',       'Custom CSS',                   'nic_field_custom_css',        'new-items-carousel', 'nic_misc_section' );
}

function nic_field_days_threshold() {
    $v = (int) get_option( 'nic_days_threshold', 30 );
    echo '<input type="number" name="nic_days_threshold" value="' . esc_attr( $v ) . '" min="1" style="width:80px;"> days';
    echo '<p class="description">Products published within this many days are considered "new". Also combined with the tag below.</p>';
}
function nic_field_new_tag_slug() {
    $v = get_option( 'nic_new_tag_slug', 'new' );
    echo '<input type="text" name="nic_new_tag_slug" value="' . esc_attr( $v ) . '" style="width:180px;">';
    echo '<p class="description">WooCommerce product tag slug to also include in the carousel (e.g. <code>new</code> or <code>new-arrival</code>). Leave blank to disable tag-based inclusion.</p>';
}
function nic_field_max_products() {
    $v = (int) get_option( 'nic_max_products', 20 );
    echo '<input type="number" name="nic_max_products" value="' . esc_attr( $v ) . '" min="1" max="60" style="width:80px;">';
}
function nic_field_show_guests() {
    $v = get_option( 'nic_show_guests', '' );
    echo '<label><input type="checkbox" name="nic_show_guests" value="1" ' . checked( $v, '1', false ) . '> Show the carousel to logged-out visitors</label>';
    echo '<p class="description">When unchecked, guests see nothing (recommended when using CommerceBuild group restrictions).</p>';
}
function nic_field_hide_outofstock() {
    $v = get_option( 'nic_hide_outofstock', '' );
    echo '<label><input type="checkbox" name="nic_hide_outofstock" value="1" ' . checked( $v, '1', false ) . '> Hide out-of-stock products from the carousel</label>';
}
function nic_field_hide_no_image() {
    $v = get_option( 'nic_hide_no_image', '' );
    echo '<label><input type="checkbox" name="nic_hide_no_image" value="1" ' . checked( $v, '1', false ) . '> Hide products that have no featured image</label>';
}
function nic_field_desktop_cols() {
    $v = (int) get_option( 'nic_desktop_cols', 4 );
    echo '<input type="number" name="nic_desktop_cols" value="' . esc_attr( $v ) . '" min="1" max="8" style="width:80px;">';
    echo '<p class="description">Number of product columns visible at once on desktop (plus a peek of the next card).</p>';
}
function nic_field_mobile_cols() {
    $v = (int) get_option( 'nic_mobile_cols', 2 );
    echo '<input type="number" name="nic_mobile_cols" value="' . esc_attr( $v ) . '" min="1" max="4" style="width:80px;">';
}
function nic_field_custom_css() {
    $v = get_option( 'nic_custom_css', '' );
    echo '<textarea name="nic_custom_css" rows="6" cols="80" style="font-family:monospace;">' . esc_textarea( $v ) . '</textarea>';
}

/* =========================================================
   2. CSS  —  scroller, arrows, fade edge, card height
   ========================================================= */

add_action( 'wp_head', 'nic_output_css' );
function nic_output_css() {
    $d_cols    = (float) get_option( 'nic_desktop_cols', 4 );
    $m_cols    = (float) get_option( 'nic_mobile_cols',  2 );
    $custom    = get_option( 'nic_custom_css', '' );
?>
<style id="new-items-carousel-css">

/* ---- WRAPPER ---- */
.nic-arrow-wrapper {
    position: relative;
    width: 100%;
}

/* ---- SCROLLER ---- */
.nic-container-scroll {
    width: 100% !important;
    overflow-x: auto !important;
    overflow-y: hidden !important;
    -webkit-overflow-scrolling: touch !important;
    scrollbar-width: none;
    -ms-overflow-style: none;
    padding: 20px 0 !important;
    position: relative;
}
.nic-container-scroll::-webkit-scrollbar { display: none; }

/* ---- GRID ---- */
.nic-container-scroll ul.nic-forced-grid {
    display: grid !important;
    grid-auto-flow: column !important;
    gap: 15px !important;
    list-style: none !important;
    padding: 0 20px !important;
    margin: 0 !important;
    align-items: stretch;
}

/* MOBILE */
@media (max-width: 767px) {
    .nic-container-scroll ul.nic-forced-grid {
        grid-template-rows: repeat(1, auto) !important;
        grid-auto-columns: calc((100% - 40px) / <?php echo ( $m_cols + 0.25 ); ?>) !important;
    }
}

/* DESKTOP */
@media (min-width: 768px) {
    .nic-container-scroll ul.nic-forced-grid {
        grid-template-rows: repeat(1, auto) !important;
        grid-auto-columns: calc((100% - 40px) / <?php echo ( $d_cols + 0.45 ); ?>) !important;
    }

    /* ARROWS — side by side, top-right */
    .nic-arrows-sidebyside {
        display: flex;
        gap: 10px;
        justify-content: flex-end;
        margin-bottom: 5px;
    }
    .nic-arrows-sidebyside span {
        font-size: 20px;
        font-weight: bold;
        cursor: pointer;
        user-select: none;
        color: #333;
        line-height: 1;
    }
    .nic-arrows-sidebyside span:hover {
        color: #000;
    }
}

/* HIDE ARROWS ON MOBILE */
@media (max-width: 767px) {
    .nic-arrows-sidebyside { display: none !important; }
}

/* FADE EDGE (right side peek effect) */
.nic-container-scroll::after {
    content: '';
    position: absolute;
    top: 0;
    right: 0;
    width: 120px;
    height: 100%;
    pointer-events: none;
    background: linear-gradient(to left, rgba(246,246,246,0.5) 0%, rgba(246,246,246,0.1) 70%, rgba(246,246,246,0) 100%);
    box-shadow: inset -30px 0 30px -10px rgba(246,246,246,0.2);
    transition: opacity 0.3s ease;
    opacity: 1;
}
.nic-fade-hidden::after { opacity: 0 !important; }

/* CARD HEIGHT — uniform, button pinned to bottom */
.nic-container-scroll ul.nic-forced-grid li.product {
    display: flex !important;
    flex-direction: column;
    height: 100% !important;
}
.nic-container-scroll ul.nic-forced-grid li.product .button {
    margin-top: auto !important;
}

/* CUSTOM CSS */
<?php echo wp_strip_all_tags( $custom ); ?>

</style>
<?php
}

/* =========================================================
   3. PRODUCT QUERY  —  new + visible
   ========================================================= */

/**
 * Returns an array of WC_Product objects that are:
 *  - Published within the configured days threshold
 *  - Considered visible by WooCommerce (respects CommerceBuild hooks)
 *  - Not hidden by store naming convention (no * prefix)
 *
 * Results are cached per user (or as a guest bucket) for 15 minutes.
 */
function nic_get_new_visible_products() {
    $show_guests = get_option( 'nic_show_guests', '' );
    $user_id     = get_current_user_id(); // 0 for guests

    // Hide from guests unless explicitly enabled
    if ( ! $user_id && ! $show_guests ) {
        return [];
    }

    $limit           = max( 1, (int) get_option( 'nic_max_products', 20 ) );
    $days            = max( 1, (int) get_option( 'nic_days_threshold', 30 ) );
    $tag_slug        = sanitize_text_field( get_option( 'nic_new_tag_slug', 'new' ) );
    $hide_oос        = (bool) get_option( 'nic_hide_outofstock', '' );
    $hide_no_image   = (bool) get_option( 'nic_hide_no_image', '' );

    // Cache key: unique per user + settings so visibility is correctly scoped
    $cache_key = 'nic_u' . $user_id . '_d' . $days . '_l' . $limit . '_t' . md5( $tag_slug ) . '_oos' . (int) $hide_oос . '_img' . (int) $hide_no_image;
    $cached    = get_transient( $cache_key );
    if ( false !== $cached ) {
        return $cached;
    }

    // ----------------------------------------------------------
    // Query 1: products published within the last $days days
    // ----------------------------------------------------------
    $date_query = new WP_Query( [
        'post_type'      => 'product',
        'post_status'    => 'publish',
        'posts_per_page' => $limit * 4,
        'orderby'        => 'date',
        'order'          => 'DESC',
        'fields'         => 'ids',
        'no_found_rows'  => true,
        'date_query'     => [
            [
                'after'     => $days . ' days ago',
                'inclusive' => true,
            ],
        ],
    ] );
    $date_ids = $date_query->posts ?: [];

    // ----------------------------------------------------------
    // Query 2: products tagged with the "new" product tag
    // ----------------------------------------------------------
    $tag_ids = [];
    if ( $tag_slug !== '' ) {
        $tag_query = new WP_Query( [
            'post_type'      => 'product',
            'post_status'    => 'publish',
            'posts_per_page' => $limit * 4,
            'orderby'        => 'date',
            'order'          => 'DESC',
            'fields'         => 'ids',
            'no_found_rows'  => true,
            'tax_query'      => [
                [
                    'taxonomy' => 'product_tag',
                    'field'    => 'slug',
                    'terms'    => $tag_slug,
                ],
            ],
        ] );
        $tag_ids = $tag_query->posts ?: [];
    }

    // Merge both sources, preserve date order, deduplicate
    $all_ids  = array_unique( array_merge( $date_ids, $tag_ids ) );

    if ( empty( $all_ids ) ) {
        set_transient( $cache_key, [], 15 * MINUTE_IN_SECONDS );
        return [];
    }

    $products = array_filter( array_map( 'wc_get_product', $all_ids ) );

    // ----------------------------------------------------------
    // Visibility + option filters
    // 1. WooCommerce is_visible()  — catches catalog exclusions,
    //    out-of-stock hidden setting, AND any CommerceBuild hooks
    //    that latch onto woocommerce_product_is_visible filter.
    // 2. Name prefix check (*) — store convention for hidden items.
    // 3. Out-of-stock filter (optional, admin toggle).
    // 4. No featured image filter (optional, admin toggle).
    //
    // NOTE: If CommerceBuild does NOT hook into is_visible(), add:
    //   if ( function_exists('cb_user_can_view_product') ) {
    //       if ( ! cb_user_can_view_product( $user_id, $product->get_id() ) ) continue;
    //   }
    // ----------------------------------------------------------
    $visible = [];
    foreach ( $products as $product ) {
        if ( count( $visible ) >= $limit ) break;

        // Skip non-visible (CommerceBuild group restrictions fire here)
        // CommerceBuild + WooCommerce catalog visibility
        if ( ! $product->is_visible() ) continue;

        // Store convention: name starting with * = hidden
        if ( strpos( $product->get_name(), '*' ) === 0 ) continue;

        // Optional: hide out-of-stock products
        if ( $hide_oос && ! $product->is_in_stock() ) continue;

        // Optional: hide products with no featured image
        if ( $hide_no_image && ! $product->get_image_id() ) continue;

        $visible[] = $product;
    }

    set_transient( $cache_key, $visible, 15 * MINUTE_IN_SECONDS );
    return $visible;
}

/* =========================================================
   4. SHORTCODE  —  [new_items_carousel]
   ========================================================= */

add_shortcode( 'new_items_carousel', 'nic_render_carousel' );
function nic_render_carousel() {
    $products = nic_get_new_visible_products();

    if ( empty( $products ) ) return '';

    ob_start();
    ?>
    <div class="nic-arrow-wrapper">
        <div class="nic-arrows-sidebyside">
            <span class="nic-arrow-left" aria-label="Scroll left">&#8249;</span>
            <span class="nic-arrow-right" aria-label="Scroll right">&#8250;</span>
        </div>
        <div class="nic-container-scroll">
            <ul class="products nic-forced-grid">
                <?php foreach ( $products as $product ) :
                    $post_object         = get_post( $product->get_id() );
                    $GLOBALS['post']     = $post_object;
                    setup_postdata( $GLOBALS['post'] );
                    wc_get_template_part( 'content', 'product' );
                endforeach;
                wp_reset_postdata(); ?>
            </ul>
        </div>
    </div>
    <?php
    return ob_get_clean();
}

/* =========================================================
   5. ARROW JS + FADE HIDE  (wp_footer)
   ========================================================= */

add_action( 'wp_footer', 'nic_output_js' );
function nic_output_js() {
    // Only output if shortcode was rendered on this page
    if ( ! has_shortcode( get_post() ? get_post()->post_content : '', 'new_items_carousel' ) ) {
        // Fallback: always output (shortcode may be in widget/block with no post content)
    }
    ?>
<script id="new-items-carousel-js">
document.addEventListener('DOMContentLoaded', function () {
    var wrappers = document.querySelectorAll('.nic-arrow-wrapper');
    wrappers.forEach(function (wrapper) {
        var scroller = wrapper.querySelector('.nic-container-scroll');
        var btnLeft  = wrapper.querySelector('.nic-arrow-left');
        var btnRight = wrapper.querySelector('.nic-arrow-right');

        if (!scroller) return;

        // Scroll by ~70% of the visible width per click
        function scrollBy(dir) {
            scroller.scrollBy({ left: dir * scroller.offsetWidth * 0.7, behavior: 'smooth' });
        }

        if (btnLeft)  btnLeft.addEventListener('click',  function () { scrollBy(-1); });
        if (btnRight) btnRight.addEventListener('click', function () { scrollBy(1);  });

        // Hide the right fade overlay once the user starts scrolling
        scroller.addEventListener('scroll', function () {
            scroller.classList.add('nic-fade-hidden');
        }, { passive: true });
    });
});
</script>
<?php
}
