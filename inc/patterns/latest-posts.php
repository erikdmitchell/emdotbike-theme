<?php
/**
 * Latest posts block pattern
 *
 * A "Latest articles" heading and the three newest posts as cards. Used by
 * the 404 template.
 *
 * @package EMdotBike
 */

return array(
    'title'      => __( 'Latest posts', 'emdotbike' ),
    'categories' => array( 'query' ),
    'inserter'   => false,
    'content'    => '<!-- wp:query {"queryId":3,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false,"sticky":"ignore"},"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|70"}}}} -->
<div class="wp-block-query alignwide" style="margin-top:var(--wp--preset--spacing--70)">
    <!-- wp:heading {"fontSize":"x-large"} -->
    <h2 class="wp-block-heading has-x-large-font-size">' . esc_html__( 'Latest articles', 'emdotbike' ) . '</h2>
    <!-- /wp:heading -->

    <!-- wp:post-template {"style":{"spacing":{"blockGap":"var:preset|spacing|60"}},"layout":{"type":"grid","minimumColumnWidth":"18rem"}} -->
        ' . emdb_post_card_markup( 3, false ) . '
    <!-- /wp:post-template -->
</div>
<!-- /wp:query -->',
);
