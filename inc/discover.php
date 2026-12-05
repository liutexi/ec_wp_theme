<?php
/**
 * 发现页（Discover）
 *
 * - 路由：/discover/，支持分类筛选 ?cat=、排序 ?sort=latest|hot|comments、分页 /discover/page/N/
 * - 页面：template-discover.php，通过 template_include 载入
 * - 目的：为 MD3 底部导航「发现」提供真实落地页，避免回退到首页
 *
 * @package Echo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ============================================================
 * 路由与模板
 * ============================================================ */

/**
 * 发现页基础路径
 *
 * @return string
 */
function echo_discover_base() {
	$base = sanitize_title( (string) echo_get_setting( 'discover_base', 'discover' ) );
	return '' !== $base ? $base : 'discover';
}

/**
 * 注册重写规则与 query var
 *
 * @return void
 */
function echo_discover_register_rewrite() {
	add_rewrite_tag( '%echo_discover%', '1' );
	$base = preg_quote( echo_discover_base(), '#' );

	add_rewrite_rule(
		'^' . $base . '/?$',
		'index.php?echo_discover=1',
		'top'
	);
	add_rewrite_rule(
		'^' . $base . '/page/([0-9]+)/?$',
		'index.php?echo_discover=1&paged=$matches[1]',
		'top'
	);
}
add_action( 'init', 'echo_discover_register_rewrite' );

/**
 * 当前请求是否为发现页
 *
 * @return bool
 */
function echo_discover_is_page() {
	return (bool) get_query_var( 'echo_discover' );
}

/**
 * 载入发现页模板
 *
 * @param string $template 原模板。
 * @return string
 */
function echo_discover_template_include( $template ) {
	if ( ! echo_discover_is_page() ) {
		return $template;
	}
	$custom = locate_template( 'template-discover.php' );
	return $custom ? $custom : $template;
}
add_filter( 'template_include', 'echo_discover_template_include' );

/**
 * 发现页强制 200：主查询无对应文章时避免被 WordPress 标记为 404
 *
 * @return void
 */
function echo_discover_force_200() {
	if ( ! echo_discover_is_page() ) {
		return;
	}
	if ( ! apply_filters( 'echo_discover_enabled', true ) ) {
		return;
	}
	global $wp_query;
	$wp_query->is_404      = false;
	$wp_query->is_home     = false;
	$wp_query->is_archive  = false;
	$wp_query->is_singular = false;
	status_header( 200 );
}
add_action( 'template_redirect', 'echo_discover_force_200', 1 );

/**
 * 功能关闭时返回 404
 *
 * @return void
 */
function echo_discover_maybe_404() {
	if ( ! echo_discover_is_page() ) {
		return;
	}
	if ( apply_filters( 'echo_discover_enabled', true ) ) {
		return;
	}
	global $wp_query;
	$wp_query->set_404();
	status_header( 404 );
	nocache_headers();
}
add_action( 'template_redirect', 'echo_discover_maybe_404' );

/**
 * 发现页不参与 canonical 重定向（避免 /discover/ 被拉回首页）
 *
 * @param string|false $redirect 目标地址。
 * @return string|false
 */
function echo_discover_disable_canonical( $redirect ) {
	if ( echo_discover_is_page() ) {
		return false;
	}
	return $redirect;
}
add_filter( 'redirect_canonical', 'echo_discover_disable_canonical' );

/**
 * 页面标题
 *
 * @param array $parts 标题片段。
 * @return array
 */
function echo_discover_document_title( $parts ) {
	if ( echo_discover_is_page() ) {
		$parts['title'] = __( '发现', 'echo' );
	}
	return $parts;
}
add_filter( 'document_title_parts', 'echo_discover_document_title' );

/**
 * body class
 *
 * @param array $classes 已有 class。
 * @return array
 */
function echo_discover_body_class( $classes ) {
	if ( echo_discover_is_page() ) {
		$classes[] = 'echo-discover-page';
	}
	return $classes;
}
add_filter( 'body_class', 'echo_discover_body_class' );

/**
 * 刷新重写规则（切换主题时）
 *
 * @return void
 */
function echo_discover_flush_rewrite() {
	flush_rewrite_rules( false );
	update_option( 'echo_discover_rewrite_flag', ECHO_VERSION . '|' . echo_discover_base() );
}
add_action( 'after_switch_theme', 'echo_discover_flush_rewrite' );

/**
 * 版本或基础路径变化时补一次刷新
 *
 * @return void
 */
