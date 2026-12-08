<?php
/**
 * Theme functions and definitions
 *
 * Set up the theme and provides some helper functions, which are used in the
 * theme as custom template tags. Others are attached to action and filter
 * hooks in WordPress to change core functionality.
 *
 * @package WordPress
 * @subpackage emdotbike
 * @since emdotbike 0.1.0
 */

// define some vars.
$theme = wp_get_theme();
define( 'EMDOTBIKE_VERSION', $theme->version );

// Check GitHub releases for theme updates.
if ( file_exists( __DIR__ . '/vendor/autoload.php' ) ) {
    require_once __DIR__ . '/vendor/autoload.php';

    $emdotbike_update_checker = YahnisElsts\PluginUpdateChecker\v6\PucFactory::buildUpdateChecker(
        'https://github.com/erikdmitchell/emdotbike-theme/',
        __FILE__,
        'emdotbike'
    );

    /*
     * Install only the emdotbike.zip attached to each release (it includes vendor/),
     * never GitHub's source zipball. The release is created a minute or so before the
     * workflow uploads the zip; until then, offer no update rather than the zipball.
     */
    $emdotbike_vcs_api = $emdotbike_update_checker->getVcsApi();
    // getVcsApi() is typed as the base Api, but for a GitHub repo it's the GitHubApi.
    /* @phpstan-ignore method.notFound */
    $emdotbike_vcs_api->enableReleaseAssets( '/\Aemdotbike\.zip\z/', $emdotbike_vcs_api::REQUIRE_RELEASE_ASSETS );

    // Without a matching asset PUC falls back to the latest tag, then the branch, which
    // are source zipballs too. Use the latest release only.
    $emdotbike_update_checker->addFilter(
        'vcs_update_detection_strategies',
        function ( $strategies ) use ( $emdotbike_vcs_api ) {
            return array_intersect_key( $strategies, array( $emdotbike_vcs_api::STRATEGY_LATEST_RELEASE => true ) );
        }
    );
}

/**
 * Set the content width based on the theme's design and stylesheet.
 *
 * @since emdotbike 0.1.0
 */
if ( ! isset( $content_width ) ) {
    $content_width = 1200;
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 *
 * @since emdotbike 0.1.0
 * @return void
 */
function emdotbike_theme_setup() {
    /**
     * Add our theme support options
     */
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'align-wide' );
    add_theme_support( 'editor-styles' );
}
add_action( 'after_setup_theme', 'emdotbike_theme_setup' );

/**
 * Enqueue scripts and styles.
 *
 * @since emdotbike 0.1.0
 * @return void
 */
function emdotbike_theme_scripts() {
    wp_enqueue_script( 'emdotbike-theme-script', get_template_directory_uri() . '/assets/js/emdotbike.js', array(), EMDOTBIKE_VERSION, true );

    if ( is_singular() ) :
        wp_enqueue_script( 'comment-reply' );
    endif;
}
add_action( 'wp_enqueue_scripts', 'emdotbike_theme_scripts' );

/**
 * Preload the two fonts every page uses (Inter for body, Fraunces for
 * headings), so text doesn't wait for the stylesheet to be parsed. The URLs
 * must match the theme.json fontFace src exactly. Inter italic loads on
 * demand.
 *
 * @return void
 */
function emdb_preload_fonts() {
    $fonts = array(
        'assets/fonts/inter/inter-latin-wght-normal.woff2',
        'assets/fonts/fraunces/fraunces-latin-opsz-normal.woff2',
    );

    foreach ( $fonts as $font ) {
        printf(
            '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
            esc_url( get_theme_file_uri( $font ) )
        );
    }
}
add_action( 'wp_head', 'emdb_preload_fonts', 1 );

/**
 * Skip the found-rows count for the front page and 404 Query Loops, which
 * never paginate (queryId 1 and 2 in emdb/front-page-posts, 3 in
 * emdb/latest-posts).
 *
 * @param array<string, mixed> $query Query vars built from the block.
 * @param WP_Block             $block The post template block.
 * @return array<string, mixed>
 */
function emdb_unpaginated_query_vars( $query, $block ) {
    $query_id = isset( $block->context['queryId'] ) ? (int) $block->context['queryId'] : 0;

    if ( in_array( $query_id, array( 1, 2, 3 ), true ) ) {
        $query['no_found_rows'] = true;
    }

    return $query;
}
add_filter( 'query_loop_block_query_vars', 'emdb_unpaginated_query_vars', 10, 2 );

/**
 * Back to top function.
 *
 * @access public
 * @return void
 */
function emdotbike_back_to_top() {
    printf(
        '<a href="#" class="emdotbike-back-to-top" aria-label="%1$s"><svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false"><path d="M12 5l-7 7 1.4 1.4L11 8.8V19h2V8.8l4.6 4.6L19 12z" fill="currentColor"/></svg></a>',
        esc_attr__( 'Back to top', 'emdotbike' )
    );
}
add_action( 'wp_footer', 'emdotbike_back_to_top' );

/**
 * Excerpt "more" string.
 *
 * Post cards link the whole title, so excerpts just end with an ellipsis.
 *
 * @access public
 * @param string $more The default "more" string (unused).
 * @return string
 */
