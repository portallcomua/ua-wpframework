<?php
/**
 * Starter templates and safe, repeatable demo importer.
 *
 * @package UA_WP_Framework
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function uawpf_starter_catalog() {
	$catalog = array(
		'business' => array( 'title' => 'Business & Services', 'preview' => 'business.svg', 'pages' => array(
			'home' => array( 'Home', 'A clear introduction to your business, services and results.', '<h1>We help your business grow</h1><p>Professional services, clear process and measurable results.</p><h2>What we do</h2><p>Describe your core services and the value clients receive.</p><h2>Why choose us</h2><p>Experience, transparent communication and reliable delivery.</p><h2>Contact us</h2><p>Tell visitors how to request a consultation.</p>' ),
			'about' => array( 'About us', 'Our story and approach.', '<h1>About our company</h1><p>Introduce your team, experience and values.</p><h2>Our approach</h2><p>Explain how you work with customers.</p>' ),
			'services' => array( 'Services', 'Services and expertise.', '<h1>Our services</h1><h2>Service one</h2><p>Describe the result and scope.</p><h2>Service two</h2><p>Describe the result and scope.</p><h2>Service three</h2><p>Describe the result and scope.</p>' ),
			'contact' => array( 'Contact', 'Contact information and enquiry details.', '<h1>Contact us</h1><p>Phone: [your phone]</p><p>Email: [your email]</p><p>Address: [your address]</p>' ),
		) ),
		'saas' => array( 'title' => 'SaaS / Product', 'preview' => 'saas.svg', 'pages' => array(
			'home' => array( 'Home', 'Product landing page.', '<h1>One workspace. Better work.</h1><p>Explain your product promise in one sentence.</p><h2>Everything your team needs</h2><p>Feature one · Feature two · Feature three.</p><h2>Plans</h2><p>Present plans and a clear call to action.</p>' ),
			'features' => array( 'Features', 'Product features.', '<h1>Product features</h1><p>Show the key workflows and benefits.</p>' ),
			'pricing' => array( 'Pricing', 'Plans and pricing.', '<h1>Simple pricing</h1><p>Describe each plan and what is included.</p>' ),
			'contact' => array( 'Contact', 'Contact sales.', '<h1>Talk to our team</h1><p>Provide your sales contact details.</p>' ),
		) ),
		'portfolio' => array( 'title' => 'Portfolio', 'preview' => 'portfolio.svg', 'pages' => array(
			'home' => array( 'Home', 'Personal portfolio.', '<h1>Hi, I am [Your Name]</h1><p>I create thoughtful digital experiences.</p><h2>Selected work</h2><p>Showcase your strongest projects.</p>' ),
			'projects' => array( 'Projects', 'Project gallery.', '<h1>Selected projects</h1><p>Add project descriptions, images and outcomes.</p>' ),
			'about' => array( 'About', 'About the author.', '<h1>About me</h1><p>Share your background and approach.</p>' ),
			'contact' => array( 'Contact', 'Contact details.', '<h1>Let’s work together</h1><p>Add your email and social links.</p>' ),
		) ),
		'promo' => array( 'title' => 'Promotional Landing', 'preview' => 'promo.svg', 'pages' => array(
			'home' => array( 'Home', 'Campaign landing page.', '<h1>Meet something worth sharing</h1><p>Introduce your offer and its main benefit.</p><h2>What is included</h2><p>List the main benefits and terms.</p><h2>Get started</h2><p>Add your call to action.</p>' ),
			'details' => array( 'Offer details', 'Campaign details.', '<h1>Offer details</h1><p>Explain the offer, dates and conditions.</p>' ),
			'faq' => array( 'FAQ', 'Frequently asked questions.', '<h1>Frequently asked questions</h1><h2>How does it work?</h2><p>Explain the process.</p>' ),
			'contact' => array( 'Contact', 'Contact details.', '<h1>Contact</h1><p>Provide support contact details.</p>' ),
		) ),
		'news' => array( 'title' => 'News / Media', 'preview' => 'news.svg', 'pages' => array(
			'home' => array( 'Home', 'News homepage.', '<h1>Latest news</h1><p>Use the posts page to publish current stories and updates.</p><h2>Top stories</h2><p>Feature important editorial content here.</p>' ),
			'about' => array( 'About the newsroom', 'Editorial information.', '<h1>About us</h1><p>Describe the publication and editorial standards.</p>' ),
			'advertise' => array( 'Advertise', 'Advertising information.', '<h1>Advertise with us</h1><p>Describe available placements and contact details.</p>' ),
			'contact' => array( 'Contact', 'Editorial contact.', '<h1>Contact the newsroom</h1><p>Add editorial contact details.</p>' ),
		) ),
		'magazine' => array( 'title' => 'Magazine / Blog', 'preview' => 'magazine.svg', 'pages' => array(
			'home' => array( 'Home', 'Magazine homepage.', '<h1>Stories, ideas and inspiration</h1><p>Publish articles by category and highlight featured stories.</p>' ),
			'about' => array( 'About', 'About the magazine.', '<h1>About this magazine</h1><p>Describe your publication and contributors.</p>' ),
			'authors' => array( 'Authors', 'Contributor information.', '<h1>Our authors</h1><p>Introduce writers and contributors.</p>' ),
			'contact' => array( 'Contact', 'Contact details.', '<h1>Contact</h1><p>Provide editorial contact information.</p>' ),
		) ),
		'store' => array( 'title' => 'WooCommerce — Universal', 'preview' => 'store.svg', 'pages' => array(
			'home' => array( 'Home', 'Store homepage.', '<h1>Welcome to our store</h1><p>Discover products selected for you.</p><h2>Shop categories</h2><p>Introduce your product categories.</p>' ),
			'about' => array( 'About', 'About the store.', '<h1>About our store</h1><p>Explain your products and service.</p>' ),
			'delivery' => array( 'Delivery & Returns', 'Delivery information.', '<h1>Delivery and returns</h1><p>Publish your delivery and return terms.</p>' ),
			'contact' => array( 'Contact', 'Customer support.', '<h1>Customer support</h1><p>Add your support details.</p>' ),
		) ),
		'fashion' => array( 'title' => 'WooCommerce — Fashion', 'preview' => 'fashion.svg', 'pages' => array(
			'home' => array( 'Home', 'Fashion storefront.', '<h1>New season. Your style.</h1><p>Showcase collections and new arrivals.</p><h2>Featured collection</h2><p>Introduce your latest collection.</p>' ),
			'collections' => array( 'Collections', 'Fashion collections.', '<h1>Collections</h1><p>Describe your seasonal collections.</p>' ),
			'sizing' => array( 'Size guide', 'Sizing information.', '<h1>Size guide</h1><p>Add your measurements and fitting advice.</p>' ),
			'contact' => array( 'Contact', 'Customer support.', '<h1>Contact</h1><p>Add your support contact details.</p>' ),
		) ),
		'electronics' => array( 'title' => 'WooCommerce — Electronics', 'preview' => 'electronics.svg', 'pages' => array(
			'home' => array( 'Home', 'Electronics storefront.', '<h1>Technology that works for you</h1><p>Highlight reliable devices and accessories.</p><h2>Popular categories</h2><p>Introduce your main categories.</p>' ),
			'brands' => array( 'Brands', 'Brands and manufacturers.', '<h1>Brands</h1><p>List the brands available in your store.</p>' ),
			'warranty' => array( 'Warranty', 'Warranty information.', '<h1>Warranty and service</h1><p>Explain warranty and support terms.</p>' ),
			'contact' => array( 'Contact', 'Customer support.', '<h1>Contact</h1><p>Add your support contact details.</p>' ),
		) ),
		'catalog' => array( 'title' => 'WooCommerce — Catalog', 'preview' => 'catalog.svg', 'pages' => array(
			'home' => array( 'Home', 'Product catalog.', '<h1>Explore our catalog</h1><p>Browse products and find what you need.</p>' ),
			'categories' => array( 'Categories', 'Catalog categories.', '<h1>Product categories</h1><p>Describe your main catalog categories.</p>' ),
			'about' => array( 'About', 'About the catalog.', '<h1>About our catalog</h1><p>Explain your assortment and service.</p>' ),
			'contact' => array( 'Contact', 'Contact details.', '<h1>Contact</h1><p>Add your contact information.</p>' ),
		) ),
	);
	return apply_filters( 'uawpf_starter_catalog', $catalog );
}

/**
 * Build complete, styled starter-page content. These are real page layouts,
 * not placeholder copy; editorial templates include a live posts feed.
 */