function echo_discover_maybe_flush() {
	$flag = get_option( 'echo_discover_rewrite_flag' );
	if ( $flag === ECHO_VERSION . '|' . echo_discover_base() ) {
		return;
	}
	echo_discover_flush_rewrite();
}
add_action( 'admin_init', 'echo_discover_maybe_flush', 22 );

/* ============================================================
 * URL 与查询
 * ============================================================ */

/**
 * 发现页地址
 *
 * @param array $args 附加查询参数。
 * @return string
 */
function echo_discover_url( $args = array() ) {
	$url = home_url( '/' . echo_discover_base() . '/' );
	$args = array_filter(
		(array) $args,
		static function ( $v ) {
			return null !== $v && '' !== $v;
		}
	);
	return $args ? add_query_arg( $args, $url ) : $url;
}

/**
 * 当前排序方式
 *
 * @return string latest|hot|comments
 */
function echo_discover_current_sort() {
	$sort = isset( $_GET['sort'] ) ? sanitize_key( wp_unslash( $_GET['sort'] ) ) : 'latest'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	return in_array( $sort, array( 'latest', 'hot', 'comments' ), true ) ? $sort : 'latest';
}

/**
 * 当前分类 ID
 *
 * @return int
 */
function echo_discover_current_cat() {
	return isset( $_GET['cat'] ) ? absint( wp_unslash( $_GET['cat'] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
}

/**
 * 当前页码
 *
 * @return int
 */
function echo_discover_current_page() {
	$paged = (int) get_query_var( 'paged' );
	if ( $paged < 1 ) {
		$paged = (int) get_query_var( 'page' );
	}
	return max( 1, $paged );
}

/**
 * 构建发现页主查询
 *
 * @return WP_Query
 */
function echo_discover_query() {
	$args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 9,
		'paged'               => echo_discover_current_page(),
		'ignore_sticky_posts' => false,
		'no_found_rows'       => false,
	);

	$cat = echo_discover_current_cat();
	if ( $cat > 0 ) {
		$args['cat'] = $cat;
	}

	$sort = echo_discover_current_sort();
	if ( 'hot' === $sort ) {
		// 阅读量优先，无阅读量记录的文章不排除（named clause 排序）
		$args['meta_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
			'relation'     => 'OR',
			'views_clause' => array(
				'key'     => '_echo_views',
				'compare' => 'EXISTS',
				'type'    => 'NUMERIC',
			),
			'no_views'     => array(
				'key'     => '_echo_views',
				'compare' => 'NOT EXISTS',
			),
		);
		$args['orderby'] = array(
			'views_clause' => 'DESC',
			'date'         => 'DESC',
		);
	} elseif ( 'comments' === $sort ) {
		$args['orderby'] = array(
			'comment_count' => 'DESC',
			'date'          => 'DESC',
		);
	} else {
		$args['orderby'] = 'date';
		$args['order']   = 'DESC';
	}

	return new WP_Query( apply_filters( 'echo_discover_query_args', $args ) );
}

/**
 * 有文章的分类列表
 *
 * @return WP_Term[]
 */
function echo_discover_categories() {
	$terms = get_terms(
		array(
			'taxonomy'   => 'category',
			'hide_empty' => true,
			'orderby'    => 'count',
			'order'      => 'DESC',
			'number'     => 20,
		)
	);
	return is_wp_error( $terms ) ? array() : $terms;
}

/**
 * 发现页分页输出
 *
 * @param WP_Query $query 主查询。
 * @return void
 */
function echo_discover_pagination( $query ) {
	$total = (int) $query->max_num_pages;
	if ( $total < 2 ) {
		return;
	}

	$cat  = echo_discover_current_cat();
	$sort = echo_discover_current_sort();

	// 标准写法：base 以 %_% 占位，format 为 page/N/，第一页自动回到 /discover/
	$base   = home_url( '/' . echo_discover_base() . '/%_%' );
	$format = 'page/%#%/';

	$links = paginate_links(
		array(
			'base'      => $base,
			'format'    => $format,
			'current'   => max( 1, echo_discover_current_page() ),
			'total'     => $total,
			'mid_size'  => 1,
			'prev_text' => __( '上一页', 'echo' ),
			'next_text' => __( '下一页', 'echo' ),
			'type'      => 'list',
			'add_args'  => array_filter(
				array(
					'cat'  => $cat > 0 ? $cat : null,
					'sort' => 'latest' !== $sort ? $sort : null,
				)
			),
		)
	);

	if ( $links ) {
		echo '<nav class="echo-pagination echo-discover__pagination" aria-label="' . esc_attr__( '发现页分页', 'echo' ) . '">' . $links . '</nav>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}
