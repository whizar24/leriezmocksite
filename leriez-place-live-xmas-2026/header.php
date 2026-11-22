<?php
/**
 * Seasonal header — same structure as parent, SVG cart + logo accent only.
 *
 * @package Leriez_Place_Live_Xmas_2026
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="trust-bar">
	<div class="trust-bar-inner">
		<span class="trust-item">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
			Free shipping over selected orders
		</span>
		<span class="trust-item">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
			Secure checkout
		</span>
		<span class="trust-item">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
			Easy returns — conditions apply
		</span>
		<span class="trust-item">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a2 2 0 01-2-2v-1M13 8V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l4-4h2"/></svg>
			Real support on WhatsApp
		</span>
	</div>
</div>

<?php if ( leriez_place_show_sale_banner() ) : ?>
	<div class="announcement">
		<?php echo esc_html( get_theme_mod( 'leriez_sale_banner_text', 'Seasonal sale — up to 30% off selected wigs · Walk-in appointments available' ) ); ?>
	</div>
<?php endif; ?>

<header class="site-header">
	<div class="header-inner">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo" aria-label="<?php bloginfo( 'name' ); ?>">
			<?php if ( has_custom_logo() ) : ?>
				<?php
				$custom_logo_id = get_theme_mod( 'custom_logo' );
				$logo_url       = wp_get_attachment_image_url( $custom_logo_id, 'full' );
				?>
				<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php bloginfo( 'name' ); ?>" />
			<?php else : ?>
				<img src="<?php echo esc_url( leriez_place_img( 'brand/leriez-place-logo-header-strong.png' ) ); ?>" alt="<?php bloginfo( 'name' ); ?>" />
			<?php endif; ?>
			<svg class="logo-xmas-star" viewBox="0 0 16 16" width="13" height="13" aria-hidden="true"><path fill="#C9A35E" d="M8 1.1l.86 2.64h2.78l-2.25 1.64.86 2.64L8 6.38 5.75 8.02l.86-2.64L4.36 3.74h2.78z"/><circle cx="12.4" cy="3.1" r="1.05" fill="#6E1423"/><circle cx="13.6" cy="4.6" r="0.7" fill="#143628"/></svg>
		</a>

		<nav class="desktop-nav" aria-label="<?php esc_attr_e( 'Primary', 'leriez-place' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'primary-menu',
						'fallback_cb'    => 'leriez_place_primary_menu_fallback',
						'depth'          => 2,
					)
				);
			} else {
				leriez_place_primary_menu_fallback();
			}
			?>
		</nav>

		<?php leriez_place_header_search_form( 'desktop' ); ?>

		<div class="header-actions">
			<a href="<?php echo esc_url( home_url( '/#rewards' ) ); ?>" class="header-member" title="Member rewards">
				<span>♡</span>
				<span>Rewards</span>
			</a>
			<a class="icon-btn" href="<?php echo esc_url( leriez_place_wc_url( 'cart' ) ); ?>" aria-label="<?php esc_attr_e( 'Cart', 'leriez-place' ); ?>">
				<svg class="icon-bag" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6.4 8.2h11.2l-.85 11.2H7.25L6.4 8.2z"/><path d="M9.2 8.2V7.1a2.8 2.8 0 015.6 0v1.1"/></svg><?php
				$count = leriez_place_cart_count();
				if ( $count > 0 ) {
					echo ' <small>' . esc_html( (string) $count ) . '</small>';
				}
				?>
			</a>
			<a href="<?php echo esc_url( home_url( '/#booking' ) ); ?>" class="btn btn-primary header-book-btn">Book</a>
			<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="mobile-nav-panel" aria-label="<?php esc_attr_e( 'Open menu', 'leriez-place' ); ?>">
				<span></span><span></span><span></span>
			</button>
		</div>
	</div>
</header>

<?php $mobile_shop = leriez_place_wc_url( 'shop' ); ?>
<div class="mobile-nav-panel" id="mobile-nav-panel">
	<?php leriez_place_header_search_form( 'panel' ); ?>
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
	<a href="<?php echo esc_url( $mobile_shop ); ?>"><?php esc_html_e( 'All products', 'leriez-place' ); ?></a>
	<a href="<?php echo esc_url( leriez_place_hair_url() ); ?>"><?php esc_html_e( 'Hair', 'leriez-place' ); ?></a>
	<a href="<?php echo esc_url( leriez_place_cat_url( 'beauty' ) ); ?>">Beauty</a>
	<a href="<?php echo esc_url( leriez_place_cat_url( 'lashes' ) ); ?>">— Lashes</a>
	<a href="<?php echo esc_url( leriez_place_cat_url( 'lipgloss' ) ); ?>">— Lipgloss</a>
	<a href="<?php echo esc_url( leriez_place_cat_url( 'tools' ) ); ?>">Tools</a>
	<a href="<?php echo esc_url( leriez_place_cat_url( 'combs-brushes' ) ); ?>">— Combs & Brushes</a>
	<a href="<?php echo esc_url( home_url( '/#booking' ) ); ?>">Book with Leriez</a>
	<a href="<?php echo esc_url( home_url( '/#rewards' ) ); ?>">Rewards</a>
	<a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/' ) ); ?>">Blog</a>
	<a href="<?php echo esc_url( leriez_place_wc_url( 'account' ) ); ?>">My account</a>
</div>

<nav class="mobile-bottom-nav" aria-label="<?php esc_attr_e( 'Quick mobile navigation', 'leriez-place' ); ?>">
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="mobile-bottom-nav__item">
		<span aria-hidden="true">⌂</span>
		<small>Home</small>
	</a>
	<a href="<?php echo esc_url( leriez_place_wc_url( 'shop' ) ); ?>" class="mobile-bottom-nav__item">
		<span aria-hidden="true">✦</span>
		<small>Shop</small>
	</a>
	<a href="<?php echo esc_url( home_url( '/#booking' ) ); ?>" class="mobile-bottom-nav__item mobile-bottom-nav__item--accent">
		<span aria-hidden="true">✂</span>
		<small>Book</small>
	</a>
	<a href="<?php echo esc_url( leriez_place_whatsapp_url( 'Hi Leriez Place!' ) ); ?>" class="mobile-bottom-nav__item" target="_blank" rel="noopener">
		<span aria-hidden="true">💬</span>
		<small>Chat</small>
	</a>
	<a href="<?php echo esc_url( leriez_place_wc_url( 'cart' ) ); ?>" class="mobile-bottom-nav__item">
		<span aria-hidden="true"><svg class="icon-bag" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M6.4 8.2h11.2l-.85 11.2H7.25L6.4 8.2z"/><path d="M9.2 8.2V7.1a2.8 2.8 0 015.6 0v1.1"/></svg></span>
		<small>Cart</small>
	</a>
</nav>
