<?php
/**
 * 发现页模板
 *
 * 由 inc/discover.php 的 /discover/ 路由经 template_include 载入。
 * 支持分类筛选、最新/热门/评论排序与分页。
 *
 * @package Echo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$echo_dc_query   = echo_discover_query();
$echo_dc_cat     = echo_discover_current_cat();
$echo_dc_sort    = echo_discover_current_sort();
$echo_dc_cats    = echo_discover_categories();
$echo_dc_sorts   = array(
	'latest'   => __( '最新', 'echo' ),
	'hot'      => __( '热门', 'echo' ),
	'comments' => __( '热议', 'echo' ),
);
$echo_dc_all_url = echo_discover_url( array( 'sort' => 'latest' !== $echo_dc_sort ? $echo_dc_sort : null ) );

get_header();
?>

<main id="primary" class="echo-main echo-discover">
	<div class="echo-container">

		<header class="echo-discover__hero">
			<div class="echo-discover__hero-text">
				<h1 class="echo-discover__title"><?php esc_html_e( '发现', 'echo' ); ?></h1>
				<p class="echo-discover__subtitle"><?php esc_html_e( '浏览全站文章，按分类与热度探索你感兴趣的内容。', 'echo' ); ?></p>
			</div>
			<form class="echo-discover__search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
				<input type="search" name="s" placeholder="<?php esc_attr_e( '搜索文章…', 'echo' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" />
			</form>
		</header>

		<div class="echo-discover__toolbar">
			<div class="echo-discover__sorts" role="tablist" aria-label="<?php esc_attr_e( '排序方式', 'echo' ); ?>">
				<?php foreach ( $echo_dc_sorts as $echo_dc_key => $echo_dc_label ) : ?>
					<?php
					$echo_dc_sort_url = echo_discover_url(
						array(
							'cat'  => $echo_dc_cat > 0 ? $echo_dc_cat : null,
							'sort' => 'latest' !== $echo_dc_key ? $echo_dc_key : null,
						)
					);
					?>
					<a class="echo-discover__sort <?php echo $echo_dc_sort === $echo_dc_key ? 'is-active' : ''; ?>"
						href="<?php echo esc_url( $echo_dc_sort_url ); ?>"
						role="tab"
						aria-selected="<?php echo $echo_dc_sort === $echo_dc_key ? 'true' : 'false'; ?>">
						<?php echo esc_html( $echo_dc_label ); ?>
					</a>
				<?php endforeach; ?>
			</div>

			<?php if ( ! empty( $echo_dc_cats ) ) : ?>
				<div class="echo-discover__cats" aria-label="<?php esc_attr_e( '分类筛选', 'echo' ); ?>">
					<a class="echo-discover__chip <?php echo 0 === $echo_dc_cat ? 'is-active' : ''; ?>"
						href="<?php echo esc_url( $echo_dc_all_url ); ?>"><?php esc_html_e( '全部', 'echo' ); ?></a>
					<?php foreach ( $echo_dc_cats as $echo_dc_term ) : ?>
						<a class="echo-discover__chip <?php echo $echo_dc_cat === (int) $echo_dc_term->term_id ? 'is-active' : ''; ?>"
							href="<?php echo esc_url( echo_discover_url( array( 'cat' => $echo_dc_term->term_id, 'sort' => 'latest' !== $echo_dc_sort ? $echo_dc_sort : null ) ) ); ?>">
							<?php echo esc_html( $echo_dc_term->name ); ?>
							<span class="echo-discover__chip-count"><?php echo esc_html( number_format_i18n( $echo_dc_term->count ) ); ?></span>
						</a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>

		<?php if ( $echo_dc_query->have_posts() ) : ?>
			<div class="echo-discover__grid">
				<?php
				while ( $echo_dc_query->have_posts() ) :
					$echo_dc_query->the_post();
					get_template_part( 'template-parts/content', get_post_type() );
				endwhile;
				wp_reset_postdata();
				?>
			</div>

			<?php echo_discover_pagination( $echo_dc_query ); ?>
		<?php else : ?>
			<div class="echo-discover__empty">
				<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
				<p><?php esc_html_e( '这里还没有内容，换个分类试试吧。', 'echo' ); ?></p>
				<a class="echo-btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( '回到首页', 'echo' ); ?></a>
			</div>
		<?php endif; ?>

	</div>
</main>

<?php
get_footer();
