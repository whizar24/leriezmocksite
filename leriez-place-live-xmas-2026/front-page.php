<?php
/**
 * Front page — live storefront layout with Christmas copy only.
 * Parent theme templates and WooCommerce grid stay intact.
 *
 * @package Leriez_Place_Live_Xmas_2026
 */

get_header();

$shop_url   = leriez_place_wc_url( 'shop' );
$blog_img   = leriez_place_img( 'placeholders/10-blog-lace-guide.png' );
$wa_url     = leriez_place_whatsapp_url( 'Hi Leriez Place! I want to book / ask about a wig.' );
$ig_url     = leriez_place_instagram_url();
$ig_handle  = ltrim( (string) get_theme_mod( 'leriez_instagram_handle', 'leriezplace' ), '@' );
?>

<section class="hero<?php echo leriez_place_mod_on( 'leriez_show_blog_rail', false ) ? '' : ' hero--full'; ?>">
	<div class="hero-layout">
		<?php if ( leriez_place_mod_on( 'leriez_show_blog_rail', false ) ) : ?>
		<aside class="hero-blog-rail" aria-label="<?php esc_attr_e( 'Latest from the blog', 'leriez-place' ); ?>">
			<div class="blog-rail-header">
				<h3><?php esc_html_e( 'From the blog', 'leriez-place' ); ?></h3>
				<p><?php esc_html_e( 'Pinned & latest · scroll for more', 'leriez-place' ); ?></p>
			</div>
			<div class="blog-rail-list" tabindex="0">
				<?php
				$blog_q = new WP_Query(
					array(
						'posts_per_page' => 6,
						'post_status'    => 'publish',
					)
				);
				if ( $blog_q->have_posts() ) :
					$i = 0;
					while ( $blog_q->have_posts() ) :
						$blog_q->the_post();
						$i++;
						$thumb = leriez_place_post_card_thumb( get_the_ID(), $blog_img );
						?>
						<a href="<?php the_permalink(); ?>" class="blog-rail-item<?php echo 1 === $i ? ' pinned' : ''; ?>">
							<div class="blog-rail-thumb">
								<?php if ( 1 === $i ) : ?>
									<span class="blog-rail-pin"><?php esc_html_e( 'Pinned', 'leriez-place' ); ?></span>
								<?php endif; ?>
								<img src="<?php echo esc_url( $thumb ); ?>" alt="" />
							</div>
							<div class="blog-rail-body">
								<h4><?php the_title(); ?></h4>
								<time><?php echo esc_html( get_the_date( 'M j' ) ); ?></time>
							</div>
						</a>
						<?php
					endwhile;
					wp_reset_postdata();
				else :
					?>
					<a href="<?php echo esc_url( admin_url( 'post-new.php' ) ); ?>" class="blog-rail-item pinned">
						<div class="blog-rail-thumb">
							<span class="blog-rail-pin"><?php esc_html_e( 'Start', 'leriez-place' ); ?></span>
							<img src="<?php echo esc_url( $blog_img ); ?>" alt="" />
						</div>
						<div class="blog-rail-body">
							<h4><?php esc_html_e( 'Publish your first blog tip', 'leriez-place' ); ?></h4>
							<time><?php esc_html_e( 'Dynamic', 'leriez-place' ); ?></time>
						</div>
					</a>
				<?php endif; ?>
			</div>
			<p class="blog-scroll-hint">↓ scroll inside for more</p>
			<div class="blog-rail-footer">
				<a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/' ) ); ?>"><?php esc_html_e( 'View all posts →', 'leriez-place' ); ?></a>
			</div>
		</aside>
		<?php endif; ?>

		<?php $looks = leriez_live_xmas_lookbook_slides(); $first_look = isset( $looks[0] ) ? $looks[0] : array(); ?>
		<div class="hero-main" data-lookbook>
			<div class="hero-photo is-dark-slide">
				<?php foreach ( $looks as $i => $look ) : ?>
				<figure class="hero-slide<?php echo 0 === $i ? ' is-active' : ''; ?>"
					data-look-title="<?php echo esc_attr( $look['title'] ); ?>"
					data-look-spec="<?php echo esc_attr( $look['spec'] ); ?>"
					data-look-price="<?php echo esc_attr( $look['price'] ); ?>"
					data-look-view="<?php echo esc_url( $look['view'] ); ?>"
					data-look-wa="<?php echo esc_url( $look['wa'] ); ?>"
					data-src-mobile="<?php echo esc_url( $look['src_mobile'] ); ?>"
					data-object-position="<?php echo esc_attr( $look['pos'] ); ?>"
					data-object-position-mobile="<?php echo esc_attr( $look['pos_mobile'] ); ?>">
					<img src="<?php echo esc_url( $look['src'] ); ?>" alt="<?php echo esc_attr( $look['alt'] ); ?>" width="1804" height="576" <?php echo 0 === $i ? 'fetchpriority="high"' : ''; ?> loading="eager" decoding="async" />
				</figure>
				<?php endforeach; ?>
				<?php if ( $first_look ) : ?>
				<img class="hero-stage" data-look-stage src="<?php echo esc_url( $first_look['src'] ); ?>" alt="<?php echo esc_attr( $first_look['alt'] ); ?>" width="1804" height="576" fetchpriority="high" loading="eager" decoding="async" />
				<?php endif; ?>
			</div>
			<div class="xmas-gold-dust" aria-hidden="true"></div>
			<div class="xmas-fairy-lights" aria-hidden="true">
				<svg class="xmas-fairy-wire" viewBox="0 0 1200 92" preserveAspectRatio="none" focusable="false">
					<path fill="none" stroke="#0c2418" stroke-width="3.4" stroke-linecap="round" d="M0 30C36 30 58 16 96 18c52 3 78 40 132 44 58 4 86-40 154-44 70-4 92 36 158 48 64 12 96-40 168-46 78-6 102 34 176 42 72 8 108-42 186-46 74-4 108 28 130 24"/>
					<path fill="none" stroke="#1d4a30" stroke-width="1.7" stroke-linecap="round" d="M0 29C36 29 58 15 96 17c52 3 78 40 132 44 58 4 86-40 154-44 70-4 92 36 158 48 64 12 96-40 168-46 78-6 102 34 176 42 72 8 108-42 186-46 74-4 108 28 130 24"/>
					<path fill="none" stroke="#d7c4a2" stroke-width="0.6" stroke-linecap="round" stroke-dasharray="2.2 6" opacity=".55" d="M0 29C36 29 58 15 96 17c52 3 78 40 132 44 58 4 86-40 154-44 70-4 92 36 158 48 64 12 96-40 168-46 78-6 102 34 176 42 72 8 108-42 186-46 74-4 108 28 130 24"/>
				</svg>
				<span class="xmas-bulb" style="left:3.2%;top:27px"></span>
				<span class="xmas-bulb is-cranberry" style="left:9.2%;top:22px"></span>
				<span class="xmas-bulb" style="left:15.5%;top:53px"></span>
				<span class="xmas-bulb is-pine" style="left:21%;top:63px"></span>
				<span class="xmas-bulb is-gold" style="left:27.5%;top:32px"></span>
				<span class="xmas-bulb" style="left:33.5%;top:20px"></span>
				<span class="xmas-bulb is-cranberry" style="left:39.1%;top:41px"></span>
				<span class="xmas-bulb" style="left:45%;top:68px"></span>
				<span class="xmas-bulb is-gold" style="left:51.1%;top:55px"></span>
				<span class="xmas-bulb" style="left:57.3%;top:25px"></span>
				<span class="xmas-bulb is-pine" style="left:63.2%;top:25px"></span>
				<span class="xmas-bulb" style="left:69%;top:50px"></span>
				<span class="xmas-bulb is-cranberry" style="left:75.4%;top:65px"></span>
				<span class="xmas-bulb" style="left:81.2%;top:45px"></span>
				<span class="xmas-bulb is-gold" style="left:87.3%;top:20px"></span>
				<span class="xmas-bulb" style="left:93.2%;top:21px"></span>
			</div>
			<div class="xmas-hero-wreath" aria-hidden="true">
				<img src="<?php echo esc_url( leriez_live_xmas_asset( 'holiday/hero-corner-wreath.png' ) ); ?>" alt="" width="816" height="1024" />
			</div>
			<div class="hero-content">
				<div class="hero-intro">
					<div class="hero-copy">
						<h1>
							<?php echo esc_html( get_theme_mod( 'leriez_hero_title', 'Make Your Entrance Loud This' ) ); ?>
							<em><?php echo esc_html( get_theme_mod( 'leriez_hero_emphasis', 'December' ) ); ?></em>
						</h1>
					</div>
					<div class="hero-look-pills" aria-label="<?php esc_attr_e( 'Christmas lookbook slides', 'leriez-place' ); ?>">
						<?php foreach ( $looks as $i => $look ) : ?>
						<button type="button" data-look-pill data-look-index="<?php echo esc_attr( (string) $i ); ?>" aria-pressed="<?php echo 0 === $i ? 'true' : 'false'; ?>" aria-label="<?php echo esc_attr( $look['pill_label'] ); ?>"><?php echo esc_html( $look['pill'] ); ?></button>
						<?php endforeach; ?>
					</div>
				</div>
				<aside class="hero-look-card" id="hero-look-card">
					<p class="hero-look-card__kicker"><?php esc_html_e( 'Featured in this look', 'leriez-place' ); ?></p>
					<p class="hero-look-card__title" data-look-title><?php echo esc_html( $first_look['title'] ?? '' ); ?></p>
					<p class="hero-look-card__spec" data-look-spec><?php echo esc_html( $first_look['spec'] ?? '' ); ?></p>
					<p class="hero-look-card__price" data-look-price><?php echo esc_html( $first_look['price'] ?? '' ); ?></p>
					<div class="hero-look-card__actions">
						<a class="btn btn-outline" data-look-view href="<?php echo esc_url( $first_look['view'] ?? leriez_place_hair_url() ); ?>"><?php esc_html_e( 'View Unit', 'leriez-place' ); ?></a>
						<a class="btn btn-primary" data-look-book href="<?php echo esc_url( home_url( '/#booking' ) ); ?>"><?php esc_html_e( 'Book This Look', 'leriez-place' ); ?></a>
					</div>
				</aside>
				<div class="hero-trust-chip">
					<strong>★ 4.9</strong> <?php echo esc_html( get_theme_mod( 'leriez_hero_chip', 'Verified reviews · Ships UK, USA, Europe & Africa' ) ); ?>
				</div>
			</div>
		</div>
	</div>
