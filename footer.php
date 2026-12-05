<?php
/**
 * 页脚模板
 *
 * @package Echo
 */
?>

<footer class="echo-footer">
	<div class="echo-container echo-footer__inner">
		<div class="echo-footer__copyright">
			<?php
			$echo_footer_text = echo_get_setting( 'footer_text', '' );
			if ( '' !== trim( (string) $echo_footer_text ) ) {
				echo wp_kses_post( $echo_footer_text );
			} else {
				?>
				&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
				<?php if ( ! echo_get_setting( 'hide_tagline', false ) ) : ?>
					<span> · <?php bloginfo( 'description' ); ?></span>
				<?php endif; ?>
				<?php
			}
			?>
		</div>

		<nav class="echo-footer__nav" aria-label="<?php esc_attr_e( '页脚菜单', 'echo' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => false,
				)
			);
			?>
		</nav>

		<?php if ( echo_get_setting( 'footer_credit', true ) ) : ?>
			<div class="echo-footer__credit">
				<?php
				printf(
					/* translators: %s: 主题名 */
					esc_html__( '使用 %s 主题', 'echo' ),
					'<a href="' . esc_url( ECHO_REPO_URL ) . '">Echo</a>'
				);
				?>
			</div>
		<?php endif; ?>
	</div>
</footer>

<?php
/**
 * Material 3 风格专属：底部导航栏 + 悬浮写文章按钮
 * 仅在启用 md3 风格时输出，移动端由 md3.css 显示（桌面端隐藏）。
 */
if ( 'md3' === echo_get_setting( 'ui_style', 'classic' ) ) :
	$echo_md3_is_home     = ( is_home() || is_front_page() );
	$echo_md3_is_my       = is_page_template( 'template-my.php' );
	$echo_md3_is_discover = function_exists( 'echo_discover_is_page' ) && echo_discover_is_page();
	// 「发现」指向真实发现页，避免未设置文章页时回退首页
	$echo_md3_posts_url   = function_exists( 'echo_discover_url' )
		? echo_discover_url()
		: ( get_option( 'page_for_posts' ) ? get_permalink( absint( get_option( 'page_for_posts' ) ) ) : home_url( '/' ) );
	?>
	<nav class="echo-md3-navbar" aria-label="<?php esc_attr_e( '快捷导航', 'echo' ); ?>">
		<a class="echo-md3-navbar__item <?php echo $echo_md3_is_home ? 'is-active' : ''; ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V20a1 1 0 0 0 1 1h4v-7h4v7h4a1 1 0 0 0 1-1V9.5"/></svg>
			<span><?php esc_html_e( '首页', 'echo' ); ?></span>
		</a>
		<a class="echo-md3-navbar__item <?php echo $echo_md3_is_discover ? 'is-active' : ''; ?>" href="<?php echo esc_url( $echo_md3_posts_url ); ?>">
			<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m15.5 8.5-2 5-5 2 2-5z"/></svg>
			<span><?php esc_html_e( '发现', 'echo' ); ?></span>
		</a>
		<a class="echo-md3-navbar__item" href="#" data-echo-md3-search role="button" aria-label="<?php esc_attr_e( '搜索', 'echo' ); ?>">
			<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
			<span><?php esc_html_e( '搜索', 'echo' ); ?></span>
		</a>
		<a class="echo-md3-navbar__item <?php echo $echo_md3_is_my ? 'is-active' : ''; ?>" href="<?php echo esc_url( function_exists( 'echo_my_page_url' ) ? echo_my_page_url() : home_url( '/' ) ); ?>">
			<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-6 8-6s8 2 8 6"/></svg>
			<span><?php esc_html_e( '我的', 'echo' ); ?></span>
		</a>
	</nav>

	<?php if ( function_exists( 'echo_front_post_can_write' ) && echo_front_post_can_write() ) : ?>
		<a class="echo-md3-fab" href="<?php echo esc_url( echo_front_post_url() ); ?>" aria-label="<?php esc_attr_e( '写文章', 'echo' ); ?>">
			<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20h4L19 9l-4-4L4 16z"/><path d="M14 6l4 4"/></svg>
		</a>
	<?php endif; ?>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
