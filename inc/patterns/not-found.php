<?php
/**
 * Not found block pattern
 *
 * The 404 page's heading, message and search form. Used by the 404
 * template, followed by emdb/latest-posts.
 *
 * @package EMdotBike
 */

return array(
    'title'      => __( 'Not found', 'emdotbike' ),
    'categories' => array( 'text' ),
    'inserter'   => false,
    'content'    => '<!-- wp:group {"tagName":"header","className":"emdb-post-header","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","contentSize":"820px"}} -->
<header class="wp-block-group emdb-post-header">
    <!-- wp:paragraph {"className":"emdb-eyebrow"} -->
    <p class="emdb-eyebrow">404</p>
    <!-- /wp:paragraph -->

    <!-- wp:heading {"level":1,"fontSize":"display"} -->
    <h1 class="wp-block-heading has-display-font-size">' . esc_html__( 'Off course.', 'emdotbike' ) . '</h1>
    <!-- /wp:heading -->

    <!-- wp:paragraph {"textColor":"muted","fontSize":"large"} -->
    <p class="has-muted-color has-text-color has-large-font-size">' . esc_html__( 'That page took a wrong turn somewhere. Try a search, or pick up one of the latest articles below.', 'emdotbike' ) . '</p>
    <!-- /wp:paragraph -->

    <!-- wp:search ' . serialize_block_attributes(
        array(
            'label'         => __( 'Search', 'emdotbike' ),
            'showLabel'     => false,
            'placeholder'   => __( 'Search articles…', 'emdotbike' ),
            'width'         => 100,
            'widthUnit'     => '%',
            'buttonText'    => __( 'Search', 'emdotbike' ),
            'buttonUseIcon' => true,
            'className'     => 'emdb-search-form',
        )
    ) . ' /-->
</header>
<!-- /wp:group -->',
);
