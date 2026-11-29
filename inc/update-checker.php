<?php
/**
 * Echo 主题检查更新
 *
 * 通过 GitHub Releases API 获取最新版本，transient 缓存 12 小时。
 * 在「Echo 设置 → 检查更新」面板展示版本对比、更新说明与下载入口。
 *
 * @package Echo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ECHO_UC_API', 'https://api.github.com/repos/liutexi/ec_wp_theme/releases' );
define( 'ECHO_UC_TRANSIENT', 'echo_uc_release_info' );
define( 'ECHO_UC_TTL', 43200 );    // 12 小时
define( 'ECHO_UC_TTL_ERROR', 1800 ); // 失败时 30 分钟，避免频繁请求

/**
 * 当前主题版本号
 *
 * @return string
 */
function echo_uc_current_version() {
	return defined( 'ECHO_VERSION' ) ? ECHO_VERSION : '0.0.0';
}

/**
 * 把版本号归一化为可比较形式
 *
 * 归一化规则：
 * - 去掉前导 v
 * - preview / pre 视为 beta，dev 视为 alpha（PHP version_compare 的优先级：dev < alpha < beta < RC < 正式）
 * - 丢弃提交哈希后缀，仅保留「主版本 + 预发布阶段 + 序号」
 *
 * @param string $version 版本号。
 * @return string
 */
function echo_uc_normalize_version( $version ) {
	$v = strtolower( trim( (string) $version ) );
	$v = ltrim( $v, 'v' );

	if ( ! preg_match( '/^(\d+\.\d+\.\d+)(?:[-_.]?(alpha|beta|rc|preview|pre|dev)[-_.]?(\d*))?/', $v, $m ) ) {
		return '0.0.0';
	}

	$base = $m[1];
	if ( empty( $m[2] ) ) {
		return $base; // 正式版：优先级高于任何预发布
	}

	$stage = $m[2];
	if ( 'preview' === $stage || 'pre' === $stage ) {
		$stage = 'beta';
	} elseif ( 'dev' === $stage ) {
		$stage = 'alpha';
	}

	$num = ( isset( $m[3] ) && '' !== $m[3] ) ? $m[3] : '0';
	return $base . '-' . $stage . $num;
}

/**
 * 获取最新发布信息（优先读缓存）
 *
 * @param bool $force 是否强制重新请求。
 * @return array
 */
function echo_uc_get_release( $force = false ) {
	if ( ! $force ) {
		$cached = get_transient( ECHO_UC_TRANSIENT );
		if ( false !== $cached && is_array( $cached ) ) {
			return $cached;
		}
	}

	$response = wp_remote_get(
		ECHO_UC_API,
		array(
			'timeout' => 15,
			'headers' => array(
				'Accept'     => 'application/vnd.github+json',
				'User-Agent' => 'Echo-Theme/' . echo_uc_current_version(),
			),
		)
	);

	if ( is_wp_error( $response ) ) {
		return echo_uc_store_result(
			array(
				'error' => sprintf(
					/* translators: %s: error message */
					__( '请求更新信息失败：%s', 'echo' ),
					$response->get_error_message()
				),
			)
		);
	}

	$code = (int) wp_remote_retrieve_response_code( $response );
	if ( 200 !== $code ) {
		return echo_uc_store_result(
			array(
				'error' => sprintf(
					/* translators: %d: HTTP status code */
					__( '更新服务返回异常状态（HTTP %d），请稍后再试。', 'echo' ),
					$code
				),
			)
		);
	}

	$releases = json_decode( wp_remote_retrieve_body( $response ), true );
	if ( ! is_array( $releases ) ) {
		return echo_uc_store_result( array( 'error' => __( '更新信息解析失败，请稍后再试。', 'echo' ) ) );
	}

	// 取第一个非草稿的发布（GitHub API 按创建时间倒序）
	$latest = null;
	foreach ( $releases as $rel ) {
		if ( is_array( $rel ) && empty( $rel['draft'] ) && ! empty( $rel['tag_name'] ) ) {
			$latest = $rel;
			break;
		}
	}

	if ( ! $latest ) {
		return echo_uc_store_result( array( 'error' => __( '暂时没有可用的发布版本。', 'echo' ) ) );
	}

	$tag = (string) $latest['tag_name'];

	// 优先取 zip 附件作为下载地址，否则退回 Release 页面
	$download = '';
	if ( ! empty( $latest['assets'] ) && is_array( $latest['assets'] ) ) {
		foreach ( $latest['assets'] as $asset ) {
			if ( is_array( $asset ) && ! empty( $asset['browser_download_url'] ) && 'application/zip' === ( isset( $asset['content_type'] ) ? $asset['content_type'] : '' ) ) {
				$download = (string) $asset['browser_download_url'];
				break;
			}
		}
	}
	if ( '' === $download && ! empty( $latest['assets'] ) && is_array( $latest['assets'] ) ) {
		foreach ( $latest['assets'] as $asset ) {
			if ( is_array( $asset ) && ! empty( $asset['browser_download_url'] ) && '.zip' === substr( strtolower( (string) $asset['browser_download_url'] ), -4 ) ) {
				$download = (string) $asset['browser_download_url'];
				break;
			}
		}
	}

	$result = array(
		'version'    => $tag,
		'name'       => ! empty( $latest['name'] ) ? (string) $latest['name'] : $tag,
		'notes'      => ! empty( $latest['body'] ) ? (string) $latest['body'] : '',
		'url'        => ! empty( $latest['html_url'] ) ? (string) $latest['html_url'] : 'https://github.com/liutexi/ec_wp_theme/releases',
		'download'   => $download,
		'date'       => ! empty( $latest['published_at'] ) ? (string) $latest['published_at'] : '',
		'prerelease' => ! empty( $latest['prerelease'] ),
		'checked_at' => time(),
		'error'      => '',
	);

	$result['has_update'] = version_compare(
		echo_uc_normalize_version( $tag ),
		echo_uc_normalize_version( echo_uc_current_version() ),
		'>'
	);

	return echo_uc_store_result( $result );
}