function uawpf_starter_render_page( $template, $slug, $page ) {
	$designs = array(
		'business' => array( 'eyebrow' => 'BUSINESS / SERVICES', 'headline' => 'Make your next move a confident one.', 'lead' => 'A clear, professional starting point for presenting your services, your people and the results you deliver.', 'cta' => 'Book a consultation', 'cards' => array( array( '01', 'Strategy first', 'A clear plan shaped around your goals, customers and next steps.' ), array( '02', 'Work that delivers', 'Practical expertise, thoughtful execution and measurable progress.' ), array( '03', 'A team beside you', 'Straight answers, reliable support and communication at every stage.' ) ), 'accent' => 'blue' ),
		'saas' => array( 'eyebrow' => 'PRODUCT PLATFORM', 'headline' => 'Less busywork. More meaningful progress.', 'lead' => 'Introduce your product with a focused promise, the features that matter and a simple path to get started.', 'cta' => 'Start your free trial', 'cards' => array( array( '01', 'One clear workspace', 'Bring important work, information and people together.' ), array( '02', 'Automation that helps', 'Replace repetitive steps with simple, dependable workflows.' ), array( '03', 'Insights you can use', 'See what is happening and decide what to do next.' ) ), 'accent' => 'violet' ),
		'portfolio' => array( 'eyebrow' => 'INDEPENDENT CREATIVE', 'headline' => 'Ideas made real. Work made to matter.', 'lead' => 'A personal portfolio to introduce your practice, feature selected projects and turn visitors into collaborators.', 'cta' => 'Discuss a project', 'cards' => array( array( '01', 'Selected work', 'Lead with your strongest projects and the story behind each one.' ), array( '02', 'How I work', 'Show your process, your point of view and what makes your approach distinct.' ), array( '03', 'Let’s connect', 'Make it easy for the right people to start a conversation.' ) ), 'accent' => 'dark' ),
		'promo' => array( 'eyebrow' => 'LIMITED CAMPAIGN', 'headline' => 'A better choice starts right here.', 'lead' => 'A focused campaign landing page with a strong offer, clear benefits and one unmistakable next step.', 'cta' => 'Claim the offer', 'cards' => array( array( '01', 'The benefit', 'Lead with the most valuable outcome your offer provides.' ), array( '02', 'What is included', 'Explain the details, terms and value without unnecessary clutter.' ), array( '03', 'Easy next step', 'Give visitors one clear action and remove friction from the decision.' ) ), 'accent' => 'orange' ),
		'news' => array( 'eyebrow' => 'THE DAILY EDITION', 'headline' => 'The stories shaping what happens next.', 'lead' => 'A modern editorial front page with featured coverage, clear sections and a live feed of your latest reporting.', 'cta' => 'Explore the latest', 'cards' => array( array( '01', 'Latest reporting', 'Publish timely stories with strong images, summaries and clear headlines.' ), array( '02', 'Topics that matter', 'Organise coverage into sections readers can follow.' ), array( '03', 'A trusted voice', 'Introduce your newsroom, standards and editorial mission.' ) ), 'accent' => 'red' ),
		'magazine' => array( 'eyebrow' => 'THE JOURNAL', 'headline' => 'Stories, ideas and inspiration for curious minds.', 'lead' => 'An elegant magazine and blog layout for features, useful guides, interviews and voices worth following.', 'cta' => 'Read the stories', 'cards' => array( array( '01', 'Fresh perspectives', 'Bring forward original stories, interviews and useful ideas.' ), array( '02', 'Explore by interest', 'Use categories to help readers discover more of what they love.' ), array( '03', 'Meet the authors', 'Build a recognisable editorial voice and contributor community.' ) ), 'accent' => 'green' ),
		'store' => array( 'eyebrow' => 'THE ONLINE STORE', 'headline' => 'Good finds. A better way to shop.', 'lead' => 'A flexible storefront foundation for introducing your range, highlighting popular products and building customer confidence.', 'cta' => 'Shop all products', 'cards' => array( array( '01', 'Curated selection', 'Present your range in clear categories that are easy to explore.' ), array( '02', 'A smooth checkout', 'Help customers move from discovery to purchase with confidence.' ), array( '03', 'Support that helps', 'Make delivery, returns and customer care easy to find.' ) ), 'accent' => 'amber' ),
		'fashion' => array( 'eyebrow' => 'NEW COLLECTION', 'headline' => 'Find your look. Make it yours.', 'lead' => 'A clean fashion storefront for seasonal edits, featured collections and new arrivals.', 'cta' => 'Discover the collection', 'cards' => array( array( '01', 'New arrivals', 'Give the latest pieces the attention they deserve.' ), array( '02', 'Collections', 'Tell a visual story around each season, mood or edit.' ), array( '03', 'Fit and details', 'Help shoppers choose with sizing, materials and care information.' ) ), 'accent' => 'rose' ),
		'electronics' => array( 'eyebrow' => 'TECH / ELECTRONICS', 'headline' => 'Technology for the way you live.', 'lead' => 'A product-led electronics store that makes categories, key specifications and support easy to navigate.', 'cta' => 'Browse devices', 'cards' => array( array( '01', 'Explore categories', 'Make devices and accessories simple to compare.' ), array( '02', 'Clear product details', 'Highlight specifications, compatibility and useful benefits.' ), array( '03', 'Service you can trust', 'Put warranty, delivery and support information within reach.' ) ), 'accent' => 'cyan' ),
		'catalog' => array( 'eyebrow' => 'PRODUCT CATALOG', 'headline' => 'Find exactly what you are looking for.', 'lead' => 'A straightforward catalog experience built around discoverable categories, useful product details and easy enquiries.', 'cta' => 'Explore the catalog', 'cards' => array( array( '01', 'Clear categories', 'Organise a broad assortment into useful product groups.' ), array( '02', 'Useful information', 'Give visitors the details they need to compare options.' ), array( '03', 'Ask and decide', 'Make it easy to request a quote or ask a product question.' ) ), 'accent' => 'slate' ),
	);
	$design = isset( $designs[ $template ] ) ? $designs[ $template ] : $designs['business'];
	$home_titles = array( 'business' => 'Business that moves you forward', 'saas' => 'A smarter way to work', 'portfolio' => 'Selected work and ideas', 'promo' => 'Discover the offer', 'news' => 'Latest stories and reporting', 'magazine' => 'The latest from the journal', 'store' => 'Featured products', 'fashion' => 'The latest collection', 'electronics' => 'Featured technology', 'catalog' => 'Explore our products' );
	$title = 'home' === $slug ? $design['headline'] : $page[0];
	$lead = 'home' === $slug ? $design['lead'] : $page[1];
	$cards = '';
	foreach ( $design['cards'] as $card ) {
		$cards .= '<article class="uawpf-demo-card"><span class="uawpf-demo-card-number">' . esc_html( $card[0] ) . '</span><h3>' . esc_html( $card[1] ) . '</h3><p>' . esc_html( $card[2] ) . '</p></article>';
	}
	$hero = '<section class="uawpf-demo-hero"><div class="uawpf-demo-hero-copy"><span class="uawpf-demo-eyebrow">' . esc_html( $design['eyebrow'] ) . '</span><h1>' . esc_html( $title ) . '</h1><p>' . esc_html( $lead ) . '</p><a class="uawpf-demo-button" href="#uawpf-demo-content">' . esc_html( 'home' === $slug ? $design['cta'] : 'Discover more' ) . ' <span aria-hidden="true">→</span></a></div><div class="uawpf-demo-art" aria-hidden="true"><span class="uawpf-demo-art-orbit"></span><span class="uawpf-demo-art-panel"></span><span class="uawpf-demo-art-card"></span><span class="uawpf-demo-art-dot"></span></div></section>';
	$features = '<section class="uawpf-demo-features"><div class="uawpf-demo-section-intro"><span class="uawpf-demo-eyebrow">' . esc_html( 'THE DIFFERENCE' ) . '</span><h2>' . esc_html( 'Everything starts with a better experience.' ) . '</h2><p>' . esc_html( 'A flexible section to explain what makes your business, product or publication worth choosing.' ) . '</p></div><div class="uawpf-demo-card-grid">' . $cards . '</div></section>';
	$extra = '';
	if ( 'news' === $template || 'magazine' === $template ) {
		$extra = '<section id="uawpf-demo-content" class="uawpf-demo-latest"><div class="uawpf-demo-section-intro"><span class="uawpf-demo-eyebrow">' . esc_html( 'JUST PUBLISHED' ) . '</span><h2>' . esc_html( $home_titles[ $template ] ) . '</h2></div>[uawpf_latest_posts count="6"]</section>';
	} elseif ( in_array( $template, array( 'store', 'fashion', 'electronics', 'catalog' ), true ) ) {
		$extra = '<section id="uawpf-demo-content" class="uawpf-demo-latest"><div class="uawpf-demo-section-intro"><span class="uawpf-demo-eyebrow">' . esc_html( 'SHOP THE RANGE' ) . '</span><h2>' . esc_html( $home_titles[ $template ] ) . '</h2></div>' . ( class_exists( 'WooCommerce' ) ? '[products limit="4" columns="4" orderby="date" order="DESC"]' : '<p>' . esc_html( 'Install and activate WooCommerce to display products here. The rest of this page is ready to customise.' ) . '</p>' ) . '</section>';
	} else {
		$extra = '<section id="uawpf-demo-content" class="uawpf-demo-cta"><div><span class="uawpf-demo-eyebrow">' . esc_html( 'READY WHEN YOU ARE' ) . '</span><h2>' . esc_html( 'Let’s make something great together.' ) . '</h2><p>' . esc_html( 'Replace this text with your story, offer or next step. Every section is editable in the WordPress block editor.' ) . '</p></div><a class="uawpf-demo-button" href="' . esc_url( home_url( '/' ) ) . '">' . esc_html( 'Get in touch' ) . ' <span aria-hidden="true">→</span></a></section>';
	}
	if ( 'home' !== $slug ) {
		$extra = '<section id="uawpf-demo-content" class="uawpf-demo-inner"><div class="uawpf-demo-section-intro"><span class="uawpf-demo-eyebrow">' . esc_html( $design['eyebrow'] ) . '</span><h2>' . esc_html( $page[0] ) . '</h2><p>' . esc_html( $lead ) . '</p></div><div class="uawpf-demo-card-grid">' . $cards . '</div><div class="uawpf-demo-cta"><div><h2>' . esc_html( 'Have a question? Let’s talk.' ) . '</h2><p>' . esc_html( 'Add your contact details and a clear next step here.' ) . '</p></div><a class="uawpf-demo-button" href="' . esc_url( home_url( '/' ) ) . '">' . esc_html( 'Get in touch' ) . ' <span aria-hidden="true">→</span></a></div></section>';
	}
	return '<div class="uawpf-demo uawpf-demo-' . esc_attr( $template ) . ' uawpf-accent-' . esc_attr( $design['accent'] ) . '">' . $hero . $features . $extra . '</div>';
}

