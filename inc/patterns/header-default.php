<?php
/**
 * Default header block pattern
 *
 * Logo and site title on the left; navigation (Articles and the main
 * categories, from emdb_nav_links_markup()) and an expanding search button
 * on the right. Core's navigation block handles the mobile overlay menu.
 *
 * @package EMdotBike
 */

return array(
    'title'      => __( 'Default header', 'emdotbike' ),
    'categories' => array( 'header' ),
    'blockTypes' => array( 'core/template-part/header' ),
    'content'    => '<!-- wp:group {"align":"full","className":"site-header","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull site-header" style="padding-top:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30)">
    <!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
    <div class="wp-block-group alignwide">
        <!-- wp:group {"className":"site-branding","style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
        <div class="wp-block-group site-branding">
            <!-- wp:image {"width":"48px","sizeSlug":"full","linkDestination":"custom","className":"site-logo"} -->
            <figure class="wp-block-image size-full is-resized site-logo"><a href="' . esc_url( home_url( '/' ) ) . '" tabindex="-1" aria-hidden="true"><img src="' . esc_url( get_template_directory_uri() . '/assets/images/em-bike-logo-small.png' ) . '" alt="" class="no-lazyload" style="width:48px"/></a></figure>
            <!-- /wp:image -->

            <!-- wp:site-title {"level":0} /-->
        </div>
        <!-- /wp:group -->

        <!-- wp:group {"className":"site-actions","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
        <div class="wp-block-group site-actions">
            <!-- wp:navigation ' . serialize_block_attributes(
                array(
                    'overlayMenu' => 'mobile',
                    'ariaLabel'   => __( 'Main', 'emdotbike' ),
                    'layout'      => array(
                        'type'           => 'flex',
                        'justifyContent' => 'right',
                    ),
                    'style'       => array( 'spacing' => array( 'blockGap' => 'var:preset|spacing|40' ) ),
                )
            ) . ' -->
                ' . emdb_nav_links_markup() . '
            <!-- /wp:navigation -->

            <!-- wp:search ' . serialize_block_attributes(
                    array(
                        'label'               => __( 'Search', 'emdotbike' ),
                        'showLabel'           => false,
                        'placeholder'         => __( 'Search articles…', 'emdotbike' ),
                        'buttonText'          => __( 'Search', 'emdotbike' ),
                        'buttonPosition'      => 'button-only',
                        'buttonUseIcon'       => true,
                        'isSearchFieldHidden' => true,
                        'className'           => 'site-search',
                    )
                ) . ' /-->
        </div>
        <!-- /wp:group -->
    </div>
    <!-- /wp:group -->
</div>
<!-- /wp:group -->',
);