/**
 * 缓存更新检查结果
 *
 * @param array $result 结果数组。
 * @return array
 */
function echo_uc_store_result( $result ) {
	$result = is_array( $result ) ? $result : array();
	if ( ! isset( $result['checked_at'] ) ) {
		$result['checked_at'] = time();
	}
	if ( ! isset( $result['error'] ) ) {
		$result['error'] = '';
	}

	$ttl = '' !== $result['error'] ? ECHO_UC_TTL_ERROR : ECHO_UC_TTL;
	set_transient( ECHO_UC_TRANSIENT, $result, $ttl );
	return $result;
}

/**
 * 把 Markdown 更新说明转成安全的简单 HTML
 *
 * @param string $markdown Markdown 文本。
 * @return string
 */
function echo_uc_notes_to_html( $markdown ) {
	$markdown = trim( (string) $markdown );
	if ( '' === $markdown ) {
		return '';
	}

	$lines = preg_split( '/\r?\n/', $markdown );
	$html  = array();

	foreach ( $lines as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}
		if ( preg_match( '/^#{1,6}\s+(.*)$/', $line, $m ) ) {
			$html[] = '<h4>' . esc_html( $m[1] ) . '</h4>';
		} elseif ( preg_match( '/^[-*+]\s+(.*)$/', $line, $m ) ) {
			$html[] = '<li>' . esc_html( $m[1] ) . '</li>';
		} else {
			$html[] = '<p>' . esc_html( $line ) . '</p>';
		}
	}

	return wp_kses_post( implode( '', $html ) );
}

/**
 * 渲染检查更新卡片 HTML
 *
 * @param array $info 发布信息。
 * @return string
 */
