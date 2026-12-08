<?php
/**
 * Front page posts block pattern
 *
 * The latest post as a large feature, then the next six as cards, then a
 * link to the posts page.
 *
 * @package EMdotBike
 */

$posts_page_id = (int) get_option( 'page_for_posts' );
$blog_url      = $posts_page_id ? get_permalink( $posts_page_id ) : home_url( '/' );

return array(
    'title'      => __( 'Front page posts', 'emdotbike' ),
    'categories' => array( 'query' ),
    'inserter'   => false,
    'content'    => '<!-- wp:query {"queryId":1,"query":{"perPage":1,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false,"sticky":"ignore"},"align":"wide","className":"emdb-feature"} -->
<div class="wp-block-query alignwide emdb-feature">
    <!-- wp:post-template {"layout":{"type":"default"}} -->
        <!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
        <div class="wp-block-columns are-vertically-aligned-center">
            <!-- wp:column {"verticalAlignment":"center","width":"58%"} -->
            <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:58%">
                <!-- wp:post-featured-image {"isLink":false,"aspectRatio":"4/3","sizeSlug":"large","className":"emdb-card-image"} /-->
            </div>
            <!-- /wp:column -->

            <!-- wp:column {"verticalAlignment":"center","width":"42%","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
            <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:42%">
                <!-- wp:post-terms {"term":"category","separator":" · ","className":"emdb-eyebrow"} /-->
                <!-- wp:post-title {"level":2,"isLink":true,"fontSize":"xx-large"} /-->
                <!-- wp:post-excerpt {"excerptLength":40} /-->
                ' . emdb_post_meta_markup() . '
            </div>
            <!-- /wp:column -->
        </div>
        <!-- /wp:columns -->
    <!-- /wp:post-template -->
</div>
<!-- /wp:query -->

<!-- wp:group {"align":"wide","className":"emdb-latest","style":{"spacing":{"margin":{"top":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide emdb-latest" style="margin-top:var(--wp--preset--spacing--70)">
    <!-- wp:group {"className":"emdb-section-header","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
    <div class="wp-block-group emdb-section-header">
        <!-- wp:heading {"fontSize":"x-large"} -->
        <h2 class="wp-block-heading has-x-large-font-size">' . esc_html__( 'Latest articles', 'emdotbike' ) . '</h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph {"className":"emdb-more-link","fontSize":"small"} -->
        <p class="emdb-more-link has-small-font-size"><a href="' . esc_url( $blog_url ) . '">' . esc_html__( 'All articles', 'emdotbike' ) . ' <span aria-hidden="true">→</span></a></p>
        <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->

    <!-- wp:query {"queryId":2,"query":{"perPage":6,"pages":0,"offset":1,"postType":"post","order":"desc","orderBy":"date","inherit":false,"sticky":"ignore"}} -->
    <div class="wp-block-query">
        <!-- wp:post-template {"style":{"spacing":{"blockGap":"var:preset|spacing|60"}},"layout":{"type":"grid","minimumColumnWidth":"18rem"}} -->
            ' . emdb_post_card_markup( 3, false ) . '
        <!-- /wp:post-template -->
    </div>
    <!-- /wp:query -->
</div>
<!-- /wp:group -->',
);
