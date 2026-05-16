<?php
/**
 * VibeMono block pattern registration.
 *
 * @package VibeMono
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme block patterns.
 */
function vibemono_register_block_patterns() {
	if ( ! function_exists( 'register_block_pattern' ) ) {
		return;
	}

	register_block_pattern(
		'vibemono/creative-hero-banner',
		array(
			'title'         => __( 'Creative Hero Banner', 'vibemono-theme' ),
			'description'   => __( 'Wide hero with display title, subtitle, and dual CTA buttons.', 'vibemono-theme' ),
			'categories'    => array( 'vibemono', 'banner', 'header' ),
			'keywords'      => array( 'hero', 'banner', 'cta', 'heading' ),
			'viewportWidth' => 1400,
			'content'       => vibemono_pattern_creative_hero_banner(),
		)
	);

	register_block_pattern(
		'vibemono/asymmetric-3-column-feature',
		array(
			'title'         => __( 'Asymmetric 3-Column Feature', 'vibemono-theme' ),
			'description'   => __( 'Uneven 25/50/25 columns with icons, titles, and lists.', 'vibemono-theme' ),
			'categories'    => array( 'vibemono', 'columns', 'featured' ),
			'keywords'      => array( 'columns', 'features', 'asymmetric' ),
			'viewportWidth' => 1400,
			'content'       => vibemono_pattern_asymmetric_3_column_feature(),
		)
	);

	register_block_pattern(
		'vibemono/dynamic-post-grid-section',
		array(
			'title'         => __( 'Dynamic Post Grid Section', 'vibemono-theme' ),
			'description'   => __( 'Full-width query loop with bordered post cards.', 'vibemono-theme' ),
			'categories'    => array( 'vibemono', 'query', 'posts' ),
			'keywords'      => array( 'blog', 'posts', 'grid', 'query' ),
			'viewportWidth' => 1400,
			'content'       => vibemono_pattern_dynamic_post_grid_section(),
		)
	);

	register_block_pattern(
		'vibemono/creative-footer-layout',
		array(
			'title'         => __( 'Creative Footer Layout', 'vibemono-theme' ),
			'description'   => __( 'Navy footer with site title, navigation, and social links.', 'vibemono-theme' ),
			'categories'    => array( 'vibemono', 'footer' ),
			'keywords'      => array( 'footer', 'navigation', 'social' ),
			'viewportWidth' => 1400,
			'content'       => vibemono_pattern_creative_footer_layout(),
		)
	);
	register_block_pattern(
		'vibemono/login-panel',
		array(
			'title'         => __( 'Login Panel', 'vibemono-theme' ),
			'description'   => __( 'Landing panel that renders the VibeMono login form.', 'vibemono-theme' ),
			'categories'    => array( 'vibemono', 'auth' ),
			'keywords'      => array( 'login', 'auth', 'form' ),
			'viewportWidth' => 1200,
			'content'       => vibemono_pattern_login_panel(),
		)
	);
	register_block_pattern(
		'vibemono/register-panel',
		array(
			'title'         => __( 'Register Panel', 'vibemono-theme' ),
			'description'   => __( 'Landing panel that renders the VibeMono registration form.', 'vibemono-theme' ),
			'categories'    => array( 'vibemono', 'auth' ),
			'keywords'      => array( 'signup', 'register', 'auth' ),
			'viewportWidth' => 1200,
			'content'       => vibemono_pattern_registration_panel(),
		)
	);
}
add_action( 'init', 'vibemono_register_block_patterns', 30 );

/**
 * Pattern markup helpers.
 */