</section>

<?php if ( leriez_place_mod_on( 'leriez_show_circles', true ) ) : ?>
<section class="circle-shortcuts" aria-label="<?php esc_attr_e( 'Shop shortcuts', 'leriez-place' ); ?>">
	<p class="circle-eyebrow">✦ <?php esc_html_e( 'DISCOVER LERIEZ PLACE', 'leriez-place' ); ?> ✦</p>
	<div class="circle-row">
		<?php
		$circles = array(
			array( 'shop', $shop_url, __( 'All products', 'leriez-place' ), __( 'All', 'leriez-place' ) ),
			array( 'hair', leriez_place_hair_url(), __( 'Hair', 'leriez-place' ), __( 'Hair', 'leriez-place' ) ),
			array( 'beauty', leriez_place_cat_url( 'beauty' ), __( 'Beauty', 'leriez-place' ), __( 'Beauty', 'leriez-place' ) ),
			array( 'lashes', leriez_place_cat_url( 'lashes' ), __( 'Lashes', 'leriez-place' ), __( 'Lashes', 'leriez-place' ) ),
			array( 'lipgloss', leriez_place_cat_url( 'lipgloss' ), __( 'Lipgloss', 'leriez-place' ), __( 'Lipgloss', 'leriez-place' ) ),
			array( 'tools', leriez_place_cat_url( 'tools' ), __( 'Tools', 'leriez-place' ), __( 'Tools', 'leriez-place' ) ),
			array( 'book', home_url( '/#booking' ), __( 'Book', 'leriez-place' ), __( 'Book', 'leriez-place' ) ),
		);
		foreach ( $circles as $circle ) :
			?>
		<a href="<?php echo esc_url( $circle[1] ); ?>" class="circle-link">
			<span class="circle-icon">
				<svg class="circle-bow" viewBox="0 0 160 96" aria-hidden="true"><use href="#xmas-ribbon"/></svg>
				<?php leriez_place_circle_icon( $circle[0], $circle[2] ); ?>
			</span>
			<span class="circle-label"><?php echo esc_html( $circle[3] ); ?></span>
		</a>
		<?php endforeach; ?>
	</div>
