</main><!-- #main-content -->

<footer class="site-footer" role="contentinfo">
	<div class="footer-inner">

		<div class="footer-col footer-col--about">
			<p class="footer-brand">L&rsquo;Acció</p>
			<p class="footer-desc">
				<?php echo nl2br( esc_html( get_theme_mod( 'laccio_description', "L'Acció és la revista digital d'ERC Terrassa. Hereva del diari L'Acció (1931), ha publicat 60 edicions en paper des del 2010." ) ) ); ?>
			</p>
		</div>

		<div class="footer-col footer-col--contact footer-contact">
			<h2 class="footer-heading"><?php esc_html_e( 'Contacte', 'laccio' ); ?></h2>
			<?php
			$address = get_theme_mod( 'laccio_address', '' );
			$email   = get_theme_mod( 'laccio_email', '' );
			$phone   = get_theme_mod( 'laccio_phone', '' );

			if ( $address ) echo '<p>' . nl2br( esc_html( $address ) ) . '</p>';
			if ( $email )   printf( '<p><a href="mailto:%1$s">%2$s</a></p>', esc_attr( $email ), esc_html( $email ) );
			if ( $phone )   printf( '<p><a href="tel:%1$s">%2$s</a></p>', esc_attr( preg_replace( '/\s+/', '', $phone ) ), esc_html( $phone ) );
			if ( ! $address && ! $email && ! $phone ) echo '<p class="footer-desc">&mdash;</p>';
			?>
		</div>

		<div class="footer-col footer-col--social">
			<h2 class="footer-heading"><?php esc_html_e( 'Segueix-nos', 'laccio' ); ?></h2>
			<nav class="footer-social-links" aria-label="<?php esc_attr_e( 'Xarxes socials', 'laccio' ); ?>">
				<?php
				$twitter   = get_theme_mod( 'laccio_twitter_url', '' );
				$facebook  = get_theme_mod( 'laccio_facebook_url', '' );
				$instagram = get_theme_mod( 'laccio_instagram_url', '' );

				if ( $twitter )   printf( '<a href="%s" rel="noopener noreferrer" target="_blank">Twitter / X</a>', esc_url( $twitter ) );
				if ( $facebook )  printf( '<a href="%s" rel="noopener noreferrer" target="_blank">Facebook</a>', esc_url( $facebook ) );
				if ( $instagram ) printf( '<a href="%s" rel="noopener noreferrer" target="_blank">Instagram</a>', esc_url( $instagram ) );

				printf( '<a href="%s">%s</a>', esc_url( get_feed_link() ), esc_html__( 'Feed RSS', 'laccio' ) );
				?>
			</nav>
		</div>

	</div>

	<div class="footer-bottom">
		<p>
			<?php printf(
				/* translators: %s: current year */
				esc_html__( "© %s L'Acció · ERC Terrassa", 'laccio' ),
				esc_html( current_time( 'Y' ) )
			); ?>
		</p>
	</div>
</footer>

<!-- =====================================================
     Mobile bottom navigation bar & sheet (JS-activated)
     ===================================================== -->
<div class="nav-bottom-bar" id="nav-bottom-bar" aria-hidden="true">
	<button
		id="nav-sheet-trigger"
		aria-expanded="false"
		aria-controls="nav-sheet"
		aria-label="<?php esc_attr_e( 'Obrir menú de navegació', 'laccio' ); ?>"
	>
		<span class="chevron" aria-hidden="true"></span>
		<?php esc_html_e( 'Menú', 'laccio' ); ?>
	</button>
</div>

<div class="nav-sheet-backdrop" id="nav-sheet-backdrop" hidden aria-hidden="true"></div>

<nav
	class="nav-sheet"
	id="nav-sheet"
	role="dialog"
	aria-modal="true"
	aria-label="<?php esc_attr_e( 'Menú principal', 'laccio' ); ?>"
	hidden
>
	<div class="nav-sheet__handle" aria-hidden="true"></div>
	<?php wp_nav_menu( laccio_nav_menu_args() ); ?>
</nav>

