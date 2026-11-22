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

		<div class="hero-main">
			<div class="hero-photo is-dark-slide" data-hero-slideshow aria-hidden="true">
				<?php
				$hero_slides = array(
					array(
						'webp' => leriez_place_img( 'hero/hero-1.webp' ),
						'jpg'  => leriez_place_img( 'hero/hero-1.jpg' ),
						'tone' => 'dark',
					),
					array(
						'webp' => leriez_place_img( 'hero/hero-2.webp' ),
						'jpg'  => leriez_place_img( 'hero/hero-2.jpg' ),
						'tone' => 'dark',
					),
					array(
						'webp' => leriez_place_img( 'hero/hero-3.webp' ),
						'jpg'  => leriez_place_img( 'hero/hero-3.jpg' ),
						'tone' => 'dark',
					),
					array(
						'webp' => leriez_place_img( 'hero/hero-4.webp' ),
						'jpg'  => leriez_place_img( 'hero/hero-4.jpg' ),
						'tone' => 'dark',
					),
					array(
						'webp' => leriez_place_img( 'hero/hero-5.webp' ),
						'jpg'  => leriez_place_img( 'hero/hero-5.jpg' ),
						'tone' => 'dark',
					),
				);
				foreach ( $hero_slides as $i => $slide ) :
					$is_first = ( 0 === $i );
					$tone     = isset( $slide['tone'] ) ? $slide['tone'] : '';
					?>
				<picture class="hero-slide<?php echo $is_first ? ' is-active' : ''; ?>"<?php echo $tone ? ' data-hero-tone="' . esc_attr( $tone ) . '"' : ''; ?>>
					<source srcset="<?php echo esc_url( $slide['webp'] ); ?>?v=1380" type="image/webp" />
					<img
						src="<?php echo esc_url( $slide['jpg'] ); ?>?v=1380"
						alt=""
						width="1920"
						height="1440"
						decoding="async"
						<?php echo $is_first ? 'fetchpriority="high" loading="eager"' : 'loading="eager"'; ?>
					/>
				</picture>
				<?php endforeach; ?>
			</div>
			<div class="xmas-gold-dust" aria-hidden="true"></div>
			<div class="hero-content">
				<?php
				$hero_badge = trim( (string) get_theme_mod( 'leriez_hero_badge', '✦ THE CHRISTMAS EDIT 2026' ) );
				if ( '' !== $hero_badge ) :
					?>
				<span class="hero-badge"><?php echo esc_html( $hero_badge ); ?></span>
				<?php endif; ?>
				<h1>
					<?php echo esc_html( get_theme_mod( 'leriez_hero_title', 'Make Your Entrance Loud This' ) ); ?>
					<?php
					$hero_emphasis = trim( (string) get_theme_mod( 'leriez_hero_emphasis', 'December' ) );
					if ( '' !== $hero_emphasis ) :
						?>
					<em><?php echo esc_html( $hero_emphasis ); ?></em>
					<?php endif; ?>
				</h1>
				<p><?php echo esc_html( get_theme_mod( 'leriez_hero_subtitle', 'Curated donor units, festive gift wrapping all wrapped and ready for December.' ) ); ?></p>
				<div class="hero-actions">
					<a href="<?php echo esc_url( leriez_place_hair_url() ); ?>" class="btn btn-primary"><?php esc_html_e( 'Shop the Christmas Edit', 'leriez-place' ); ?></a>
					<a href="<?php echo esc_url( home_url( '/#booking' ) ); ?>" class="btn btn-outline"><?php esc_html_e( 'Book Holiday Install', 'leriez-place' ); ?></a>
				</div>
				<div class="hero-trust-chip">
					<strong>★ 4.9</strong> <?php echo esc_html( get_theme_mod( 'leriez_hero_chip', 'Verified reviews · Ships UK, USA, Europe & Africa' ) ); ?>
				</div>
			</div>
		</div>
	</div>
</section>

