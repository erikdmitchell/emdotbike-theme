<?php
/**
 * Default footer block pattern
 *
 * Logo, site title and tagline; navigation and social links; copyright
 * line (current year).
 *
 * @package EMdotBike
 */

return array(
    'title'      => __( 'Default footer', 'emdotbike' ),
    'categories' => array( 'footer' ),
    'blockTypes' => array( 'core/template-part/footer' ),
    'content'    => '<!-- wp:group {"align":"full","className":"site-footer","backgroundColor":"surface","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|50"},"margin":{"top":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull site-footer has-surface-background-color has-background" style="margin-top:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--50)">
    <!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
    <div class="wp-block-group alignwide">
        <!-- wp:group {"className":"footer-about","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
        <div class="wp-block-group footer-about">
            <!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
            <div class="wp-block-group">
                <!-- wp:image {"width":"40px","sizeSlug":"full","className":"site-logo"} -->
                <figure class="wp-block-image size-full is-resized site-logo"><img src="' . esc_url( get_template_directory_uri() . '/assets/images/em-bike-logo-small.png' ) . '" alt="" class="no-lazyload" style="width:40px"/></figure>
                <!-- /wp:image -->

                <!-- wp:site-title {"level":0} /-->
            </div>
            <!-- /wp:group -->

            <!-- wp:site-tagline {"textColor":"muted","fontSize":"small"} /-->
        </div>
        <!-- /wp:group -->

        <!-- wp:group {"className":"footer-links","style":{"spacing":{"blockGap":"var:preset|spacing|60"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"top"}} -->
        <div class="wp-block-group footer-links">
            <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
            <div class="wp-block-group">
                <!-- wp:heading {"level":2,"className":"emdb-eyebrow"} -->
                <h2 class="wp-block-heading emdb-eyebrow">' . esc_html__( 'Read', 'emdotbike' ) . '</h2>
                <!-- /wp:heading -->

                <!-- wp:navigation ' . serialize_block_attributes(
                    array(
                        'overlayMenu' => 'never',
                        'ariaLabel'   => __( 'Footer', 'emdotbike' ),
                        'layout'      => array(
                            'type'        => 'flex',
                            'orientation' => 'vertical',
                        ),
                        'style'       => array( 'spacing' => array( 'blockGap' => '0.5rem' ) ),
                    )
                ) . ' -->
                    ' . emdb_nav_links_markup() . '
                <!-- /wp:navigation -->
            </div>
            <!-- /wp:group -->

            <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
            <div class="wp-block-group">
                <!-- wp:heading {"level":2,"className":"emdb-eyebrow"} -->
                <h2 class="wp-block-heading emdb-eyebrow">' . esc_html__( 'Follow', 'emdotbike' ) . '</h2>
                <!-- /wp:heading -->

                <!-- wp:social-links {"openInNewTab":true,"className":"is-style-logos-only","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|30"}}}} -->
                <ul class="wp-block-social-links is-style-logos-only">
                    <!-- wp:social-link {"url":"https://instagram.com/erikdmitchell","service":"instagram"} /-->
                    <!-- wp:social-link {"url":"https://twitter.com/erikdmitchell","service":"x"} /-->
                    <!-- wp:social-link {"url":"https://facebook.com/erikdmitchell","service":"facebook"} /-->
                </ul>
                <!-- /wp:social-links -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:group -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"align":"wide","className":"footer-bottom","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}},"layout":{"type":"flex","justifyContent":"space-between"}} -->
    <div class="wp-block-group alignwide footer-bottom" style="margin-top:var(--wp--preset--spacing--60)">
        <!-- wp:paragraph {"className":"copyright","textColor":"muted","fontSize":"x-small"} -->
        <p class="copyright has-muted-color has-text-color has-x-small-font-size">&copy; ' . esc_html( wp_date( 'Y' ) ) . ' ' . esc_html( get_bloginfo( 'name' ) ) . '</p>
        <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->
</div>
<!-- /wp:group -->',
);