/** Live, image-led article feed used by the News and Magazine starter pages. */
function uawpf_starter_latest_posts_shortcode( $atts ) {
	$atts = shortcode_atts( array( 'count' => 6 ), $atts, 'uawpf_latest_posts' );
	$query = new WP_Query( array( 'post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => max( 1, min( 12, absint( $atts['count'] ) ) ), 'ignore_sticky_posts' => true ) );
	if ( ! $query->have_posts() ) {
		return '<p class="uawpf-demo-empty">' . esc_html__( 'Your published articles will appear here. Create your first post to populate this section.', 'ua-wpframework' ) . '</p>';
	}
	ob_start();
	echo '<div class="uawpf-demo-post-grid">';
	while ( $query->have_posts() ) {
		$query->the_post();
		echo '<article class="uawpf-demo-post">';
		if ( has_post_thumbnail() ) { echo '<a class="uawpf-demo-post-image" href="' . esc_url( get_permalink() ) . '">' . get_the_post_thumbnail( get_the_ID(), 'large' ) . '</a>'; }
		echo '<div class="uawpf-demo-post-body"><span class="uawpf-demo-post-date">' . esc_html( get_the_date() ) . '</span><h3><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a></h3><p>' . esc_html( wp_trim_words( get_the_excerpt(), 24 ) ) . '</p><a class="uawpf-demo-post-more" href="' . esc_url( get_permalink() ) . '">' . esc_html__( 'Read more', 'ua-wpframework' ) . ' →</a></div></article>';
	}
	echo '</div>';
	wp_reset_postdata();
	return ob_get_clean();
}
add_shortcode( 'uawpf_latest_posts', 'uawpf_starter_latest_posts_shortcode' );
function uawpf_starter_admin_menu() {
	add_theme_page( __( 'Starter Templates', 'ua-wpframework' ), __( 'Starter Templates', 'ua-wpframework' ), 'edit_theme_options', 'uawpf-starter-templates', 'uawpf_starter_admin_page' );
}
add_action( 'admin_menu', 'uawpf_starter_admin_menu', 31 );
function uawpf_starter_admin_page() {
	if ( ! current_user_can( 'edit_theme_options' ) ) { return; }
	$catalog = uawpf_starter_catalog(); $last = get_option( 'uawpf_starter_last_import', array() );
	?>
	<div class="wrap"><h1><?php esc_html_e( 'Starter Templates', 'ua-wpframework' ); ?></h1>
	<?php if ( isset( $_GET['imported'] ) ) : ?>
		<div class="notice notice-success is-dismissible"><p><?php echo esc_html( sprintf( __( 'Import finished: %1$d pages created, %2$d existing pages skipped, %3$d errors.', 'ua-wpframework' ), absint( $_GET['imported'] ), absint( $_GET['skipped'] ?? 0 ), absint( $_GET['errors'] ?? 0 ) ) ); ?></p><?php if ( ! empty( $last['errors'] ) ) : ?><ul><?php foreach ( $last['errors'] as $error ) : ?><li><?php echo esc_html( $error ); ?></li><?php endforeach; ?></ul><?php endif; ?></div>
	<?php elseif ( isset( $_GET['rolled_back'] ) ) : ?>
		<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Rollback finished. Only unchanged items created by the importer were eligible for removal.', 'ua-wpframework' ); ?></p></div>
	<?php endif; ?>
	<p><?php esc_html_e( 'Import a styled, editable starter site with complete page sections. New pages use unique template-specific URLs; existing content is not overwritten.', 'ua-wpframework' ); ?></p>
	<div class="uawpf-starter-grid" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:16px;max-width:1100px">
	<?php foreach ( $catalog as $key => $template ) : ?><div class="uawpf-starter-card" style="background:#fff;border:1px solid #dcdcde;padding:18px;border-radius:8px;overflow:hidden"><img class="uawpf-starter-preview" src="<?php echo esc_url( get_template_directory_uri() . '/assets/previews/' . $template['preview'] ); ?>" alt="<?php echo esc_attr( $template['title'] ); ?>" loading="lazy" style="display:block;width:calc(100% + 36px);height:auto;aspect-ratio:16/9;object-fit:cover;margin:-18px -18px 16px;border-bottom:1px solid #dcdcde"><h2><?php echo esc_html( $template['title'] ); ?></h2><p><?php echo esc_html( sprintf( __( '%d styled starter pages, menu and homepage setup', 'ua-wpframework' ), count( $template['pages'] ) ) ); ?></p><form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"><?php wp_nonce_field( 'uawpf_import_' . $key ); ?><input type="hidden" name="action" value="uawpf_starter_import"><input type="hidden" name="uawpf_starter_action" value="import"><input type="hidden" name="template" value="<?php echo esc_attr( $key ); ?>"><details style="margin:10px 0"><summary><?php esc_html_e( 'Select import components', 'ua-wpframework' ); ?></summary><p><strong><?php esc_html_e( 'Pages', 'ua-wpframework' ); ?></strong></p><?php foreach ( $template['pages'] as $slug => $page ) : ?><label style="display:block"><input type="checkbox" name="import_pages[]" value="<?php echo esc_attr( $slug ); ?>" checked> <?php echo esc_html( $page[0] ); ?></label><?php endforeach; ?><p><label><input type="checkbox" name="import_menu" value="1" checked> <?php esc_html_e( 'Create and assign starter menu if no primary menu is assigned', 'ua-wpframework' ); ?></label></p><p><label><input type="checkbox" name="set_homepage" value="1" checked> <?php esc_html_e( 'Set imported Home page as front page when no static homepage exists', 'ua-wpframework' ); ?></label></p></details><?php if ( class_exists( 'WooCommerce' ) && in_array( $key, array( 'store', 'fashion', 'electronics', 'catalog' ), true ) ) : ?><label style="display:block;margin:10px 0"><input type="checkbox" name="import_products" value="1"> <?php esc_html_e( 'Also add 3 sample products', 'ua-wpframework' ); ?></label><?php endif; ?><button class="button button-primary"><?php esc_html_e( 'Import selected template', 'ua-wpframework' ); ?></button></form></div><?php endforeach; ?>
	</div>
	<?php if ( ! empty( $last['created'] ) || ! empty( $last['created_products'] ) || ! empty( $last['menu_created'] ) ) : ?><hr><h2><?php esc_html_e( 'Last import', 'ua-wpframework' ); ?></h2><p><?php echo esc_html( sprintf( __( 'Created %d pages and %d products. Skipped existing pages: %d.', 'ua-wpframework' ), count( $last['created'] ), count( $last['created_products'] ?? array() ), absint( $last['skipped'] ) ) ); ?></p><form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"><?php wp_nonce_field( 'uawpf_starter_rollback' ); ?><input type="hidden" name="action" value="uawpf_starter_rollback"><input type="hidden" name="uawpf_starter_action" value="rollback"><button class="button"><?php esc_html_e( 'Rollback last import (remove only unchanged items created by this importer)', 'ua-wpframework' ); ?></button></form><?php endif; ?>
	</div><?php
}

/** Fingerprint importer-created content so rollback preserves anything edited later. */
function uawpf_starter_item_hash( $post_id ) {
	$post = get_post( $post_id );
	if ( ! $post ) { return ''; }
	$payload = array( $post->post_type, $post->post_title, $post->post_content, $post->post_status, $post->post_modified_gmt );
	if ( 'product' === $post->post_type ) {
		$payload[] = get_post_meta( $post_id, '_price', true );
		$payload[] = get_post_meta( $post_id, '_regular_price', true );
		$payload[] = get_post_meta( $post_id, '_sku', true );
	}
	return hash( 'sha256', wp_json_encode( $payload ) );
}

function uawpf_starter_handle_import() {
	if ( ! is_admin() || empty( $_POST['uawpf_starter_action'] ) || ! current_user_can( 'edit_theme_options' ) ) { return; }
	$action = sanitize_key( wp_unslash( $_POST['uawpf_starter_action'] ) );
	if ( 'import' === $action ) {
		$key = isset( $_POST['template'] ) ? sanitize_key( wp_unslash( $_POST['template'] ) ) : '';
		check_admin_referer( 'uawpf_import_' . $key );
		$catalog = uawpf_starter_catalog(); if ( empty( $catalog[ $key ] ) ) { return; }
		$created = array(); $created_products = array(); $skipped = 0; $errors = array(); $page_ids = array();
		$selected_pages = isset( $_POST['import_pages'] ) ? array_map( 'sanitize_title', (array) wp_unslash( $_POST['import_pages'] ) ) : array();
		foreach ( $catalog[ $key ]['pages'] as $slug => $page ) {
			if ( ! in_array( $slug, $selected_pages, true ) ) { continue; }
			$existing = get_page_by_path( 'uawpf-' . $key . '-' . $slug, OBJECT, 'page' );
			if ( $existing ) {
				$skipped++;
				// Reuse only a matching page; never add an unrelated page to the imported menu.
				if ( (string) $existing->post_title === (string) $page[0] || get_post_meta( $existing->ID, '_uawpf_imported_template', true ) === $key ) { $page_ids[ $slug ] = (int) $existing->ID; }
				continue;
			}
			$id = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $page[0], 'post_name' => 'uawpf-' . $key . '-' . $slug, 'post_excerpt' => $page[1], 'post_content' => wp_kses_post( uawpf_starter_render_page( $key, $slug, $page ) ) ), true );
			if ( ! is_wp_error( $id ) ) { update_post_meta( $id, '_uawpf_imported_template', $key ); update_post_meta( $id, '_uawpf_imported_hash', uawpf_starter_item_hash( $id ) ); $created[] = (int) $id; $page_ids[ $slug ] = (int) $id; } else { $errors[] = $id->get_error_message(); }
		}
		$menu_id = 0; $menu_created = false; $menu_item_ids = array(); $menu_snapshot = array(); $old_locations = get_theme_mod( 'nav_menu_locations', array() );
		if ( ! empty( $_POST['import_menu'] ) && empty( $old_locations['primary'] ) && $page_ids ) {
			$menu_name = 'UA WP Framework — ' . $catalog[ $key ]['title']; $menu = wp_get_nav_menu_object( $menu_name ); $menu_created = ! $menu; $menu_id = $menu ? $menu->term_id : wp_create_nav_menu( $menu_name );
		}
		if ( $menu_id && ! is_wp_error( $menu_id ) ) {
			$items = wp_get_nav_menu_items( $menu_id ); if ( empty( $items ) ) { foreach ( $page_ids as $slug => $page_id ) { $item_id = wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => get_the_title( $page_id ), 'menu-item-object' => 'page', 'menu-item-object-id' => $page_id, 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) ); if ( ! is_wp_error( $item_id ) ) { $menu_item_ids[] = (int) $item_id; } } }
			$items_after_import = wp_get_nav_menu_items( $menu_id );
			foreach ( (array) $items_after_import as $menu_item ) { $menu_snapshot[] = array( 'id' => (int) $menu_item->ID, 'title' => (string) $menu_item->title, 'url' => (string) $menu_item->url, 'object_id' => (int) $menu_item->object_id, 'type' => (string) $menu_item->type ); }
			$locations = get_theme_mod( 'nav_menu_locations', array() ); if ( empty( $locations['primary'] ) ) { $locations['primary'] = (int) $menu_id; set_theme_mod( 'nav_menu_locations', $locations ); }
		}
		if ( ! empty( $_POST['import_products'] ) && class_exists( 'WooCommerce' ) && in_array( $key, array( 'store', 'fashion', 'electronics', 'catalog' ), true ) ) { $created_products = uawpf_starter_create_products( $key ); }
		$old_front = get_option( 'show_on_front' ); $old_page = get_option( 'page_on_front' ); $front_changed = false;
		if ( ! empty( $_POST['set_homepage'] ) && isset( $page_ids['home'] ) && ( 'posts' === $old_front || ! $old_page ) ) { $front_changed = true; update_option( 'show_on_front', 'page' ); update_option( 'page_on_front', $page_ids['home'] ); }
		update_option( 'uawpf_starter_last_import', array( 'template' => $key, 'created' => $created, 'skipped' => $skipped, 'menu_id' => is_wp_error( $menu_id ) ? 0 : (int) $menu_id, 'menu_created' => ! empty( $menu_created ), 'menu_item_ids' => $menu_item_ids, 'menu_snapshot' => $menu_snapshot, 'old_locations' => $old_locations, 'created_products' => $created_products, 'front_changed' => $front_changed, 'previous_front' => array( 'show_on_front' => $old_front, 'page_on_front' => $old_page ), 'created_at' => time(), 'errors' => $errors ) );
		wp_safe_redirect( add_query_arg( array( 'page' => 'uawpf-starter-templates', 'imported' => count( $created ), 'skipped' => $skipped, 'errors' => count( $errors ) ), admin_url( 'themes.php' ) ) ); exit;
	}
	if ( 'rollback' === $action ) {
		check_admin_referer( 'uawpf_starter_rollback' ); $last = get_option( 'uawpf_starter_last_import', array() );
		foreach ( (array) ( $last['created'] ?? array() ) as $id ) {
			$post = get_post( $id ); $saved_hash = get_post_meta( $id, '_uawpf_imported_hash', true );
			if ( $post && get_post_meta( $id, '_uawpf_imported_template', true ) === ( $last['template'] ?? '' ) && $saved_hash && hash_equals( $saved_hash, uawpf_starter_item_hash( $id ) ) ) { wp_delete_post( $id, true ); }
		}
		foreach ( (array) ( $last['created_products'] ?? array() ) as $id ) {
			$post = get_post( $id ); $saved_hash = get_post_meta( $id, '_uawpf_imported_hash', true );
			if ( $post && get_post_meta( $id, '_uawpf_imported_template', true ) === ( $last['template'] ?? '' ) && $saved_hash && hash_equals( $saved_hash, uawpf_starter_item_hash( $id ) ) ) { wp_delete_post( $id, true ); }
		}
		$menu_id = absint( $last['menu_id'] ?? 0 );
		// Remove only menu items created by this import when an existing menu was reused.
		if ( $menu_id && empty( $last['menu_created'] ) && ! empty( $last['menu_item_ids'] ) ) {
			$current_items = wp_get_nav_menu_items( $menu_id );
			$current_snapshot = array();
			foreach ( (array) $current_items as $menu_item ) {
				$current_snapshot[] = array( 'id' => (int) $menu_item->ID, 'title' => (string) $menu_item->title, 'url' => (string) $menu_item->url, 'object_id' => (int) $menu_item->object_id, 'type' => (string) $menu_item->type );
			}
			// If an administrator changed any item after import, preserve the whole menu.
			if ( $current_snapshot === (array) ( $last['menu_snapshot'] ?? array() ) ) {
				foreach ( (array) $last['menu_item_ids'] as $menu_item_id ) {
					$item = get_post( $menu_item_id );
					if ( $item && 'nav_menu_item' === $item->post_type ) { wp_delete_post( $menu_item_id, true ); }
				}
			}
		}
		if ( $menu_id && ! empty( $last['menu_created'] ) ) {
			$current_items = wp_get_nav_menu_items( $menu_id ); $current_snapshot = array();
			foreach ( (array) $current_items as $menu_item ) { $current_snapshot[] = array( 'id' => (int) $menu_item->ID, 'title' => (string) $menu_item->title, 'url' => (string) $menu_item->url, 'object_id' => (int) $menu_item->object_id, 'type' => (string) $menu_item->type ); }
			$expected_snapshot = (array) ( $last['menu_snapshot'] ?? array() );
			if ( $current_snapshot === $expected_snapshot ) { wp_delete_nav_menu( $menu_id ); }
		}
		$current_locations = get_theme_mod( 'nav_menu_locations', array() ); $old_locations = (array) ( $last['old_locations'] ?? array() );
		if ( $menu_id && isset( $current_locations['primary'] ) && (int) $current_locations['primary'] === $menu_id ) { $current_locations['primary'] = absint( $old_locations['primary'] ?? 0 ); set_theme_mod( 'nav_menu_locations', $current_locations ); }
		$previous = (array) ( $last['previous_front'] ?? array() ); if ( ! empty( $last['front_changed'] ) && isset( $previous['show_on_front'], $previous['page_on_front'] ) ) { update_option( 'show_on_front', $previous['show_on_front'] ); update_option( 'page_on_front', $previous['page_on_front'] ); }
		delete_option( 'uawpf_starter_last_import' );
		wp_safe_redirect( admin_url( 'themes.php?page=uawpf-starter-templates&rolled_back=1' ) ); exit;
	}
}
add_action( 'admin_post_uawpf_starter_import', 'uawpf_starter_handle_import' );
add_action( 'admin_post_uawpf_starter_rollback', 'uawpf_starter_handle_import' );