function emdotbike_custom_excerpt_more( $more ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.Found -- excerpt_more filter signature.
    return '&hellip;';
}
add_filter( 'excerpt_more', 'emdotbike_custom_excerpt_more' );

/**
 * Login page scripts and styles.
 *
 * @access public
 * @return void
 */
function emdotbike_login_scripts_styles() {
    wp_enqueue_style( 'emdotbike-login-style', get_template_directory_uri() . '/assets/css/login.css', array(), EMDOTBIKE_VERSION );
}
add_action( 'login_enqueue_scripts', 'emdotbike_login_scripts_styles' );

/**
 * Login header URL.
 *
 * @access public
 * @return string
 */
function emdotbike_login_headerurl() {
    return home_url();
}
add_filter( 'login_headerurl', 'emdotbike_login_headerurl' );

require get_template_directory() . '/inc/block-patterns.php';

/**
 * Enqueue theme styles on the front end and in the editor.
 *
 * Versioned by the theme version, not index.asset.php: that hash only
 * covers the editor JS, so CSS-only releases kept the same URL.
 *
 * @access public
 * @return void
 */
function emdb_enqueue_block_assets() {
    wp_enqueue_style(
        'emdb-styles',
        get_template_directory_uri() . '/build/style-index.css',
        array(),
        EMDOTBIKE_VERSION
    );
}
add_action( 'enqueue_block_assets', 'emdb_enqueue_block_assets' );

/**
 * Archive title prefix.
 *
 * The core/query-title block prints "<prefix> <span>Title</span>"; the theme styles
 * the prefix as a small label above the title, so it has no colon.
 * Category and tag pages read "Articles related to / Racing".
 *
 * @access public
 * @param string $prefix Default prefix ("Category:", "Tag:", ...).
 * @return string
 */
function emdb_archive_title_prefix( $prefix ) {
    if ( is_category() || is_tag() ) {
        return __( 'Articles related to', 'emdotbike' );
    }

    return rtrim( $prefix, ': ' );
}
add_filter( 'get_the_archive_title_prefix', 'emdb_archive_title_prefix' );

/**
 * Search results: posts only, newest first.
 *
 * The search template's Query Loop inherits the main query; keep it to
 * blog posts sorted by date, as the old posts grid did, instead of
 * WordPress's default of all post types sorted by relevance.
 *
 * @access public
 * @param WP_Query $query The query being set up.
 * @return void
 */
function emdb_search_posts_only( $query ) {
    if ( is_admin() || ! $query->is_main_query() || ! $query->is_search() ) {
        return;
    }

    $query->set( 'post_type', 'post' );
    $query->set( 'orderby', 'date' );
    $query->set( 'order', 'DESC' );
}
add_action( 'pre_get_posts', 'emdb_search_posts_only' );

/**
 * Hide dwb/post-header and dwb/read-time blocks left in post content.
 *
 * Single posts get their header (with reading time) from
 * templates/single.html, so these blocks saved in a post's content would
 * repeat it.
 *
 * @access public
 * @param string $block_content Rendered block markup.
 * @return string
 */
function emdb_hide_content_post_header( $block_content ) {
    return is_singular( 'post' ) ? '' : $block_content;
}
add_filter( 'render_block_dwb/post-header', 'emdb_hide_content_post_header' );
add_filter( 'render_block_dwb/read-time', 'emdb_hide_content_post_header' );

/**
 * Minutes it takes to read a post, at 200 words per minute (at least 1).
 *
 * @param int $post_id Post ID.
 * @return int
 */
function emdb_reading_minutes( $post_id ) {
    $content    = (string) get_post_field( 'post_content', $post_id );
    $word_count = str_word_count( wp_strip_all_tags( strip_shortcodes( $content ) ) );

    return max( 1, (int) ceil( $word_count / 200 ) );
}

/**
 * Value for the emdotbike/reading-time block binding: "4 min read".
 *
 * Templates bind a core/paragraph's content to this source, so the post
 * header and post cards show reading time without a plugin block.
 *
 * @param array<string, mixed> $source_args    Binding arguments (unused).
 * @param WP_Block             $block_instance The bound block.
 * @return string
 */
function emdb_reading_time_binding( $source_args, $block_instance ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.FoundBeforeLastUsed -- get_value_callback signature.
    $post_id = isset( $block_instance->context['postId'] ) ? (int) $block_instance->context['postId'] : (int) get_the_ID();

    // A protected post's length isn't shown until the password is entered.
    if ( ! $post_id || post_password_required( $post_id ) ) {
        return '';
    }

    $minutes = emdb_reading_minutes( $post_id );

    /* translators: %s: number of minutes. */
    return sprintf( _n( '%s min read', '%s min read', $minutes, 'emdotbike' ), number_format_i18n( $minutes ) );
}

/**
 * Register the theme's block bindings sources.
 *
 * @return void
 */
function emdb_register_block_bindings() {
    // Block bindings need WordPress 6.5 (style.css: Requires at least).
    if ( ! function_exists( 'register_block_bindings_source' ) ) {
        return;
    }

    register_block_bindings_source(
        'emdotbike/reading-time',
        array(
            'label'              => __( 'Reading time', 'emdotbike' ),
            'get_value_callback' => 'emdb_reading_time_binding',
            'uses_context'       => array( 'postId' ),
        )
    );
}
add_action( 'init', 'emdb_register_block_bindings' );
