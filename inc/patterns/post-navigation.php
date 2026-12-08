<?php
/**
 * Post navigation block pattern
 *
 * Previous and next post links. Used by the single template.
 *
 * @package EMdotBike
 */

$emdb_nav_label = __( 'Posts', 'emdotbike' );

return array(
    'title'      => __( 'Post navigation', 'emdotbike' ),
    'categories' => array( 'text' ),
    'inserter'   => false,
    'content'    => '<!-- wp:group ' . serialize_block_attributes(
        array(
            'tagName'   => 'nav',
            'align'     => 'wide',
            'className' => 'emdb-post-nav',
            'ariaLabel' => $emdb_nav_label,
            'style'     => array( 'spacing' => array( 'margin' => array( 'top' => 'var:preset|spacing|60' ) ) ),
            'layout'    => array(
                'type'               => 'grid',
                'columnCount'        => 2,
                'minimumColumnWidth' => null,
            ),
        )
    ) . ' -->
<nav class="wp-block-group alignwide emdb-post-nav" aria-label="' . esc_attr( $emdb_nav_label ) . '" style="margin-top:var(--wp--preset--spacing--60)">
    <!-- wp:post-navigation-link ' . serialize_block_attributes(
    array(
        'type'      => 'previous',
        'label'     => __( 'Previous', 'emdotbike' ),
        'showTitle' => true,
        'linkLabel' => true,
        'className' => 'emdb-post-nav-prev',
    )
) . ' /-->
    <!-- wp:post-navigation-link ' . serialize_block_attributes(
    array(
        'label'     => __( 'Next', 'emdotbike' ),
        'showTitle' => true,
        'linkLabel' => true,
        'textAlign' => 'right',
        'className' => 'emdb-post-nav-next',
    )
) . ' /-->
</nav>
<!-- /wp:group -->',
);