function vibemono_pattern_creative_hero_banner() {
	return '<!-- wp:group {'
		. '"align":"full","style":{"spacing":{"padding":{"top":"4rem","bottom":"4rem","left":"4rem","right":"4rem"},"blockGap":"1rem"},"color":{"background":"#a8dadc","text":"#1d3557"}},"layout":{"inherit":false}} -->'
		. '<div class="wp-block-group alignfull has-background" style="background-color:#a8dadc;color:#1d3557;padding-top:4rem;padding-right:4rem;padding-bottom:4rem;padding-left:4rem">'
		. '<!-- wp:heading {"level":1,"style":{"typography":{"fontSize":"clamp(3.5rem,4vw,5rem)"}}} -->'
		. '<h1 class="wp-block-heading" style="font-size:clamp(3.5rem,4vw,5rem)">VibeMono Stories that pop</h1><!-- /wp:heading -->'
		. '<!-- wp:paragraph {"style":{"typography":{"fontSize":"1.25rem","lineHeight":"1.6"}}} -->'
		. '<p class="wp-block-paragraph" style="font-size:1.25rem;line-height:1.6">An oversized hero that pulls readers into editorial moments with bold typography and layered CTA energy.</p><!-- /wp:paragraph -->'
		. '<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"flex-start","flexWrap":"wrap"},"style":{"spacing":{"blockGap":"1rem"}}} -->'
		. '<div class="wp-block-buttons" style="gap:1rem">'
		. '<!-- wp:button {"className":"is-style-vibemono-solid"} --><div class="wp-block-button is-style-vibemono-solid"><a class="wp-block-button__link">Explore the world</a></div><!-- /wp:button -->'
		. '<!-- wp:button {"className":"is-style-vibemono-outline"} --><div class="wp-block-button is-style-vibemono-outline"><a class="wp-block-button__link">Join the lab</a></div><!-- /wp:button -->'
		. '</div><!-- /wp:buttons -->'
		. '</div><!-- /wp:group -->';
}

function vibemono_pattern_asymmetric_3_column_feature() {
	return '<!-- wp:columns {"align":"wide","className":"vibemono-asymmetric-feature","style":{"spacing":{"blockGap":"2rem"}}} -->'
		. '<div class="wp-block-columns alignwide vibemono-asymmetric-feature" style="gap:2rem">'
		. '<!-- wp:column {"width":"25%"} --><div class="wp-block-column" style="flex-basis:25%">'
		. '<!-- wp:image {"align":"center","sizeSlug":"full","linkDestination":"none"} --><figure class="wp-block-image aligncenter size-full"><img src="https://via.placeholder.com/120" alt="Icon"/></figure><!-- /wp:image -->'
		. '<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Signal Design</h3><!-- /wp:heading -->'
		. '<!-- wp:list --><ul><li>Brand strategy</li><li>Spatial typography</li></ul><!-- /wp:list -->'
		. '</div><!-- /wp:column -->'
		. '<!-- wp:column {"width":"50%","style":{"color":{"background":"#457b9d","text":"#f1faee"},"spacing":{"padding":{"top":"2rem","bottom":"2rem","left":"2rem","right":"2rem"}}}} -->'
		. '<div class="wp-block-column has-text-color has-background" style="background-color:#457b9d;color:#f1faee;padding:2rem 2rem 2rem 2rem;flex-basis:50%">'
		. '<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Spatial Storytelling</h3><!-- /wp:heading -->'
		. '<!-- wp:paragraph {"style":{"typography":{"fontSize":"1.15rem"}}} -->'
		. '<p class="wp-block-paragraph" style="font-size:1.15rem">Pair visuals, facts, and motion to anchor narratives in the VibeMono palette.</p><!-- /wp:paragraph -->'
		. '<!-- wp:list --><ul><li>Immersive galleries</li><li>Structured case studies</li><li>Humanized data</li></ul><!-- /wp:list -->'
		. '</div><!-- /wp:column -->'
		. '<!-- wp:column {"width":"25%"} --><div class="wp-block-column" style="flex-basis:25%">'
		. '<!-- wp:image {"align":"center","sizeSlug":"full","linkDestination":"none"} --><figure class="wp-block-image aligncenter size-full"><img src="https://via.placeholder.com/120" alt="Icon"/></figure><!-- /wp:image -->'
		. '<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Pulse Ops</h3><!-- /wp:heading -->'
		. '<!-- wp:list --><ul><li>Systems design</li><li>Research loops</li><li>Client rituals</li></ul><!-- /wp:list -->'
		. '</div><!-- /wp:column -->'
		. '</div><!-- /wp:columns -->';
}

