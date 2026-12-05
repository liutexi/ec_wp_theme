<?php
/**
 * 页头模板
 *
 * @package Echo
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php
	// 全站深浅色：在首屏渲染前确定主题，避免刷新闪烁。
	// 优先级：用户 localStorage 偏好 > 后台默认模式（system 时跟随系统）。
	$echo_theme_default = function_exists( 'echo_get_setting' ) ? echo_get_setting( 'theme_mode', 'system' ) : 'system';
	if ( ! in_array( $echo_theme_default, array( 'system', 'light', 'dark' ), true ) ) {
		$echo_theme_default = 'system';
	}
	?>
	<script>
	(function () {
		try {
			var saved = window.localStorage.getItem('echoTheme');
			var mode = saved === 'light' || saved === 'dark' ? saved : '<?php echo esc_js( $echo_theme_default ); ?>';
			if (mode === 'system') {
				mode = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
			}
			document.documentElement.setAttribute('data-theme', mode);
		} catch (e) {
			document.documentElement.setAttribute('data-theme', 'light');
		}
	})();
	</script>
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="echo-header">
	<div class="echo-container echo-header__inner">
		<div class="echo-brand">
			<?php
			if ( has_custom_logo() ) {
				// 输出自定义 logo 图片，并包一层首页链接
				$echo_custom_logo_id = get_theme_mod( 'custom_logo' );
				$echo_logo_image     = wp_get_attachment_image( $echo_custom_logo_id, 'full', false, array( 'class' => 'echo-brand__logo' ) );
				echo '<a class="echo-brand__link" href="' . esc_url( home_url( '/' ) ) . '" rel="home">' . $echo_logo_image . '</a>';
			} elseif ( echo_get_setting( 'text_logo_enable', true ) ) {
				// 文字 Logo（强调前缀用主题色）
				echo '<a class="echo-brand__link echo-brand__textlogo" href="' . esc_url( home_url( '/' ) ) . '" rel="home">';
				echo echo_render_text_logo(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				echo '</a>';
			} else {
				echo '<span class="echo-brand__dot"></span>';
				echo '<a class="echo-brand__link" href="' . esc_url( home_url( '/' ) ) . '" rel="home">' . get_bloginfo( 'name' ) . '</a>';
			}
			?>
		</div>

		<nav class="echo-nav" aria-label="<?php esc_attr_e( '主菜单', 'echo' ); ?>">
			<?php
			// 移动端抽屉快捷入口：登录/注册/写文章/我的，避免在顶栏挤占空间
			if ( function_exists( 'echo_auth_nav_links' ) ) : ?>
			<div class="echo-nav__quick">
				<?php echo_auth_nav_links(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php if ( function_exists( 'echo_front_post_nav_link' ) ) { echo_front_post_nav_link(); } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php if ( function_exists( 'echo_my_nav_link' ) ) { echo_my_nav_link(); } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php if ( function_exists( 'echo_discover_url' ) ) : ?>
				<a class="echo-nav__quick-discover" href="<?php echo esc_url( echo_discover_url() ); ?>"><?php esc_html_e( '发现', 'echo' ); ?></a>
				<?php endif; ?>
			</div>
			<?php endif; ?>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'menu_id'        => 'echo-primary-menu',
					'container'      => false,
					'fallback_cb'    => 'echo_menu_fallback',
					'depth'          => 2,
				)
			);
			?>
		</nav>

		<div class="echo-header__actions">
			<?php echo_auth_nav_links(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php if ( function_exists( 'echo_front_post_nav_link' ) ) { echo_front_post_nav_link(); } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php echo_my_nav_link(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

			<?php if ( ! function_exists( 'echo_get_setting' ) || echo_get_setting( 'theme_mode_toggle', true ) ) : ?>
			<button class="echo-theme-toggle" type="button" aria-label="<?php esc_attr_e( '切换深色模式', 'echo' ); ?>" aria-pressed="false" title="<?php esc_attr_e( '切换深色 / 浅色模式', 'echo' ); ?>">
				<svg class="echo-theme-icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
					<path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
				</svg>
				<svg class="echo-theme-icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
					<circle cx="12" cy="12" r="5"></circle>
					<line x1="12" y1="1" x2="12" y2="3"></line>
					<line x1="12" y1="21" x2="12" y2="23"></line>
					<line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
					<line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
					<line x1="1" y1="12" x2="3" y2="12"></line>
					<line x1="21" y1="12" x2="23" y2="12"></line>
					<line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
					<line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
				</svg>
			</button>
			<?php endif; ?>

			<button class="echo-search-toggle" aria-label="<?php esc_attr_e( '搜索', 'echo' ); ?>" aria-expanded="false">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
					<circle cx="11" cy="11" r="8"></circle>
					<line x1="21" y1="21" x2="16.65" y2="16.65"></line>
				</svg>
			</button>

			<button class="echo-nav-toggle" aria-label="<?php esc_attr_e( '打开菜单', 'echo' ); ?>" aria-expanded="false">
				<span></span><span></span><span></span>
			</button>
		</div>
	</div>
</header>

<!-- 搜索浮层 -->
<div class="echo-search-overlay" id="echo-search-overlay" aria-hidden="true">
	<div class="echo-search-overlay__box">
		<form class="echo-search-overlay__form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<input type="search" name="s" placeholder="<?php esc_attr_e( '搜索文章…', 'echo' ); ?>" value="<?php echo get_search_query(); ?>" autofocus>
			<button type="submit" class="echo-btn"><?php esc_html_e( '搜索', 'echo' ); ?></button>
		</form>
	</div>
</div>
