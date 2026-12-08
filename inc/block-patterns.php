<?php
/**
 * EMdotBike: Block Patterns
 *
 * @since 0.2.0
 * @package EMdotBike
 */

/**
 * Registers block patterns and categories.
 *
 * @since 0.2.0
 *
 * @return void
 */
function emdb_register_block_patterns() {
    $block_pattern_categories = array(
        'header' => array( 'label' => __( 'Headers', 'emdotbike' ) ),
        'footer' => array( 'label' => __( 'Footers', 'emdotbike' ) ),
    );

    /**
     * Filters the theme block pattern categories.
     *
     * @since 0.2.0
     *
     * @param array[] $block_pattern_categories {
     *     An associative array of block pattern categories, keyed by category name.
     *
     *     @type array[] $properties {
     *         An array of block category properties.
     *
     *         @type string $label A human-readable label for the pattern category.
     *     }
     * }
     */
    $block_pattern_categories = apply_filters( 'emdb_block_pattern_categories', $block_pattern_categories );

    foreach ( $block_pattern_categories as $name => $properties ) {
        if ( ! WP_Block_Pattern_Categories_Registry::get_instance()->is_registered( $name ) ) {
            register_block_pattern_category( $name, $properties );
        }
    }

    $block_patterns = array(
        'header-default',
        'footer-default',
        'front-page-posts',
        'latest-posts',
        'not-found',
        'post-navigation',
        'posts-grid',
        'posts-grid-search',
    );

    /**
     * Filters the theme block patterns.
     *
     * @since 0.2.0
     *
     * @param array $block_patterns List of block patterns by name.
     */
    $block_patterns = apply_filters( 'emdb_block_patterns', $block_patterns );

    foreach ( $block_patterns as $block_pattern ) {
        $pattern_file = get_theme_file_path( '/inc/patterns/' . $block_pattern . '.php' );

        register_block_pattern(
            'emdb/' . $block_pattern,
            require $pattern_file
        );
    }
}
add_action( 'init', 'emdb_register_block_patterns', 9 );

/**
 * Navigation link blocks: Articles (the posts page) and the main categories.
 *
 * Shared by the header and footer navigation.
 *
 * @return string
 */
function emdb_nav_links_markup() {
    static $markup = null;

    // The header and footer patterns both call this on init; build it once.
    if ( null !== $markup ) {
        return $markup;
    }

    $posts_page_id = (int) get_option( 'page_for_posts' );

    /*
     * Links carry the post or term ID (kind post-type / taxonomy) so core
     * marks the current section with current-menu-item and aria-current.
     */
    if ( $posts_page_id ) {
        $articles = array(
            'kind' => 'post-type',
            'type' => 'page',
            'id'   => $posts_page_id,
            'url'  => get_permalink( $posts_page_id ),
        );
    } else {
        $articles = array(
            'kind' => 'custom',
            'url'  => home_url( '/' ),
        );
    }

    $links = array(
        array( 'label' => __( 'Articles', 'emdotbike' ) ) + $articles,
    );

    /**
     * Filters the category slugs linked from the header and footer navigation.
     *
     * @since 0.6.0
     *
     * @param string[] $slugs Category slugs, in menu order.
     */
    $category_slugs = apply_filters( 'emdb_nav_categories', array( 'training', 'racing', 'analysis' ) );

    // One query for all the categories, then keep the filter's order. An
    // empty slug list would match every category, so skip the query.
    $terms = empty( $category_slugs ) ? array() : get_terms(
        array(
            'taxonomy'   => 'category',
            'slug'       => $category_slugs,
            'hide_empty' => false,
        )
    );

    $terms_by_slug = array();

    if ( is_array( $terms ) ) {
        foreach ( $terms as $term ) {
            if ( $term instanceof WP_Term ) {
                $terms_by_slug[ $term->slug ] = $term;
            }
        }
    }

    foreach ( $category_slugs as $slug ) {
        if ( isset( $terms_by_slug[ $slug ] ) ) {
            $term    = $terms_by_slug[ $slug ];
            $links[] = array(
                'label' => $term->name,
                'kind'  => 'taxonomy',
                'type'  => 'category',
                'id'    => $term->term_id,
                'url'   => get_category_link( $term ),
            );
        }
    }

    $markup = '';

    foreach ( $links as $link ) {
        $markup .= '<!-- wp:navigation-link ' . serialize_block_attributes( $link ) . ' /-->';
    }

    return $markup;
}