function vibemono_pattern_dynamic_post_grid_section() {
	return '<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"3rem","bottom":"3rem","left":"4rem","right":"4rem"},"blockGap":"2rem"}},"backgroundColor":"base"} -->'
		. '<div class="wp-block-group alignfull has-background" style="padding:3rem 4rem;background-color:#f1faee">'
		. '<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Latest dispatches</h2><!-- /wp:heading -->'
		. '<!-- wp:query {"queryId":5,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date"},"className":"vibemono-post-grid","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","gap":"2rem"}} -->'
		. '<div class="wp-block-query vibemono-post-grid">'
		. '<!-- wp:post-template -->'
		. '<!-- wp:group {"className":"vibemono-post-card","style":{"border":{"color":"#1d3557","width":"4px","style":"solid"},"spacing":{"padding":"1.5rem","blockGap":"1rem"}}} -->'
		. '<div class="wp-block-group vibemono-post-card" style="border:4px solid #1d3557;padding:1.5rem">'
		. '<!-- wp:post-featured-image {"isLink":true,"sizeSlug":"large"} /-->'
		. '<!-- wp:post-title {"isLink":true,"style":{"typography":{"fontSize":"1.75rem","fontWeight":"700"}}} /-->'
		. '<!-- wp:post-excerpt {"moreText":"Keep exploring"} /-->'
		. '</div><!-- /wp:group -->'
		. '<!-- /wp:post-template -->'
		. '</div><!-- /wp:query -->'
		. '</div><!-- /wp:group -->';
}

function vibemono_pattern_creative_footer_layout() {
	return '<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"4rem","bottom":"4rem","left":"4rem","right":"4rem"},"blockGap":"0.75rem"},"color":{"background":"#1d3557","text":"#f1faee"}}} -->'
		. '<div class="wp-block-group alignfull has-background" style="background-color:#1d3557;color:#f1faee;padding:4rem">'
		. '<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":"2rem"}}} -->'
		. '<div class="wp-block-columns alignwide" style="gap:2rem">'
		. '<!-- wp:column -->'
		. '<div class="wp-block-column">'
		. '<!-- wp:site-title {"level":3,"style":{"typography":{"fontSize":"2rem","letterSpacing":"0.3em"}}} /-->'
		. '<!-- wp:paragraph -->'
		. '<p class="wp-block-paragraph">VibeMono — editorial systems for bold future-forward brands.</p><!-- /wp:paragraph -->'
		. '</div>'
		. '<!-- /wp:column -->'
		. '<!-- wp:column -->'
		. '<div class="wp-block-column">'
		. '<!-- wp:navigation {"overlayMenu":"never","layout":{"type":"flex","justifyContent":"space-between"}} /-->'
		. '</div>'
		. '<!-- /wp:column -->'
		. '<!-- wp:column -->'
		. '<div class="wp-block-column">'
		. '<!-- wp:social-links {"iconColor":"base","iconBackgroundColor":"transparent","openInNewTab":true,"className":"vibemono-social-links"} -->'
		. '<ul class="wp-block-social-links vibemono-social-links has-icon-color has-icon-background-color has-transparent-icon-background-color" style="gap:1rem">'
		. '<!-- wp:social-link {"url":"https://instagram.com","service":"instagram"} /-->'
		. '<!-- wp:social-link {"url":"https://behance.net","service":"behance"} /-->'
		. '<!-- wp:social-link {"url":"https://dribbble.com","service":"dribbble"} /-->'
		. '</ul><!-- /wp:social-links -->'
		. '<!-- /wp:column -->'
		. '</div><!-- /wp:columns -->'
		. '</div><!-- /wp:group -->';
}