/** Add a very small optional product sample set only when WooCommerce is active. */
function uawpf_starter_create_products( $template ) {
	if ( ! class_exists( 'WooCommerce' ) || ! class_exists( 'WC_Product_Simple' ) ) { return array(); }
	$ids = array();
	$names = array( 'Demo product — Starter', 'Demo product — Popular', 'Demo product — New' );
	foreach ( $names as $index => $name ) {
		$existing = get_posts( array( 'post_type' => 'product', 'post_status' => array( 'publish', 'draft', 'private' ), 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => '_uawpf_imported_product_key', 'meta_value' => $template . '-' . $index ) );
		if ( $existing ) { continue; }
		$id = wp_insert_post( array( 'post_type' => 'product', 'post_status' => 'publish', 'post_title' => $name, 'post_content' => __( 'Sample product created by the UA WP Framework demo importer. Replace or delete it when preparing your real catalog.', 'ua-wpframework' ) ), true );
		if ( is_wp_error( $id ) ) { continue; }
		wp_set_object_terms( $id, 'simple', 'product_type' );
		update_post_meta( $id, '_regular_price', (string) ( 19 + $index * 10 ) );
		update_post_meta( $id, '_price', (string) ( 19 + $index * 10 ) );
		$post = get_post( $id );
		update_post_meta( $id, '_uawpf_imported_template', $template );
		update_post_meta( $id, '_uawpf_imported_hash', uawpf_starter_item_hash( $id ) );
		update_post_meta( $id, '_uawpf_imported_product_key', $template . '-' . $index );
		$ids[] = (int) $id;
	}
	return $ids;
}