</section>
<?php endif; ?>

<?php if ( leriez_place_mod_on( 'leriez_show_rewards', true ) ) : ?>
<section class="membership-section" id="rewards">
	<div class="membership-card">
		<div>
			<p class="section-label"><?php esc_html_e( 'Free to join', 'leriez-place' ); ?></p>
			<h2><?php echo esc_html( get_theme_mod( 'leriez_rewards_title', 'Leriez Place Rewards Club' ) ); ?></h2>
			<p><?php echo esc_html( get_theme_mod( 'leriez_rewards_text', 'Every member gets a unique ID. Earn points when you shop, refer friends, and redeem for discounts on wigs & installs.' ) ); ?></p>
			<p class="xmas-bonus">Register and join Leriez Place Rewards Club to discover amazing benefits.</p>
			<div class="hero-actions">
				<a href="<?php echo esc_url( leriez_place_wc_url( 'account' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'Join free', 'leriez-place' ); ?></a>
				<a href="<?php echo esc_url( leriez_place_wc_url( 'account' ) ); ?>" class="btn btn-outline"><?php esc_html_e( 'Sign in', 'leriez-place' ); ?></a>
			</div>
		</div>
		<figure class="xmas-moment">
			<picture>
				<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/holiday/holiday-gift-wrap.jpg' ); ?>" alt="<?php echo esc_attr__( 'Wide Christmas scene of Santa and a client with an open velvet gift box revealing a styled HD lace wig', 'leriez-place' ); ?>" width="1280" height="720" loading="eager" decoding="async" />
			</picture>
			<figcaption><?php esc_html_e( 'Complimentary festive gift wrap on selected units.', 'leriez-place' ); ?></figcaption>
		</figure>
	</div>