function echo_uc_card_html( $info ) {
	$info    = is_array( $info ) ? $info : array();
	$current = echo_uc_current_version();
	$error   = ! empty( $info['error'] ) ? (string) $info['error'] : '';
	$notes   = echo_uc_notes_to_html( isset( $info['notes'] ) ? $info['notes'] : '' );

	ob_start();
	?>
	<div class="echo-uc-card" id="echo-uc-card-wrap-inner">
		<div class="echo-uc-card__head">
			<div class="echo-uc-card__title">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" /><polyline points="7 10 12 15 17 10" /><line x1="12" y1="15" x2="12" y2="3" /></svg>
				<span><?php esc_html_e( '主题更新', 'echo' ); ?></span>
			</div>
			<button type="button" class="echo-uc-card__check" data-action="echo-uc-check">
				<span class="echo-uc-card__check-label"><?php esc_html_e( '检查更新', 'echo' ); ?></span>
			</button>
		</div>

		<?php if ( '' !== $error ) : ?>
			<div class="echo-uc-card__notice is-error" role="alert">
				<span><?php echo esc_html( $error ); ?></span>
			</div>
		<?php else : ?>
			<?php $has_update = ! empty( $info['has_update'] ); ?>
			<div class="echo-uc-card__notice <?php echo $has_update ? 'is-update' : 'is-current'; ?>" role="status">
				<?php if ( $has_update ) : ?>
					<span class="echo-uc-card__dot"></span>
					<span>
						<?php esc_html_e( '发现新版本', 'echo' ); ?>
						<strong><?php echo esc_html( isset( $info['version'] ) ? $info['version'] : '' ); ?></strong>
						<?php if ( ! empty( $info['prerelease'] ) ) : ?>
							<em class="echo-uc-card__tag"><?php esc_html_e( '预发布', 'echo' ); ?></em>
						<?php endif; ?>
					</span>
				<?php else : ?>
					<span class="echo-uc-card__dot"></span>
					<span><?php esc_html_e( '当前已是最新版本', 'echo' ); ?></span>
				<?php endif; ?>
			</div>

			<div class="echo-uc-card__versions">
				<div class="echo-uc-card__version">
					<span class="echo-uc-card__version-label"><?php esc_html_e( '当前版本', 'echo' ); ?></span>
					<code><?php echo esc_html( $current ); ?></code>
				</div>
				<div class="echo-uc-card__version">
					<span class="echo-uc-card__version-label"><?php esc_html_e( '最新版本', 'echo' ); ?></span>
					<code><?php echo esc_html( isset( $info['version'] ) ? $info['version'] : '—' ); ?></code>
				</div>
				<?php if ( ! empty( $info['date'] ) ) : ?>
					<div class="echo-uc-card__version">
						<span class="echo-uc-card__version-label"><?php esc_html_e( '发布时间', 'echo' ); ?></span>
						<span class="echo-uc-card__version-value"><?php echo esc_html( date_i18n( get_option( 'date_format' ), strtotime( $info['date'] ) ) ); ?></span>
					</div>
				<?php endif; ?>
			</div>

			<?php if ( '' !== $notes ) : ?>
				<div class="echo-uc-card__notes">
					<div class="echo-uc-card__notes-title"><?php esc_html_e( '更新说明', 'echo' ); ?></div>
					<div class="echo-uc-card__notes-body"><?php echo $notes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				</div>
			<?php endif; ?>

			<?php if ( $has_update && ! empty( $info['download'] ) ) : ?>
				<div class="echo-uc-card__actions">
					<a class="echo-uc-card__download" href="<?php echo esc_url( $info['download'] ); ?>" target="_blank" rel="noopener">
						<?php esc_html_e( '前往下载', 'echo' ); ?>
					</a>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $info['url'] ) ) : ?>
				<a class="echo-uc-card__release-link" href="<?php echo esc_url( $info['url'] ); ?>" target="_blank" rel="noopener">
					<?php esc_html_e( '查看 GitHub Release', 'echo' ); ?> &rarr;
				</a>
			<?php endif; ?>
		<?php endif; ?>

		<div class="echo-uc-card__footer">
			<?php
			if ( ! empty( $info['checked_at'] ) ) {
				printf(
					/* translators: %s: time */
					esc_html__( '上次检查：%s', 'echo' ),
					esc_html( date_i18n( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), (int) $info['checked_at'] ) )
				);
			} else {
				esc_html_e( '尚未检查更新', 'echo' );
			}
			?>
		</div>
	</div>
	<?php
	return ob_get_clean();
}

/**
 * 设置页「检查更新」分区渲染回调
 *
 * @return void
 */
function echo_section_update_desc() {
	// 外层容器固定，AJAX 刷新时只替换内部卡片，保证按钮事件委托不失效。
	echo '<div id="echo-uc-card-wrap">';
	echo echo_uc_card_html( echo_uc_get_release( false ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '</div>';
}

/**
 * 手动刷新更新的 AJAX 端点
 *
 * @return void
 */
function echo_uc_ajax_check() {
	check_ajax_referer( 'echo_settings_nonce', 'nonce' );

	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'message' => __( '权限不足。', 'echo' ) ) );
	}

	$info = echo_uc_get_release( true );

	wp_send_json_success(
		array(
			'html'       => echo_uc_card_html( $info ),
			'has_update' => ! empty( $info['has_update'] ),
			'error'      => ! empty( $info['error'] ) ? $info['error'] : '',
		)
	);
}
add_action( 'wp_ajax_echo_uc_check', 'echo_uc_ajax_check' );