<?php if ( leriez_place_mod_on( 'leriez_show_circles', true ) ) : ?>
<section class="circle-shortcuts" aria-label="<?php esc_attr_e( 'Shop shortcuts', 'leriez-place' ); ?>">
	<div class="circle-row">
		<a href="<?php echo esc_url( $shop_url ); ?>" class="circle-link">
			<span class="circle-icon"><?php leriez_place_circle_icon( 'shop', __( 'All products', 'leriez-place' ) ); ?></span>
			<span class="circle-label"><?php esc_html_e( 'All', 'leriez-place' ); ?></span>
		</a>
		<a href="<?php echo esc_url( leriez_place_hair_url() ); ?>" class="circle-link">
			<span class="circle-icon"><?php leriez_place_circle_icon( 'hair', __( 'Hair', 'leriez-place' ) ); ?></span>
			<span class="circle-label"><?php esc_html_e( 'Hair', 'leriez-place' ); ?></span>
		</a>
		<a href="<?php echo esc_url( leriez_place_cat_url( 'beauty' ) ); ?>" class="circle-link">
			<span class="circle-icon"><?php leriez_place_circle_icon( 'beauty', __( 'Beauty', 'leriez-place' ) ); ?></span>
			<span class="circle-label"><?php esc_html_e( 'Beauty', 'leriez-place' ); ?></span>
		</a>
		<a href="<?php echo esc_url( leriez_place_cat_url( 'lashes' ) ); ?>" class="circle-link">
			<span class="circle-icon"><?php leriez_place_circle_icon( 'lashes', __( 'Lashes', 'leriez-place' ) ); ?></span>
			<span class="circle-label"><?php esc_html_e( 'Lashes', 'leriez-place' ); ?></span>
		</a>
		<a href="<?php echo esc_url( leriez_place_cat_url( 'lipgloss' ) ); ?>" class="circle-link">
			<span class="circle-icon"><?php leriez_place_circle_icon( 'lipgloss', __( 'Lipgloss', 'leriez-place' ) ); ?></span>
			<span class="circle-label"><?php esc_html_e( 'Lipgloss', 'leriez-place' ); ?></span>
		</a>
		<a href="<?php echo esc_url( leriez_place_cat_url( 'tools' ) ); ?>" class="circle-link">
			<span class="circle-icon"><?php leriez_place_circle_icon( 'tools', __( 'Tools', 'leriez-place' ) ); ?></span>
			<span class="circle-label"><?php esc_html_e( 'Tools', 'leriez-place' ); ?></span>
		</a>
		<a href="<?php echo esc_url( home_url( '/#booking' ) ); ?>" class="circle-link">
			<span class="circle-icon"><?php leriez_place_circle_icon( 'book', __( 'Book', 'leriez-place' ) ); ?></span>
			<span class="circle-label"><?php esc_html_e( 'Book', 'leriez-place' ); ?></span>
		</a>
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
			<p class="xmas-bonus">December Bonus: Earn 2× holiday points on all wig &amp; install bookings this season.</p>
			<div class="hero-actions">
				<a href="<?php echo esc_url( leriez_place_wc_url( 'account' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'Join free', 'leriez-place' ); ?></a>
				<a href="<?php echo esc_url( leriez_place_wc_url( 'account' ) ); ?>" class="btn btn-outline"><?php esc_html_e( 'Sign in', 'leriez-place' ); ?></a>
			</div>
		</div>
		<div>
			<div class="points-grid" style="margin-bottom: 18px;">
				<div class="points-item"><div class="icon">🛍</div><h4>Shop</h4><p><?php esc_html_e( 'Earn points on every wig & bundle order', 'leriez-place' ); ?></p></div>
				<div class="points-item"><div class="icon">💌</div><h4>Refer</h4><p><?php esc_html_e( 'Bonus points when friends place their first order', 'leriez-place' ); ?></p></div>
				<div class="points-item"><div class="icon">✨</div><h4>Redeem</h4><p><?php esc_html_e( 'Turn points into discounts on future orders', 'leriez-place' ); ?></p></div>
			</div>
		</div>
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
				'[products limit="4" columns="4" category="' . esc_attr( $exclude ) . '" cat_operator="NOT IN" orderby="date" order="DESC" visibility="visible"]'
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
			<a href="<?php echo esc_url( leriez_place_lace_guide_url() ); ?>" class="guide-card">
				<div class="guide-icon">✦</div>
				<div>
					<h3><?php esc_html_e( 'New to lace wigs?', 'leriez-place' ); ?></h3>
					<p><?php esc_html_e( 'HD lace vs transparent lace, cap sizes, and what melts best on every skin tone.', 'leriez-place' ); ?></p>
					<span class="guide-link"><?php esc_html_e( 'Read the guide →', 'leriez-place' ); ?></span>
				</div>
			</a>
			<a href="<?php echo esc_url( $wa_url ); ?>" class="guide-card" target="_blank" rel="noopener">
				<div class="guide-icon">♡</div>
				<div>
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
	<div class="container" style="display:grid;grid-template-columns:1.1fr 1fr;gap:28px;align-items:center;">
		<div>
			<p class="section-label"><?php esc_html_e( 'Our services', 'leriez-place' ); ?></p>
			<h2 class="section-title"><?php esc_html_e( 'Book Your Christmas Install', 'leriez-place' ); ?> <span class="xmas-slot-pill">Limited December slots</span></h2>
			<p class="section-sub" style="margin-bottom: 22px;"><?php esc_html_e( 'Walk-in space available. Professional installs, consultations, and fittings.', 'leriez-place' ); ?></p>
			<a href="<?php echo esc_url( $wa_url ); ?>" class="btn btn-primary" target="_blank" rel="noopener"><?php esc_html_e( 'Book on WhatsApp', 'leriez-place' ); ?></a>
		</div>
		<div class="booking-image">
			<img src="<?php echo esc_url( leriez_place_img( 'placeholders/06-about-studio.png' ) ); ?>" alt="" />
		</div>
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