</section>
<?php endif; ?>

<?php if ( leriez_place_show_sale_banner() ) : ?>
<section class="sale-strip">
	<div class="sale-card">
		<div>
			<span class="sale-tag"><?php esc_html_e( 'Seasonal Sale', 'leriez-place' ); ?></span>
			<h2><?php esc_html_e( 'Up to 30% off selected styles', 'leriez-place' ); ?></h2>
			<p><?php esc_html_e( 'Real discounts on in-stock wigs. No fake timers — sale ends when stock runs out.', 'leriez-place' ); ?></p>
		</div>
		<a href="<?php echo esc_url( $shop_url ); ?>" class="btn btn-primary"><?php esc_html_e( 'Shop the sale', 'leriez-place' ); ?></a>
	</div>
</section>
<?php endif; ?>

<?php if ( leriez_place_mod_on( 'leriez_show_pink_band', true ) ) : ?>
<section class="pink-band">
	<p class="pink-band-label"><?php esc_html_e( 'Shop by type', 'leriez-place' ); ?></p>
	<h2 class="section-title"><?php esc_html_e( '100% HUMAN HAIR', 'leriez-place' ); ?></h2>
	<div class="cat-tile-row">
		<?php
		$type_tiles = array(
			array(
				'label'    => __( 'Ready-Made', 'leriez-place' ),
				'url'      => leriez_place_cat_url( 'ready-made' ),
				'fallback' => 'placeholders/02-category-ready-made.png',
				'args'     => array( 'category_slugs' => array( 'ready-made', 'ready-made-wigs', 'wigs' ) ),
			),
			array(
				'label'    => __( 'Custom', 'leriez-place' ),
				'url'      => leriez_place_hair_url(),
				'fallback' => 'placeholders/03-category-custom.png',
				'args'     => array( 'category_slugs' => array( 'custom', 'custom-units' ) ),
			),
			array(
				'label'    => __( 'Bundles', 'leriez-place' ),
				'url'      => leriez_place_cat_url( 'bundles' ),
				'fallback' => 'placeholders/04-category-bundles.png',
				'args'     => array( 'category_slugs' => array( 'bundles', 'bundle' ) ),
			),
			array(
				'label'    => __( 'Sale', 'leriez-place' ),
				'url'      => leriez_place_cat_url( 'sale' ),
				'fallback' => 'placeholders/05-category-sale.png',
				'args'     => array(
					'category_slugs' => array( 'sale' ),
					'on_sale'        => true,
				),
			),
			array(
				'label'    => __( 'Straight', 'leriez-place' ),
				'url'      => leriez_place_hair_url(),
				'fallback' => 'placeholders/08-product-straight-wig.png',
				'args'     => array(
					'category_slugs' => array( 'straight', 'bone-straight' ),
					'style_terms'    => array( 'straight', 'bone-straight' ),
				),
			),
			array(
				'label'    => __( 'Curly', 'leriez-place' ),
				'url'      => leriez_place_hair_url(),
				'fallback' => 'placeholders/09-product-curly-wig.png',
				'args'     => array(
					'category_slugs' => array( 'curly', 'curls' ),
					'style_terms'    => array( 'curly', 'beach-curl', 'water-wave', 'deep-wave', 'kinky' ),
				),
			),
		);
		foreach ( $type_tiles as $tile ) :
			$img = leriez_place_type_tile_image( $tile['args'], $tile['fallback'], $tile['label'] );
			?>
		<a href="<?php echo esc_url( $tile['url'] ); ?>" class="cat-tile">
			<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $tile['label'] ); ?>" loading="lazy" />
			<span class="cat-tile-name"><?php echo esc_html( $tile['label'] ); ?></span>
		</a>
		<?php endforeach; ?>
	</div>