/**
 * Block markup for the post meta row: date and reading time.
 *
 * The reading time is a paragraph bound to the emdotbike/reading-time
 * block bindings source (see functions.php).
 *
 * @return string
 */
function emdb_post_meta_markup() {
    return '<!-- wp:group {"className":"emdb-post-meta","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group emdb-post-meta">
    <!-- wp:post-date /-->
    <!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"emdotbike/reading-time"}}},"className":"emdb-reading-time"} -->
    <p class="emdb-reading-time"></p>
    <!-- /wp:paragraph -->
</div>
<!-- /wp:group -->';
}

/**
 * Block markup for a post card, used inside a Query Loop's post template.
 *
 * Featured image (3:2), category, title, optional excerpt, date and
 * reading time.
 *
 * @param int  $heading_level Post title heading level.
 * @param bool $show_excerpt  Whether to show the excerpt.
 * @return string
 */
function emdb_post_card_markup( $heading_level = 2, $show_excerpt = true ) {
    $excerpt = $show_excerpt ? '<!-- wp:post-excerpt {"excerptLength":24,"fontSize":"small"} /-->' : '';

    return '<!-- wp:group {"className":"emdb-card","style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group emdb-card">
    <!-- wp:post-featured-image {"isLink":false,"aspectRatio":"3/2","sizeSlug":"large","className":"emdb-card-image"} /-->
    <!-- wp:post-terms {"term":"category","separator":" · ","className":"emdb-eyebrow"} /-->
    <!-- wp:post-title {"level":' . (int) $heading_level . ',"isLink":true,"fontSize":"large"} /-->
    ' . $excerpt . '
    ' . emdb_post_meta_markup() . '
</div>
<!-- /wp:group -->';
}

/**
 * Block markup for the posts grid patterns.
 *
 * A three-column (responsive) Query Loop of post cards that inherits the
 * page's query, with pagination and a "no results" message.
 *
 * @param string[] $no_results Paragraphs shown when the query is empty.
 * @return string
 */
function emdb_posts_grid_markup( $no_results ) {
    $no_results_markup = '';

    foreach ( $no_results as $paragraph ) {
        $no_results_markup .= '<!-- wp:paragraph --><p>' . esc_html( $paragraph ) . '</p><!-- /wp:paragraph -->';
    }

    return '<!-- wp:query {"queryId":10,"query":{"inherit":true},"align":"wide","className":"emdb-block-posts-grid"} -->
<div class="wp-block-query alignwide emdb-block-posts-grid">
    <!-- wp:post-template {"style":{"spacing":{"blockGap":"var:preset|spacing|60"}},"layout":{"type":"grid","minimumColumnWidth":"18rem"}} -->
        ' . emdb_post_card_markup( 2, true ) . '
    <!-- /wp:post-template -->

    <!-- wp:query-pagination {"paginationArrow":"arrow","layout":{"type":"flex","justifyContent":"space-between"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}}} -->
        <!-- wp:query-pagination-previous ' . serialize_block_attributes( array( 'label' => __( 'Newer', 'emdotbike' ) ) ) . ' /-->
        <!-- wp:query-pagination-numbers {"midSize":1} /-->
        <!-- wp:query-pagination-next ' . serialize_block_attributes( array( 'label' => __( 'Older', 'emdotbike' ) ) ) . ' /-->
    <!-- /wp:query-pagination -->

    <!-- wp:query-no-results -->
        ' . $no_results_markup . '
    <!-- /wp:query-no-results -->
</div>
<!-- /wp:query -->';
}