<script>
(function () {
	'use strict';

	// ── Theme toggle ─────────────────────────────────────────────────────────
	var themeBtn = document.getElementById('theme-toggle');
	if (themeBtn) {
		function laccioCurrentTheme() {
			return document.documentElement.getAttribute('data-theme') ||
				(matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
		}

		function laccioUpdateToggle() {
			var isDark = laccioCurrentTheme() === 'dark';
			themeBtn.setAttribute(
				'aria-label',
				isDark ? 'Canvia a mode clar' : 'Canvia a mode fosc'
			);
		}

		themeBtn.addEventListener('click', function () {
			var next = laccioCurrentTheme() === 'dark' ? 'light' : 'dark';
			document.documentElement.setAttribute('data-theme', next);
			localStorage.setItem('laccio-theme', next);
			laccioUpdateToggle();
		});

		laccioUpdateToggle();
	}

	// ── Sticky header (desktop IntersectionObserver) ─────────────────────────
	var masthead  = document.querySelector('.masthead');
	var stickyBar = document.getElementById('sticky-bar');

	if (masthead && stickyBar) {
		stickyBar.removeAttribute('aria-hidden');
		var stickyObserver = new IntersectionObserver(function (entries) {
			var visible = !entries[0].isIntersecting;
			stickyBar.classList.toggle('is-visible', visible);
		}, { threshold: 0 });
		stickyObserver.observe(masthead);
	}

	// ── Mobile bottom sheet ───────────────────────────────────────────────────
	var trigger   = document.getElementById('nav-sheet-trigger');
	var sheet     = document.getElementById('nav-sheet');
	var backdrop  = document.getElementById('nav-sheet-backdrop');
	var bottomBar = document.getElementById('nav-bottom-bar');

	function openSheet() {
		sheet.hidden    = false;
		backdrop.hidden = false;
		trigger.setAttribute('aria-expanded', 'true');
		// Animate in (rAF ensures hidden=false has been painted first)
		requestAnimationFrame(function () {
			sheet.classList.add('is-open');
			backdrop.classList.add('is-visible');
		});
		document.body.style.overflow = 'hidden';
		// Move focus to first link inside sheet
		var firstLink = sheet.querySelector('a, button');
		if (firstLink) setTimeout(function () { firstLink.focus(); }, 50);
	}

	function closeSheet() {
		sheet.classList.remove('is-open');
		backdrop.classList.remove('is-visible');
		trigger.setAttribute('aria-expanded', 'false');
		// Restore scroll, hide elements, and return focus after transition completes
		setTimeout(function () {
			sheet.hidden    = true;
			backdrop.hidden = true;
			document.body.style.overflow = '';
			trigger.focus();
		}, 320);
	}

	if (trigger && sheet && backdrop && bottomBar) {
		bottomBar.removeAttribute('aria-hidden');

		trigger.addEventListener('click', openSheet);
		backdrop.addEventListener('click', closeSheet);

		// ESC closes sheet
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && sheet.classList.contains('is-open')) {
				closeSheet();
			}
		});

		// Focus trap inside sheet
		sheet.addEventListener('keydown', function (e) {
			if (e.key !== 'Tab') return;
			var focusable = sheet.querySelectorAll('a[href], button:not([disabled])');
			var first = focusable[0];
			var last  = focusable[focusable.length - 1];
			if (e.shiftKey) {
				if (document.activeElement === first) { e.preventDefault(); last.focus(); }
			} else {
				if (document.activeElement === last)  { e.preventDefault(); first.focus(); }
			}
		});

		// Close when a nav link is tapped
		sheet.querySelectorAll('a').forEach(function (link) {
			link.addEventListener('click', closeSheet);
		});
	}

	// ── Reading progress bar (JS fallback for browsers w/o scroll-timeline) ──
	var progressBar = document.querySelector('.reading-progress');
	if (progressBar && !CSS.supports('animation-timeline', 'scroll()')) {
		progressBar.style.background = 'var(--color-accent)';
		progressBar.style.transform  = 'none';
		progressBar.style.width      = '0%';
		window.addEventListener('scroll', function () {
			var total = document.documentElement.scrollHeight - window.innerHeight;
			if (total <= 0) return;
			progressBar.style.width = Math.min(100, (window.scrollY / total) * 100) + '%';
		}, { passive: true });
	}

	// ── Comments toggle ───────────────────────────────────────────────────────
	document.querySelectorAll('.comments-toggle').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var expanded  = btn.getAttribute('aria-expanded') === 'true';
			var container = btn.nextElementSibling;
			btn.setAttribute('aria-expanded', String(!expanded));
			if (container) container.hidden = expanded;
		});
	});
}());
</script>

<?php wp_footer(); ?>
</body>
</html>