</section>
<?php endif; ?>

<?php if ( leriez_place_mod_on( 'leriez_show_products', true ) ) : ?>
			<section class="products-section" data-leriez-products="1.7.2">
	<div class="container">
		<div class="section-header">
			<div>
				<p class="section-label"><?php esc_html_e( 'Best sellers', 'leriez-place' ); ?></p>
				<h2 class="section-title"><?php esc_html_e( 'Featured wigs', 'leriez-place' ); ?></h2>
			</div>
			<a href="<?php echo esc_url( leriez_place_hair_url() ); ?>" class="btn btn-outline"><?php esc_html_e( 'View all', 'leriez-place' ); ?></a>
		</div>

		<?php if ( class_exists( 'WooCommerce' ) ) : ?>
			<?php
			// Featured wigs only — exclude Beauty / Tools / Hair Care departments.
			$exclude = implode( ',', leriez_place_non_hair_category_slugs() );
			echo do_shortcode(
				'[products limit="6" columns="6" category="' . esc_attr( $exclude ) . '" cat_operator="NOT IN" orderby="date" order="DESC" visibility="visible"]'
			);
			?>
		<?php else : ?>
			<div class="product-grid">
				<article class="product-card">
					<div class="product-image"><img src="<?php echo esc_url( leriez_place_img( 'placeholders/08-product-straight-wig.png' ) ); ?>" alt="" /></div>
					<div class="product-info"><p class="product-name"><?php esc_html_e( 'Bone Straight Wig', 'leriez-place' ); ?></p></div>
				</article>
				<article class="product-card">
					<div class="product-image"><img src="<?php echo esc_url( leriez_place_img( 'placeholders/09-product-curly-wig.png' ) ); ?>" alt="" /></div>
					<div class="product-info"><p class="product-name"><?php esc_html_e( 'Glam Curly Wig', 'leriez-place' ); ?></p></div>
				</article>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php endif; ?>