function vibemono_pattern_login_panel() {
	return '<!-- wp:group {"align":"full","style":{"color":{"background":"#f1faee","text":"#1d3557"},"spacing":{"padding":{"top":"4rem","bottom":"4rem","left":"3rem","right":"3rem"}}},"layout":{"inherit":false}} -->'
		. '<div class="wp-block-group alignfull has-background" style="background-color:#f1faee;color:#1d3557;padding:4rem 3rem;">'
		. '<!-- wp:group {"style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"constrained"}} -->'
		. '<div class="wp-block-group">'
		. '<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"2rem","textTransform":"uppercase","letterSpacing":"0.3em"}}} -->'
		. '<h3 class="wp-block-heading" style="font-size:2rem;text-transform:uppercase;letter-spacing:0.3em">Already a member</h3>'
		. '<!-- /wp:heading -->'
		. '<!-- wp:paragraph {"style":{"typography":{"fontSize":"1.1rem","fontStyle":"italic"}}} -->'
		. '<p class="wp-block-paragraph" style="font-size:1.1rem;font-style:italic">Sign in to keep your projects moving.</p>'
		. '<!-- /wp:paragraph -->'
		. '<!-- wp:group {"style":{"border":{"style":"solid","width":"3px","color":"#1d3557"},"spacing":{"padding":{"top":"2rem","bottom":"2rem","left":"2rem","right":"2rem"}}},"layout":{"inherit":false}} -->'
		. '<div class="wp-block-group" style="border-width:3px;border-style:solid;border-color:#1d3557;padding:2rem;">'
		. '<!-- wp:shortcode --><div>[vibe_login_form]</div><!-- /wp:shortcode -->'
		. '</div><!-- /wp:group -->'
		. '<!-- /wp:group -->'
		. '</div><!-- /wp:group -->'
		. '</div><!-- /wp:group -->';
}

function vibemono_pattern_registration_panel() {
	return '<!-- wp:group {"align":"full","style":{"color":{"background":"#1d3557","text":"#f1faee"},"spacing":{"padding":{"top":"4rem","bottom":"4rem","left":"3rem","right":"3rem"}}},"layout":{"inherit":false}} -->'
		. '<div class="wp-block-group alignfull has-background" style="background-color:#1d3557;color:#f1faee;padding:4rem 3rem;">'
		. '<!-- wp:group {"style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"constrained"}} -->'
		. '<div class="wp-block-group">'
		. '<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"2rem","textTransform":"uppercase","letterSpacing":"0.3em"}}} -->'
		. '<h3 class="wp-block-heading" style="font-size:2rem;text-transform:uppercase;letter-spacing:0.3em">Join the lab</h3>'
		. '<!-- /wp:heading -->'
		. '<!-- wp:paragraph {"style":{"typography":{"fontSize":"1.1rem","fontStyle":"italic"}}} -->'
		. '<p class="wp-block-paragraph" style="font-size:1.1rem;font-style:italic">Create an account and start exploring.</p>'
		. '<!-- /wp:paragraph -->'
		. '<!-- wp:group {"style":{"border":{"style":"solid","width":"3px","color":"#a8dadc"},"spacing":{"padding":{"top":"2rem","bottom":"2rem","left":"2rem","right":"2rem"}}},"layout":{"inherit":false}} -->'
		. '<div class="wp-block-group" style="border-width:3px;border-style:solid;border-color:#a8dadc;padding:2rem;">'
		. '<!-- wp:shortcode --><div>[vibe_registration_form]</div><!-- /wp:shortcode -->'
		. '</div><!-- /wp:group -->'
		. '<!-- /wp:group -->'
		. '</div><!-- /wp:group -->'
		. '</div><!-- /wp:group -->';
}