<?php if ( leriez_place_mod_on( 'leriez_show_guides', true ) ) : ?>
<section class="guide-section" id="guides">
	<div class="container">
		<p class="section-label"><?php esc_html_e( 'New here?', 'leriez-place' ); ?></p>
		<h2 class="section-title"><?php esc_html_e( 'Help me choose', 'leriez-place' ); ?></h2>
		<p class="section-sub" style="margin-bottom: 28px;"><?php esc_html_e( 'Not sure where to start? Our guides walk you through lace types, densities, and what suits your lifestyle.', 'leriez-place' ); ?></p>
		<div class="guide-grid">
			<a href="<?php echo esc_url( leriez_place_lace_guide_url() ); ?>" class="guide-card guide-card--photo">
				<figure class="xmas-moment xmas-moment--lace">
					<picture>
						<img src="<?php echo esc_url( leriez_live_xmas_asset( 'holiday/hd-lace-melt.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Northern Nigerian client with short natural braids smiling while holding a new Leriez Place wig', 'leriez-place' ); ?>" width="864" height="1152" loading="lazy" decoding="async" />
					</picture>
				</figure>
				<div>
					<p class="guide-kicker"><?php esc_html_e( 'Lace guide', 'leriez-place' ); ?></p>
					<h3><?php esc_html_e( 'New to lace wigs?', 'leriez-place' ); ?></h3>
					<p><?php esc_html_e( 'HD lace vs transparent lace, cap sizes, and what melts best on every skin tone — even under candlelight.', 'leriez-place' ); ?></p>
					<span class="guide-link"><?php esc_html_e( 'Read the guide →', 'leriez-place' ); ?></span>
				</div>
			</a>
			<a href="<?php echo esc_url( $wa_url ); ?>" class="guide-card guide-card--photo" target="_blank" rel="noopener">
				<figure class="xmas-moment xmas-moment--lace">
					<picture>
						<img src="<?php echo esc_url( leriez_live_xmas_asset( 'holiday/first-custom-guide.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'A shy client with a Leriez Place stylist learning how to wear and care for her first custom wig', 'leriez-place' ); ?>" width="864" height="1152" loading="lazy" decoding="async" />
					</picture>
				</figure>
				<div>
					<p class="guide-kicker"><?php esc_html_e( 'Custom order', 'leriez-place' ); ?></p>
					<h3><?php esc_html_e( 'First custom wig?', 'leriez-place' ); ?></h3>
					<p><?php esc_html_e( 'How to order, deposits, timelines, and what to expect from start to finish.', 'leriez-place' ); ?></p>
					<span class="guide-link"><?php esc_html_e( 'Chat on WhatsApp →', 'leriez-place' ); ?></span>
				</div>
			</a>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( leriez_place_mod_on( 'leriez_show_booking', true ) ) : ?>
<section class="booking-cta" id="booking">
	<div class="container booking-layout">
		<div>
			<p class="section-label"><?php esc_html_e( 'Holiday concierge', 'leriez-place' ); ?></p>
			<h2 class="section-title"><?php esc_html_e( 'Book Your Christmas Install', 'leriez-place' ); ?> <span class="xmas-slot-pill"><?php esc_html_e( 'Limited December slots', 'leriez-place' ); ?></span></h2>
			<p class="section-sub"><?php esc_html_e( 'Live holiday styling and custom fittings in Minna. Walk-in space available — professional installs, consultations, and finishing.', 'leriez-place' ); ?></p>
			<a href="<?php echo esc_url( $first_look['wa'] ?? $wa_url ); ?>" class="btn btn-primary" data-book-wa target="_blank" rel="noopener"><?php esc_html_e( 'Book on WhatsApp', 'leriez-place' ); ?></a>
		</div>
		<figure class="booking-image xmas-moment xmas-moment--install">
			<picture>
				<img src="<?php echo esc_url( leriez_live_xmas_asset( 'holiday/festive-install.jpg' ) ); ?>" alt="<?php echo esc_attr__( 'Leriez Place stylists in logo uniforms installing wigs for clients in a modern Minna studio', 'leriez-place' ); ?>" width="1152" height="864" loading="lazy" decoding="async" />
			</picture>
		</figure>
	</div>
</section>
<?php endif; ?>

<?php if ( leriez_place_mod_on( 'leriez_show_instagram', true ) ) : ?>
<section class="instagram-strip">
	<p class="section-label"><?php esc_html_e( 'Follow us', 'leriez-place' ); ?></p>
	<h2 class="section-title" style="font-size: 1.8rem;">
		<a href="<?php echo esc_url( $ig_url ); ?>" target="_blank" rel="noopener" style="color:inherit;text-decoration:none;">
			@<?php echo esc_html( $ig_handle ? $ig_handle : 'leriezplace' ); ?> on Instagram
		</a>
	</h2>
</section>
<?php endif; ?>

<?php
get_footer();
