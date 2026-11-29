<?php
/**
 * Echo 独立主题设置页（后台「Echo 设置」菜单）
 *
 * 基于 WordPress Settings API 实现，选项统一存入 echo_settings。
 *
 * @package Echo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 选项名
 */
define( 'ECHO_OPTION', 'echo_settings' );

/**
 * 默认设置
 *
 * @return array
 */
function echo_default_settings() {
	return array_merge(
		array(
		'primary_color'    => '#2563eb',
		'sidebar_position' => 'right',
		'content_width'    => 1180,
		'footer_text'      => '',
		'footer_credit'    => true,
		'hide_tagline'     => false,
		'custom_logo'      => 0,
		'text_logo_enable' => true,
		'text_logo'        => 'EcHo',
		'text_logo_accent' => 'Ec',
		'hide_admin_bar'   => false,
		'exclude_categories' => array(),
		'show_category_badge' => true,
		'ui_style'         => 'classic',
		'theme_mode'       => 'system',
		'theme_mode_toggle' => true,
		'ascii_slug'      => false,
		'admin_post_columns' => true,
		),
		echo_extra_defaults(),
		echo_auth_defaults(),
		echo_mail_defaults(),
		echo_social_defaults(),
		function_exists( 'echo_yh_defaults' ) ? echo_yh_defaults() : array(),
		echo_user_defaults(),
		echo_links_defaults(),
		echo_front_post_defaults(),
		echo_lgo_defaults(),
		function_exists( 'echo_eng_defaults' ) ? echo_eng_defaults() : array(),
		function_exists( 'echo_emoji_defaults' ) ? echo_emoji_defaults() : array(),
		function_exists( 'echo_rel_defaults' ) ? echo_rel_defaults() : array(),
		function_exists( 'echo_cl_defaults' ) ? echo_cl_defaults() : array(),
		function_exists( 'echo_sh_defaults' ) ? echo_sh_defaults() : array(),
		function_exists( 'echo_ci_defaults' ) ? echo_ci_defaults() : array(),
		function_exists( 'echo_se_defaults' ) ? echo_se_defaults() : array()
	);
}

/**
 * 读取全部设置（合并默认值）
 *
 * @return array
 */
function echo_get_settings() {
	$saved = get_option( ECHO_OPTION, array() );

	if ( ! is_array( $saved ) ) {
		$saved = array();
	}

	return wp_parse_args( $saved, echo_default_settings() );
}

/**
 * 读取单个设置
 *
 * @param string $key     设置键。
 * @param mixed  $default 默认值。
 * @return mixed
 */
function echo_get_setting( $key, $default = null ) {
	$settings = echo_get_settings();

	return isset( $settings[ $key ] ) ? $settings[ $key ] : $default;
}

/**
 * 设置分类（菜单与页面导航共用一份）
 *
 * @return array id => 名称
 */
/**
 * 设置分类的功能域分组
 *
 * 返回 分组 id => array( label, icon key, sections[] )
 * sections 顺序与 echo_settings_sections_map() 一致，未列入的分类归入「其他」。
 *
 * @return array
 */
function echo_settings_groups() {
	return array(
		'appearance' => array(
			'label'    => __( '外观展示', 'echo' ),
			'icon'     => 'appearance',
			'sections' => array(
				'echo_section_identity',
				'echo_section_colors',
				'echo_section_layout',
				'echo_section_style',
				'echo_section_footer',
				'echo_section_my',
				'echo_section_tweaks',
			),
		),
		'account' => array(
			'label'    => __( '用户与账户', 'echo' ),
			'icon'     => 'account',
			'sections' => array(
				'echo_section_auth',
				'echo_section_social',
				'echo_section_user',
				'echo_section_mail',
			),
		),
		'content' => array(
			'label'    => __( '内容与创作', 'echo' ),
			'icon'     => 'content',
			'sections' => array(
				'echo_section_categories',
				'echo_section_front_post',
				'echo_section_link_go',
				'echo_section_links',
				'echo_section_permalink',
			),
		),
		'community' => array(
			'label'    => __( '社区互动', 'echo' ),
			'icon'     => 'community',
			'sections' => array(
				'echo_section_eng',
				'echo_section_emoji',
				'echo_section_rel',
				'echo_section_comment',
				'echo_section_share',
				'echo_section_checkin',
				'echo_section_search',
			),
		),
		'system' => array(
			'label'    => __( '系统工具', 'echo' ),
			'icon'     => 'system',
			'sections' => array(
				'echo_section_update',
			),
		),
	);
}

/**
 * 取某个功能域分组的图标
 *
 * @param string $key 分组 id。
 * @return string
 */
function echo_settings_group_icon( $key ) {
	$icons = array(
		'appearance' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="13.5" cy="6.5" r=".5" fill="currentColor" /><circle cx="17.5" cy="10.5" r=".5" fill="currentColor" /><circle cx="8.5" cy="7.5" r=".5" fill="currentColor" /><circle cx="6.5" cy="12.5" r=".5" fill="currentColor" /><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.555-2.503 5.555-5.554C21.965 6.012 17.461 2 12 2z" /></svg>',
		'account'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" /><circle cx="9" cy="7" r="4" /><path d="M22 21v-2a4 4 0 0 0-3-3.87" /><path d="M16 3.13a4 4 0 0 1 0 7.75" /></svg>',
		'content'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2" /><line x1="7" y1="8" x2="17" y2="8" /><line x1="7" y1="12" x2="17" y2="12" /><line x1="7" y1="16" x2="13" y2="16" /></svg>',
		'community'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" /><circle cx="9" cy="7" r="4" /><path d="M23 21v-2a4 4 0 0 0-3-3.87" /><path d="M16 3.13a4 4 0 0 1 0 7.75" /></svg>',
		'system'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="3" /><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z" /></svg>',
	);
	return isset( $icons[ $key ] ) ? $icons[ $key ] : '';
}

function echo_settings_sections_map() {
	return array(
		'echo_section_identity'  => __( '站点标识', 'echo' ),
		'echo_section_colors'    => __( '颜色', 'echo' ),
		'echo_section_layout'    => __( '布局', 'echo' ),
		'echo_section_style'     => __( '界面风格', 'echo' ),
		'echo_section_footer'    => __( '页脚', 'echo' ),
		'echo_section_my'        => __( '我的界面', 'echo' ),
		'echo_section_tweaks'    => __( '前端微调', 'echo' ),
		'echo_section_auth'      => __( '登录 / 注册', 'echo' ),
		'echo_section_mail'      => __( '邮件 / SMTP', 'echo' ),
		'echo_section_social'    => __( '聚合登录', 'echo' ),
		'echo_section_user'      => __( '用户主页', 'echo' ),
		'echo_section_categories' => __( '文章分类', 'echo' ),
		'echo_section_front_post' => __( '前台发文章', 'echo' ),
		'echo_section_link_go'   => __( '外链中转页', 'echo' ),
		'echo_section_eng'       => __( '阅读互动', 'echo' ),
		'echo_section_emoji'      => __( '表情', 'echo' ),
		'echo_section_rel'       => __( '相关文章', 'echo' ),
		'echo_section_comment'   => __( '评论互动', 'echo' ),
		'echo_section_share'     => __( '分享按钮', 'echo' ),
		'echo_section_checkin'   => __( '签到打卡', 'echo' ),
		'echo_section_search'    => __( '搜索增强', 'echo' ),
		'echo_section_links'      => __( '友情链接', 'echo' ),
		'echo_section_permalink' => __( '固定链接', 'echo' ),
		'echo_section_update'    => __( '检查更新', 'echo' ),
	);
}

/**
 * 注册后台菜单与设置
 *
 * @return void
 */
function echo_settings_menu() {
	// 顶级菜单，位置 99 —— 排在 WordPress 后台所有默认菜单最下方
	add_menu_page(
		__( 'Echo 设置', 'echo' ),    // 页面标题
		__( 'Echo 设置', 'echo' ),    // 菜单标题
		'manage_options',             // 权限
		'echo-settings',              // 菜单 slug
		'echo_settings_page_html',    // 渲染回调
		'dashicons-admin-appearance', // 图标
		99                            // 位置：最底部
	);

	// 分类子项：只注册真实分类页面（分组标题由后台 JS 视觉注入，不占用菜单项）。
	// 关键：WordPress 会把顶级菜单的 slug 替换为「第一个子项」的 slug，
	// 因此第一个子项必须是可渲染的分类页，否则点击「Echo 设置」总项会进入空白页。
	$sections = echo_settings_sections_map();
	$groups   = function_exists( 'echo_settings_groups' ) ? echo_settings_groups() : array();

	// 建立 section_id => group_key 映射，未分组归入 other
	$section_map = array();
	foreach ( $groups as $group_key => $group ) {
		if ( empty( $group['sections'] ) || ! is_array( $group['sections'] ) ) {
			continue;
		}
		foreach ( $group['sections'] as $sid ) {
			$section_map[ $sid ] = $group_key;
		}
	}

	// 按分组顺序重排分类项，保证视觉分组与注册顺序一致
	$ordered = array();
	foreach ( $groups as $group_key => $group ) {
		if ( empty( $group['sections'] ) || ! is_array( $group['sections'] ) ) {
			continue;
		}
		foreach ( $group['sections'] as $sid ) {
			if ( isset( $sections[ $sid ] ) ) {
				$ordered[ $sid ] = $sections[ $sid ];
			}
		}
	}
	foreach ( $sections as $sid => $label ) {
		if ( ! isset( $ordered[ $sid ] ) ) {
			$ordered[ $sid ] = $label;
		}
	}

	foreach ( $ordered as $section_id => $label ) {
		add_submenu_page(
			'echo-settings',
			$label . ' - ' . __( 'Echo 设置', 'echo' ),
			$label,
			'manage_options',
			'echo-settings&panel=' . $section_id,
			'echo_settings_page_html'
		);
	}

	// 去掉 WP 自动生成的同名子项，避免重复
	remove_submenu_page( 'echo-settings', 'echo-settings' );
}
add_action( 'admin_menu', 'echo_settings_menu' );

/**
 * 点击分类子菜单后保持该子项高亮
 *
 * @return void
 */
function echo_settings_highlight_submenu() {
	global $parent_file, $submenu_file;

	if ( ! isset( $_GET['page'] ) || 'echo-settings' !== $_GET['page'] ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return;
	}

	$parent_file = 'echo-settings'; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited

	$panel = isset( $_GET['panel'] ) ? sanitize_key( wp_unslash( $_GET['panel'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( $panel ) {
		$submenu_file = 'echo-settings&panel=' . $panel; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
	}
}
add_action( 'admin_head', 'echo_settings_highlight_submenu' );

/**
 * 后台子菜单分组的视觉样式与高亮传递
 *
 * 分组标题由 JS 动态注入为 <li>（不可点击），不注册为 WordPress 子菜单页面，
 * 避免 WordPress 将顶级菜单 slug 替换为空白组标题项导致「总项点不开」。
 * 无 JS 时自动降级为 beta3 的平铺分类列表，功能不受影响。
 *
 * @return void
 */
function echo_settings_menu_group_style() {
	$sections = echo_settings_sections_map();
	$groups   = function_exists( 'echo_settings_groups' ) ? echo_settings_groups() : array();

	// 构造 JS 用分组数据：每组标签 + 该组分类面板 id 列表
	$group_data = array();
	foreach ( $groups as $group_key => $group ) {
		if ( empty( $group['sections'] ) || ! is_array( $group['sections'] ) ) {
			continue;
		}
		$sids = array();
		foreach ( $group['sections'] as $sid ) {
			if ( isset( $sections[ $sid ] ) ) {
				$sids[] = $sid;
			}
		}
		if ( $sids ) {
			$group_data[] = array(
				'key'    => $group_key,
				'label'  => $group['label'],
				'sections' => $sids,
			);
		}
	}
	?>
	<style>
	#adminmenu li.menu-item-echo-group > span,
	#adminmenu li.menu-item-echo-group > div.wp-menu-name {
		font-weight: 700;
		font-size: 11px;
		letter-spacing: 0.04em;
		text-transform: uppercase;
		color: #8c8f94 !important;
		padding: 10px 12px 4px !important;
		cursor: default;
		display: block;
	}
	#adminmenu li.menu-item-echo-group:hover > span,
	#adminmenu li.menu-item-echo-group:hover > div.wp-menu-name {
		background: transparent !important;
		color: #8c8f94 !important;
	}
	#adminmenu li.menu-item-echo-group::before {
		content: '';
		display: block;
		margin: 6px 12px 0;
		border-top: 1px solid #3a3f46;
	}
	#adminmenu li.menu-item-echo-child > a {
		padding-left: 28px;
		font-size: 12px;
	}
	#adminmenu li.menu-item-echo-group.has-active > span,
	#adminmenu li.menu-item-echo-group.has-active > div.wp-menu-name {
		color: #72aee6 !important;
	}
	</style>
	<script>
	(function () {
		var adminmenu = document.getElementById('adminmenu');
		if (!adminmenu) { return; }
		var groupData = <?php echo wp_json_encode( $group_data ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>;
		if (!groupData || !groupData.length) { return; }

		// panel id -> 分组
		var panelGroup = {};
		groupData.forEach(function (g) {
			g.sections.forEach(function (sid) { panelGroup[sid] = g; });
		});

		// 收集真实的分类子项 <a>（href 里 & 可能被转义为 &amp;）
		var childLinks = [];
		var links = adminmenu.querySelectorAll('a[href]');
		for (var i = 0; i < links.length; i++) {
			var raw = links[i].getAttribute('href') || '';
			var href = raw.replace(/&amp;/g, '&');
			var m = href.match(/[?&]panel=([a-z0-9_]+)/i);
			if (m && panelGroup[m[1]]) {
				childLinks.push({ li: links[i].closest('li'), panel: m[1], group: panelGroup[m[1]] });
			}
		}
		if (!childLinks.length) { return; }

		// 每组只在其第一个分类项前注入一次分组标题
		var injected = {};
		childLinks.forEach(function (item) {
			item.li.classList.add('menu-item-echo-child');
			var g = item.group;
			if (!injected[g.key]) {
				injected[g.key] = true;
				var head = document.createElement('li');
				head.className = 'menu-item-echo-group';
				var name = document.createElement('div');
				name.className = 'wp-menu-name';
				name.textContent = g.label;
				head.appendChild(name);
				item.li.parentNode.insertBefore(head, item.li);
			}
		});

		// 高亮传递：从激活的分类项向前找最近的组标题并高亮
		var active = adminmenu.querySelector('li.menu-item-echo-child.current, li.menu-item-echo-child.wp-has-current-submenu');
		if (active) {
			var node = active.previousElementSibling;
			while (node) {
				if (node.classList && node.classList.contains('menu-item-echo-group')) {
					node.classList.add('has-active');
					break;
				}
				node = node.previousElementSibling;
			}
		}
	})();
	</script>
	<?php
}
add_action( 'admin_footer', 'echo_settings_menu_group_style' );

/**
 * 注册设置字段
 *
 * @return void
 */
function echo_settings_init() {
	register_setting(
		'echo_settings_group',
		ECHO_OPTION,
		array(
			'sanitize_callback' => 'echo_sanitize_settings',
		)
	);

	// 检查更新（最后展示，无字段，仅渲染卡片）
	add_settings_section(
		'echo_section_update',
		__( '检查更新', 'echo' ),
		'echo_section_update_desc',
		'echo-settings'
	);

	// 固定链接
	add_settings_section(
		'echo_section_permalink',
		__( '固定链接', 'echo' ),
		'echo_section_permalink_desc',
		'echo-settings'
	);

	add_settings_field(
		'echo_permalink_structure',
		__( '链接结构', 'echo' ),
		'echo_field_permalink_structure',
		'echo-settings',
		'echo_section_permalink',
		array(
			'label_for' => 'echo_permalink_structure',
		)
	);

	add_settings_field(
		'echo_rewrite_help',
		__( '服务器重写配置', 'echo' ),
		'echo_field_rewrite_help',
		'echo-settings',
		'echo_section_permalink',
		array(
			'label_for' => 'echo_rewrite_help',
		)
	);

	add_settings_field(
		'echo_ascii_slug',
		__( '新文章使用纯数字 slug', 'echo' ),
		'echo_field_checkbox',
		'echo-settings',
		'echo_section_permalink',
		array(
			'label_for' => 'ascii_slug',
			'desc'      => __( '中文标题生成的 slug 会被百分号编码。开启后，新文章的 slug 自动改用文章 ID（纯数字），链接永远干净。已有文章不受影响。', 'echo' ),
		)
	);

	// 界面风格
	add_settings_section(
		'echo_section_style',
		__( '界面风格', 'echo' ),
		'__return_false',
		'echo-settings'
	);

	add_settings_field(
		'echo_ui_style',
		__( '外观风格', 'echo' ),
		'echo_field_ui_style',
		'echo-settings',
		'echo_section_style',
		array(
			'label_for' => 'ui_style',
			'desc'      => __( 'Miuix 风格复刻小米 HyperOS 设计语言：大圆角、浅灰 Surface 分层、柔和不刺眼的阴影。', 'echo' ),
		)
	);

	add_settings_field(
		'echo_theme_mode',
		__( '默认显示模式', 'echo' ),
		'echo_field_select',
		'echo-settings',
		'echo_section_style',
		array(
			'label_for' => 'theme_mode',
			'options'   => array(
				'system' => __( '跟随系统', 'echo' ),
				'light'  => __( '浅色', 'echo' ),
				'dark'   => __( '深色（柔和护眼）', 'echo' ),
			),
			'desc'      => __( '访客首次访问使用的模式；用户手动切换后以本地选择为准。', 'echo' ),
		)
	);

	add_settings_field(
		'echo_theme_mode_toggle',
		__( '显示模式切换按钮', 'echo' ),
		'echo_field_checkbox',
		'echo-settings',
		'echo_section_style',
		array(
			'label_for' => 'theme_mode_toggle',
			'desc'      => __( '在顶部导航栏显示深浅色切换按钮，允许访客随时切换。', 'echo' ),
		)
	);

	add_settings_field(
		'echo_admin_post_columns',
		__( '后台文章列表增强', 'echo' ),
		'echo_field_checkbox',
		'echo-settings',
		'echo_section_style',
		array(
			'label_for' => 'admin_post_columns',
			'desc'      => __( '在后台「文章」列表显示封面、ID、字数、链接列。关闭则恢复 WordPress 原生列。', 'echo' ),
		)
	);

	// 「我的」界面
	add_settings_section(
		'echo_section_my',
		__( '我的界面', 'echo' ),
		'__return_false',
		'echo-settings'
	);

	$echo_my_fields = array(
		array( 'my_enabled', __( '启用个人中心', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '关闭后页面只显示提示，导航栏也不再显示「我的」入口。', 'echo' ) ) ),
		array( 'my_slug', __( '页面别名', 'echo' ), 'echo_field_my_slug', array() ),
		array( 'my_modules', __( '显示模块与排序', 'echo' ), 'echo_field_my_modules', array() ),
		array( 'my_avatar_size', __( '头像尺寸', 'echo' ), 'echo_field_number', array( 'min' => 32, 'max' => 256, 'step' => 8, 'suffix' => 'px', 'desc' => __( '资料卡头像边长，32–256px。', 'echo' ) ) ),
		array( 'my_recent_posts', __( '最近文章数量', 'echo' ), 'echo_field_number', array( 'min' => 0, 'max' => 20, 'step' => 1, 'desc' => __( '填 0 隐藏列表。', 'echo' ) ) ),
		array( 'my_recent_comments', __( '最近评论数量', 'echo' ), 'echo_field_number', array( 'min' => 0, 'max' => 20, 'step' => 1, 'desc' => __( '填 0 隐藏列表。', 'echo' ) ) ),
		array( 'my_builtin_links', __( '内置快捷入口', 'echo' ), 'echo_field_my_builtin_links', array( 'desc' => __( '按当前用户权限自动过滤，无权限的入口不会显示。', 'echo' ) ) ),
		array( 'my_quicklinks', __( '自定义快捷链接', 'echo' ), 'echo_field_textarea', array( 'rows' => 4, 'class' => 'echo-code-textarea', 'desc' => __( '每行一条，格式「名称 | URL」。以 / 开头视为站内路径，# 开头为注释。例如：关于我 | /about', 'echo' ) ) ),
		array( 'my_guest_mode', __( '未登录时', 'echo' ), 'echo_field_select', array( 'options' => array( 'login_form' => __( '显示登录表单', 'echo' ), 'message' => __( '显示提示文案与按钮', 'echo' ), 'redirect' => __( '直接跳转登录页', 'echo' ) ) ) ),
		array( 'my_guest_message', __( '未登录提示文案', 'echo' ), 'echo_field_textarea', array( 'rows' => 2, 'desc' => __( '留空则不显示。三种模式都会显示这段文案。', 'echo' ) ) ),
		array( 'my_guest_shortcode', __( '第三方登录短代码', 'echo' ), 'echo_field_text', array( 'desc' => __( '可选。填入第三方登录插件提供的短代码，会渲染在登录区块下方；由管理员填写，请确认短代码来源可信。', 'echo' ) ) ),
		array( 'my_show_sidebar', __( '显示侧边栏', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '默认关闭，个人中心整页宽度展示模块。', 'echo' ) ) ),
		array( 'my_card_style', __( '卡片风格', 'echo' ), 'echo_field_select', array( 'options' => array( 'auto' => __( '跟随全局风格', 'echo' ), 'classic' => __( '强制经典', 'echo' ), 'miuix' => __( '强制 Miuix', 'echo' ), 'md3' => __( '强制 Material 3', 'echo' ) ), 'desc' => __( '可让个人中心独立于全站风格单独设定。', 'echo' ) ) ),
		array( 'my_custom_css', __( '自定义 CSS', 'echo' ), 'echo_field_textarea', array( 'rows' => 6, 'class' => 'echo-code-textarea', 'desc' => __( '仅在此处填写 CSS，会追加到前台样式末尾，可用于覆盖任意细节。不要写 <style> 标签。', 'echo' ) ) ),
	);

	foreach ( $echo_my_fields as $field ) {
		$args = isset( $field[3] ) ? $field[3] : array();
		$args['label_for'] = $field[0];
		add_settings_field( 'echo_' . $field[0], $field[1], $field[2], 'echo-settings', 'echo_section_my', $args );
	}

	// 前端微调
	add_settings_section(
		'echo_section_tweaks',
		__( '前端微调', 'echo' ),
		'__return_false',
		'echo-settings'
	);

	$echo_tw_fields = array(
		array( 'tw_font_size', __( '正文字号', 'echo' ), 'echo_field_number', array( 'min' => 13, 'max' => 22, 'step' => 1, 'suffix' => 'px' ) ),
		array( 'tw_line_height', __( '正文行高', 'echo' ), 'echo_field_number', array( 'min' => 1.4, 'max' => 2.4, 'step' => 0.05 ) ),
		array( 'tw_entry_width', __( '正文最大宽度', 'echo' ), 'echo_field_number', array( 'min' => 0, 'max' => 1100, 'step' => 20, 'suffix' => 'px', 'desc' => __( '填 0 表示不限制（默认，保持原有布局）。', 'echo' ) ) ),
		array( 'tw_card_hover', __( '卡片悬停反馈', 'echo' ), 'echo_field_checkbox', array( 'instant' => false ) ),
		array( 'tw_heading_decor', __( '标题竖条装饰', 'echo' ), 'echo_field_checkbox', array( 'instant' => false ) ),
		array( 'tw_lead_paragraph', __( '首段放大', 'echo' ), 'echo_field_checkbox', array( 'instant' => false ) ),
		array( 'tw_author_avatar', __( '文章元信息头像', 'echo' ), 'echo_field_checkbox', array( 'instant' => false ) ),
		array( 'tw_reading_progress', __( '文章阅读进度条', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '仅在单篇文章页顶部显示。', 'echo' ) ) ),
		array( 'tw_back_to_top', __( '返回顶部按钮', 'echo' ), 'echo_field_checkbox', array( 'instant' => false ) ),
		array( 'tw_code_copy', __( '代码块复制按钮', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '在文章代码块右上角显示「复制」，一键复制代码内容。', 'echo' ) ) ),
		array( 'tw_masonry', __( '瀑布流列表', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '首页、分类与搜索结果改为多列瀑布流排版，卡片高度不齐时自动错落排布。', 'echo' ) ) ),
		array( 'tw_masonry_cols', __( '瀑布流列数', 'echo' ), 'echo_field_number', array( 'min' => 2, 'max' => 4, 'step' => 1, 'desc' => __( '桌面端列数；平板自动 2 列，手机 1 列。', 'echo' ) ) ),
		array( 'tw_smooth_scroll', __( '平滑滚动', 'echo' ), 'echo_field_checkbox', array( 'instant' => false ) ),
		array( 'tw_nav_my', __( '导航栏「我的」入口', 'echo' ), 'echo_field_checkbox', array( 'instant' => false ) ),
		array( 'tw_nav_my_label', __( '入口文字', 'echo' ), 'echo_field_text', array( 'desc' => __( '默认「我的」。', 'echo' ) ) ),
	);

	foreach ( $echo_tw_fields as $field ) {
		$args = isset( $field[3] ) ? $field[3] : array();
		$args['label_for'] = $field[0];
		add_settings_field( 'echo_' . $field[0], $field[1], $field[2], 'echo-settings', 'echo_section_tweaks', $args );
	}

	// 登录 / 注册
	add_settings_section(
		'echo_section_auth',
		__( '登录 / 注册', 'echo' ),
		'__return_false',
		'echo-settings'
	);

	$echo_auth_fields = array(
		array( 'auth_enabled', __( '启用登录 / 注册页', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '关闭后页面只显示提示，导航栏也不再显示登录 / 注册入口。', 'echo' ) ) ),
		array( 'auth_login_slug', __( '页面别名', 'echo' ), 'echo_field_auth_slug', array( 'mode' => 'login', 'desc' => __( '登录 / 注册 / 找回密码共用这一个页面，用 ?view= 切换，不需要再建第二个页面。', 'echo' ) ) ),
		array( 'auth_show_nav', __( '导航栏入口', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '未登录时在导航栏显示「登录 / 注册」。', 'echo' ) ) ),
		array( 'auth_nav_login_label', __( '登录入口文字', 'echo' ), 'echo_field_text', array( 'desc' => __( '默认「登录」。', 'echo' ) ) ),
		array( 'auth_nav_register_label', __( '注册入口文字', 'echo' ), 'echo_field_text', array( 'desc' => __( '默认「注册」。', 'echo' ) ) ),
		array( 'auth_show_tabs', __( '显示登录 / 注册标签', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '在页面顶部显示「登录 / 注册」切换；找回密码不占标签位，而是登录表单里的「忘记密码？」链接。', 'echo' ) ) ),
		array( 'auth_allow_register', __( '允许前台注册', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '需同时开启 WordPress「设置 → 常规 → 任何人都可以注册」。', 'echo' ) ) ),
		array( 'auth_register_password', __( '注册时自设密码', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '开启：用户自己填写密码；关闭：由 WordPress 生成随机密码并邮件发送。', 'echo' ) ) ),
		array( 'auth_password_min', __( '密码最小长度', 'echo' ), 'echo_field_number', array( 'min' => 6, 'max' => 32, 'step' => 1, 'suffix' => '位' ) ),
		array( 'auth_email_code', __( '注册需邮箱验证码', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '注册表单会多出「邮箱验证码」一栏，验证通过才创建账号。请先在「邮件 / SMTP」配好发信，否则验证码发不出去。', 'echo' ) ) ),
		array( 'auth_email_code_ttl', __( '验证码有效期', 'echo' ), 'echo_field_number', array( 'min' => 5, 'max' => 60, 'step' => 1, 'suffix' => '分钟' ) ),
		array( 'auth_email_subject', __( '验证码邮件主题', 'echo' ), 'echo_field_text', array( 'desc' => __( '支持 {site}、{code}、{minutes} 占位符。留空使用默认主题。', 'echo' ) ) ),
		array( 'auth_email_body', __( '验证码邮件正文', 'echo' ), 'echo_field_textarea', array( 'rows' => 6, 'class' => 'echo-code-textarea', 'desc' => __( '支持 {site}、{code}、{minutes} 占位符，会自动套上邮件版式。留空使用默认正文。', 'echo' ) ) ),
		array( 'auth_email_welcome', __( '注册成功后发欢迎邮件', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '账号创建成功后，再发一封欢迎信，方便用户留存登录地址。', 'echo' ) ) ),
		array( 'auth_email_welcome_subject', __( '欢迎邮件主题', 'echo' ), 'echo_field_text', array( 'desc' => __( '支持 {site}、{user} 占位符。', 'echo' ) ) ),
		array( 'auth_email_welcome_body', __( '欢迎邮件正文', 'echo' ), 'echo_field_textarea', array( 'rows' => 5, 'class' => 'echo-code-textarea', 'desc' => __( '支持 {site}、{user}、{login_url} 占位符。留空使用默认正文。', 'echo' ) ) ),
		array( 'auth_auto_login', __( '注册后自动登录', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '仅在「注册时自设密码」开启时生效；生成密码模式会提示查收邮件。', 'echo' ) ) ),
		array( 'auth_redirect_logged_in', __( '已登录访问时跳转', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '已登录用户打开登录 / 注册页时，直接跳到「登录后跳转」目标。', 'echo' ) ) ),
		array( 'auth_after_login', __( '登录后跳转', 'echo' ), 'echo_field_select', array( 'options' => array( 'my' => __( '个人中心', 'echo' ), 'home' => __( '首页', 'echo' ), 'custom' => __( '自定义地址', 'echo' ) ) ) ),
		array( 'auth_after_login_url', __( '自定义跳转地址', 'echo' ), 'echo_field_text', array( 'desc' => __( '仅在「登录后跳转」选择「自定义地址」时生效。', 'echo' ) ) ),
		array( 'auth_show_remember', __( '显示「记住我」', 'echo' ), 'echo_field_checkbox', array( 'instant' => false ) ),
		array( 'auth_show_lostpassword', __( '启用找回密码', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '关闭后不显示「找回密码」标签和登录表单里的「忘记密码？」链接。', 'echo' ) ) ),
		array( 'auth_terms_enabled', __( '注册需同意条款', 'echo' ), 'echo_field_checkbox', array( 'instant' => false ) ),
		array( 'auth_terms_text', __( '条款文字', 'echo' ), 'echo_field_textarea', array( 'rows' => 2, 'desc' => __( '支持基础 HTML，例如链接。留空则显示默认文案。', 'echo' ) ) ),
		array( 'auth_login_title', __( '登录页标题', 'echo' ), 'echo_field_text', array( 'desc' => __( '同时作为登录按钮文字。默认「登录」。', 'echo' ) ) ),
		array( 'auth_register_title', __( '注册页标题', 'echo' ), 'echo_field_text', array( 'desc' => __( '同时作为注册按钮文字。默认「注册」。', 'echo' ) ) ),
		array( 'auth_lostpassword_title', __( '找回密码标题', 'echo' ), 'echo_field_text', array( 'desc' => __( '找回密码视图的标题文字。默认「找回密码」。', 'echo' ) ) ),
		array( 'auth_welcome', __( '欢迎文案', 'echo' ), 'echo_field_textarea', array( 'rows' => 2, 'desc' => __( '显示在标题下方，留空则不显示。', 'echo' ) ) ),
		array( 'auth_shortcode', __( '第三方登录短代码', 'echo' ), 'echo_field_text', array( 'desc' => __( '可选。填入第三方登录插件提供的短代码，会渲染在表单下方。', 'echo' ) ) ),

		// 彩虹聚合登录适配（检测插件钩子自动渲染，未安装插件时零输出）
		array( 'auth_layout', __( '卡片风格', 'echo' ), 'echo_field_select', array( 'options' => array( 'auto' => __( '跟随全局风格', 'echo' ), 'classic' => __( '强制经典', 'echo' ), 'miuix' => __( '强制 Miuix', 'echo' ), 'md3' => __( '强制 Material 3', 'echo' ) ) ) ),
		array( 'auth_show_sidebar', __( '显示侧边栏', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '默认关闭，登录 / 注册页整页居中展示。', 'echo' ) ) ),
		array( 'auth_throttle', __( '提交频率限制', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '同一 IP 15 分钟内登录失败 12 次、注册 6 次、找回密码 8 次后暂停提交，防止暴力尝试与邮件轰炸。', 'echo' ) ) ),
		array( 'auth_custom_css', __( '自定义 CSS', 'echo' ), 'echo_field_textarea', array( 'rows' => 5, 'class' => 'echo-code-textarea', 'desc' => __( '仅填写 CSS，会追加到前台样式末尾。不要写 <style> 标签。', 'echo' ) ) ),
	);

	foreach ( $echo_auth_fields as $field ) {
		$args = isset( $field[3] ) ? $field[3] : array();
		$args['label_for'] = $field[0];
		add_settings_field( 'echo_' . $field[0], $field[1], $field[2], 'echo-settings', 'echo_section_auth', $args );
	}

	// 邮件 / SMTP
	add_settings_section(
		'echo_section_mail',
		__( '邮件 / SMTP', 'echo' ),
		'echo_section_mail_desc',
		'echo-settings'
	);

	$echo_mail_fields = array(
		array( 'smtp_enabled', __( '启用 SMTP 发信', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '关闭时使用服务器自带的 mail()，多数虚拟主机下容易进垃圾箱或被拒收。', 'echo' ) ) ),
		array( 'smtp_preset', __( '常用服务商', 'echo' ), 'echo_field_smtp_preset', array() ),
		array( 'smtp_host', __( 'SMTP 主机', 'echo' ), 'echo_field_text', array( 'desc' => __( '例如 smtp.qq.com。不要带 http:// 或端口。', 'echo' ) ) ),
		array( 'smtp_port', __( '端口', 'echo' ), 'echo_field_number', array( 'min' => 1, 'max' => 65535, 'step' => 1, 'desc' => __( 'SSL 一般 465，STARTTLS 一般 587，明文 25。', 'echo' ) ) ),
		array( 'smtp_secure', __( '加密方式', 'echo' ), 'echo_field_select', array( 'options' => array( 'ssl' => 'SSL（465）', 'tls' => 'STARTTLS（587）', 'none' => __( '不加密（25）', 'echo' ) ), 'desc' => __( '与服务商要求保持一致，腾讯 / 网易系邮箱多为 SSL 465。', 'echo' ) ) ),
		array( 'smtp_auth', __( '需要登录认证', 'echo' ), 'echo_field_checkbox', array( 'instant' => false ) ),
		array( 'smtp_user', __( 'SMTP 账号', 'echo' ), 'echo_field_text', array( 'desc' => __( '通常是完整邮箱地址，例如 you@qq.com。', 'echo' ) ) ),
		array( 'smtp_pass', __( 'SMTP 密码', 'echo' ), 'echo_field_secret', array( 'desc' => __( 'QQ / 163 等邮箱需要填写「授权码」而不是登录密码；授权码在邮箱设置里单独生成。出于安全考虑，已保存的密码不会回显，留空即保持不变。', 'echo' ) ) ),
		array( 'smtp_from_email', __( '发件邮箱', 'echo' ), 'echo_field_text', array( 'desc' => __( '留空则用 SMTP 账号。网易 / QQ 要求发件邮箱与登录账号一致，否则会被拒信。', 'echo' ) ) ),
		array( 'smtp_from_name', __( '发件人名称', 'echo' ), 'echo_field_text', array( 'desc' => __( '收件箱里显示的发送者名称，留空使用站点名称。', 'echo' ) ) ),
		array( 'smtp_timeout', __( '连接超时', 'echo' ), 'echo_field_number', array( 'min' => 5, 'max' => 60, 'step' => 1, 'suffix' => '秒', 'desc' => __( 'SMTP 连不上时，避免页面长时间卡住。', 'echo' ) ) ),
		array( 'mail_test', __( '发送测试', 'echo' ), 'echo_field_mail_test', array() ),
	);

	foreach ( $echo_mail_fields as $field ) {
		$args = isset( $field[3] ) ? $field[3] : array();
		// 纯操作类字段（预设、测试）不对应具体设置项，不加 label_for
		if ( ! in_array( $field[0], array( 'smtp_preset', 'mail_test' ), true ) ) {
			$args['label_for'] = $field[0];
		}
		add_settings_field( 'echo_' . $field[0], $field[1], $field[2], 'echo-settings', 'echo_section_mail', $args );
	}

	// 聚合登录（主题原生集成，无需插件）
	add_settings_section(
		'echo_section_social',
		__( '聚合登录', 'echo' ),
		'__return_false',
		'echo-settings'
	);

	add_settings_field(
		'echo_social_appurl',
		__( '接口地址', 'echo' ),
		'echo_field_text',
		'echo-settings',
		'echo_section_social',
		array(
			'label_for' => 'social_appurl',
			'desc'      => __( '彩虹聚合登录服务端地址，以 http:// 或 https:// 开头，例如 https://u.cccyun.cc', 'echo' ),
		)
	);
	add_settings_field(
		'echo_social_appid',
		__( 'APPID', 'echo' ),
		'echo_field_text',
		'echo-settings',
		'echo_section_social',
		array( 'label_for' => 'social_appid' )
	);
	add_settings_field(
		'echo_social_appkey',
		__( 'APPKEY', 'echo' ),
		'echo_field_text',
		'echo-settings',
		'echo_section_social',
		array( 'label_for' => 'social_appkey' )
	);
	add_settings_field(
		'echo_social_types',
		__( '启用登录方式', 'echo' ),
		'echo_field_social_types',
		'echo-settings',
		'echo_section_social',
		array( 'label_for' => 'social_types' )
	);
	add_settings_field(
		'echo_social_autoreg',
		__( '自动注册', 'echo' ),
		'echo_field_checkbox',
		'echo-settings',
		'echo_section_social',
		array(
			'label_for' => 'social_autoreg',
			'instant'   => false,
			'desc'      => __( '第三方账号首次登录时自动创建用户；需同时在「设置 → 常规」开启任何人可注册。', 'echo' ),
		)
	);
	add_settings_field(
		'echo_social_login',
		__( '显示登录按钮', 'echo' ),
		'echo_field_checkbox',
		'echo-settings',
		'echo_section_social',
		array(
			'label_for' => 'social_login',
			'instant'   => false,
			'desc'      => __( '在登录 / 注册表单下方显示第三方登录按钮。', 'echo' ),
		)
	);
	add_settings_field(
		'echo_social_title',
		__( '分隔标题', 'echo' ),
		'echo_field_text',
		'echo-settings',
		'echo_section_social',
		array( 'label_for' => 'social_title' )
	);
	add_settings_field(
		'echo_social_binding',
		__( '个人中心显示绑定入口', 'echo' ),
		'echo_field_checkbox',
		'echo-settings',
		'echo_section_social',
		array(
			'label_for' => 'social_binding',
			'instant'   => false,
			'desc'      => __( '在「我的」资料卡显示社交账号绑定 / 解绑入口。', 'echo' ),
		)
	);
	add_settings_field(
		'echo_social_avatar',
		__( '使用社交头像', 'echo' ),
		'echo_field_checkbox',
		'echo-settings',
		'echo_section_social',
		array(
			'label_for' => 'social_avatar',
			'instant'   => false,
			'desc'      => __( '用户未上传自定义头像时优先使用社交头像，再回退 Gravatar。', 'echo' ),
		)
	);

	// 云湖登录（独立 OAuth2，与彩虹登录分别配置）
	add_settings_field(
		'echo_yh_enable',
		__( '启用云湖登录', 'echo' ),
		'echo_field_checkbox',
		'echo-settings',
		'echo_section_social',
		array(
			'label_for' => 'yh_enable',
			'instant'   => false,
			'desc'      => __( '独立 OAuth2 登录，不依赖彩虹登录。需在云湖开放平台创建应用并把下方回调地址登记为完全一致的地址。', 'echo' ),
		)
	);
	add_settings_field(
		'echo_yh_client_id',
		__( '云湖 Client ID', 'echo' ),
		'echo_field_text',
		'echo-settings',
		'echo_section_social',
		array( 'label_for' => 'yh_client_id' )
	);
	add_settings_field(
		'echo_yh_client_secret',
		__( '云湖 Client Secret', 'echo' ),
		'echo_field_text',
		'echo-settings',
		'echo_section_social',
		array(
			'label_for' => 'yh_client_secret',
			'desc'      => __( '仅保存在服务端，不会输出到前台。', 'echo' ),
		)
	);
	add_settings_field(
		'echo_yh_callback_hint',
		__( '云湖回调地址', 'echo' ),
		'echo_field_yh_callback',
		'echo-settings',
		'echo_section_social',
		array( 'label_for' => 'yh_callback_hint' )
	);

	// 用户主页（UID）
	add_settings_section(
		'echo_section_user',
		__( '用户主页', 'echo' ),
		'__return_false',
		'echo-settings'
	);

	$echo_user_fields = array(
		array( 'user_enabled', __( '启用用户主页', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '启用后可通过 /uid/{用户ID} 访问公开主页；关闭后返回 404。', 'echo' ) ) ),
		array( 'user_author_redirect', __( '作者链接跳转主页', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '开启后，访问 /author/xxx（文章页、评论里的作者链接）会自动 301 跳转到该作者的 /uid/{ID} 个人主页。', 'echo' ) ) ),
		array( 'user_base', __( '链接前缀', 'echo' ), 'echo_field_text', array( 'desc' => sprintf( /* translators: %s: 示例地址 */ __( '默认 uid，示例：%s。修改后若出现 404，请到「设置 → 固定链接」点一次保存。', 'echo' ), home_url( '/' . echo_user_base() . '/1/' ) ) ) ),
		array( 'user_allow_edit', __( '允许自助编辑', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '用户在自己的主页可以修改昵称、简介与个人网站。', 'echo' ) ) ),
		array( 'user_allow_password', __( '允许修改密码', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '需要验证当前密码；密码长度沿用登录 / 注册里的最小长度设置。', 'echo' ) ) ),
		array( 'user_allow_avatar', __( '允许上传自定义头像', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '用户可在自己主页上传头像，全站（主页、我的、评论区）优先显示；关闭则只使用 Gravatar。', 'echo' ) ) ),
		array( 'user_avatar_max_kb', __( '头像最大体积', 'echo' ), 'echo_field_number', array( 'min' => 256, 'max' => 8192, 'step' => 256, 'suffix' => 'KB' ) ),
		array( 'user_avatar_size', __( '头像尺寸', 'echo' ), 'echo_field_number', array( 'min' => 32, 'max' => 256, 'step' => 8, 'suffix' => 'px' ) ),
		array( 'user_show_stats', __( '显示数据统计', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '文章数、评论数与用户编号。', 'echo' ) ) ),
		array( 'user_show_posts', __( '显示最近文章', 'echo' ), 'echo_field_checkbox', array( 'instant' => false ) ),
		array( 'user_show_comments', __( '显示最近评论', 'echo' ), 'echo_field_checkbox', array( 'instant' => false ) ),
		array( 'user_recent_posts', __( '最近文章数量', 'echo' ), 'echo_field_number', array( 'min' => 0, 'max' => 20, 'step' => 1, 'desc' => __( '填 0 不显示。', 'echo' ) ) ),
		array( 'user_recent_comments', __( '最近评论数量', 'echo' ), 'echo_field_number', array( 'min' => 0, 'max' => 20, 'step' => 1, 'desc' => __( '填 0 不显示。', 'echo' ) ) ),
		array( 'user_show_sidebar', __( '显示侧边栏', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '默认关闭，整页展示资料。', 'echo' ) ) ),
		array( 'user_card_style', __( '卡片风格', 'echo' ), 'echo_field_select', array( 'options' => array( 'auto' => __( '跟随全局风格', 'echo' ), 'classic' => __( '强制经典', 'echo' ), 'miuix' => __( '强制 Miuix', 'echo' ), 'md3' => __( '强制 Material 3', 'echo' ) ) ) ),
		array( 'user_portal', __( '三栏个人主页', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '开启后个人主页显示为博客式三栏：左侧资料导航、中间文章卡片流、右侧搜索/归档/分类，并隐藏该页顶部横条。', 'echo' ) ) ),
		array( 'user_portal_tagline', __( '主页签名', 'echo' ), 'echo_field_text', array( 'desc' => __( '显示在头像下方与封面横幅上；留空则使用用户简介。', 'echo' ) ) ),
		array( 'user_portal_posts', __( '主页文章数量', 'echo' ), 'echo_field_number', array( 'min' => 0, 'max' => 50, 'step' => 1, 'desc' => __( '中间卡片流展示的文章数量，填 0 不显示文章。', 'echo' ) ) ),
		array( 'user_portal_cover', __( '封面图地址', 'echo' ), 'echo_field_text', array( 'desc' => __( '主页顶部横幅的自定义图片 URL；留空使用主题默认渐变封面。', 'echo' ) ) ),
		array( 'user_portal_dark', __( '显示深色模式开关', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '在左侧栏显示深色模式切换按钮（仅本页生效，自动记忆）。', 'echo' ) ) ),
		array( 'user_nav_edit', __( '允许前台编辑导航', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '开启后，用户可在个人主页与个人中心自定义左侧导航（显隐/排序/改名换链接/自定义项）；后台用户资料页始终可编辑。', 'echo' ) ) ),
		array( 'user_custom_css', __( '自定义 CSS', 'echo' ), 'echo_field_textarea', array( 'rows' => 5, 'class' => 'echo-code-textarea', 'desc' => __( '仅填写 CSS，会追加到前台样式末尾。不要写 <style> 标签。', 'echo' ) ) ),
	);

	foreach ( $echo_user_fields as $field ) {
		$args = isset( $field[3] ) ? $field[3] : array();
		$args['label_for'] = $field[0];
		add_settings_field( 'echo_' . $field[0], $field[1], $field[2], 'echo-settings', 'echo_section_user', $args );
	}

	// 站点标识（Logo、站点标题、副标题）
	add_settings_section(
		'echo_section_identity',
		__( '站点标识', 'echo' ),
		'__return_false',
		'echo-settings'
	);

	add_settings_field(
		'echo_custom_logo',
		__( 'Logo', 'echo' ),
		'echo_field_logo',
		'echo-settings',
		'echo_section_identity',
		array(
			'label_for' => 'echo_custom_logo',
			'desc'      => __( '上传后显示在网站顶部导航栏，建议使用透明背景的 PNG。', 'echo' ),
		)
	);

	add_settings_field(
		'echo_text_logo_enable',
		__( '启用文字 Logo', 'echo' ),
		'echo_field_checkbox',
		'echo-settings',
		'echo_section_identity',
		array(
			'label_for' => 'text_logo_enable',
			'desc'      => __( '未上传图片 Logo 时，在导航栏显示文字 Logo；优先级低于图片 Logo。', 'echo' ),
		)
	);

	add_settings_field(
		'echo_text_logo',
		__( '文字 Logo 内容', 'echo' ),
		'echo_field_text',
		'echo-settings',
		'echo_section_identity',
		array(
			'label_for' => 'text_logo',
			'desc'      => __( '显示在导航栏的品牌文字，例如 EcHo。', 'echo' ),
		)
	);

	add_settings_field(
		'echo_text_logo_accent',
		__( '强调部分', 'echo' ),
		'echo_field_text',
		'echo-settings',
		'echo_section_identity',
		array(
			'label_for' => 'text_logo_accent',
			'desc'      => __( '文字开头的这一段会用主题色高亮，例如 Ec；留空则整段同色。', 'echo' ),
		)
	);

	add_settings_field(
		'echo_site_title',
		__( '站点标题', 'echo' ),
		'echo_field_site_title',
		'echo-settings',
		'echo_section_identity',
		array(
			'label_for' => 'echo_site_title',
		)
	);

	add_settings_field(
		'echo_site_tagline',
		__( '站点副标题', 'echo' ),
		'echo_field_site_tagline',
		'echo-settings',
		'echo_section_identity',
		array(
			'label_for' => 'echo_site_tagline',
		)
	);

	// 颜色
	add_settings_section(
		'echo_section_colors',
		__( '颜色', 'echo' ),
		'__return_false',
		'echo-settings'
	);

	add_settings_field(
		'echo_primary_color',
		__( '主题色', 'echo' ),
		'echo_field_color',
		'echo-settings',
		'echo_section_colors',
		array(
			'label_for' => 'echo_primary_color',
			'desc'      => __( '用于链接、按钮、分类标签等强调色。', 'echo' ),
		)
	);

	// 布局
	add_settings_section(
		'echo_section_layout',
		__( '布局', 'echo' ),
		'__return_false',
		'echo-settings'
	);

	add_settings_field(
		'echo_sidebar_position',
		__( '侧边栏位置', 'echo' ),
		'echo_field_sidebar_position',
		'echo-settings',
		'echo_section_layout',
		array(
			'label_for' => 'echo_sidebar_position',
		)
	);

	add_settings_field(
		'echo_content_width',
		__( '内容区最大宽度', 'echo' ),
		'echo_field_content_width',
		'echo-settings',
		'echo_section_layout',
		array(
			'label_for' => 'echo_content_width',
			'desc'      => __( '整个页面内容的最大宽度（像素），默认 1180。', 'echo' ),
		)
	);

	add_settings_field(
		'echo_hide_admin_bar',
		__( '隐藏前台管理员工具栏', 'echo' ),
		'echo_field_checkbox',
		'echo-settings',
		'echo_section_layout',
		array(
			'label_for' => 'hide_admin_bar',
			'desc'      => __( '登录后访问前台时，隐藏页面顶部那条黑色管理员工具栏。', 'echo' ),
		)
	);

	// 页脚
	add_settings_section(
		'echo_section_footer',
		__( '页脚', 'echo' ),
		'__return_false',
		'echo-settings'
	);

	// 文章分类
	add_settings_section(
		'echo_section_categories',
		__( '文章分类', 'echo' ),
		'__return_false',
		'echo-settings'
	);

	// 前台发文章
	add_settings_section(
		'echo_section_front_post',
		__( '前台发文章', 'echo' ),
		'__return_false',
		'echo-settings'
	);

	$echo_fp_fields = array(
		array( 'fp_enabled', __( '启用前台发文章', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '开启后，具备发文权限的登录用户可通过 /write 页面撰写、编辑自己的文章。', 'echo' ) ) ),
		array( 'fp_base', __( '页面别名', 'echo' ), 'echo_field_fp_base', array() ),
		array( 'fp_allow_status', __( '可用的提交方式', 'echo' ), 'echo_field_fp_status', array() ),
		array( 'fp_default_status', __( '默认提交方式', 'echo' ), 'echo_field_select', array( 'options' => array( 'draft' => __( '存为草稿', 'echo' ), 'pending' => __( '提交审核', 'echo' ), 'publish' => __( '直接发布', 'echo' ) ), 'desc' => __( '新建文章时默认选中的状态。', 'echo' ) ) ),
		array( 'fp_allow_category', __( '允许选择分类', 'echo' ), 'echo_field_checkbox', array( 'instant' => false ) ),
		array( 'fp_allow_tags', __( '允许填写标签', 'echo' ), 'echo_field_checkbox', array( 'instant' => false ) ),
		array( 'fp_allow_thumbnail', __( '允许上传封面', 'echo' ), 'echo_field_checkbox', array( 'instant' => false ) ),
		array( 'fp_thumbnail_max_kb', __( '封面大小上限', 'echo' ), 'echo_field_number', array( 'min' => 256, 'max' => 8192, 'step' => 256, 'suffix' => 'KB' ) ),
		array( 'fp_content_min', __( '正文最少字数', 'echo' ), 'echo_field_number', array( 'min' => 0, 'max' => 5000, 'step' => 50, 'desc' => __( '0 表示不限制。', 'echo' ) ) ),
		array( 'fp_editor_modes', __( '可用的输入模式', 'echo' ), 'echo_field_fp_editor_modes', array() ),
		array( 'fp_editor_default', __( '默认输入模式', 'echo' ), 'echo_field_fp_editor_default', array() ),
		array( 'fp_nav', __( '导航栏显示入口', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '在有发文权限的用户导航栏显示「写文章」入口。', 'echo' ) ) ),
		array( 'fp_nav_label', __( '入口文字', 'echo' ), 'echo_field_text', array( 'desc' => __( '默认「写文章」。', 'echo' ) ) ),
	);

	foreach ( $echo_fp_fields as $field ) {
		$args            = isset( $field[3] ) ? $field[3] : array();
		$args['label_for'] = $field[0];
		add_settings_field( 'echo_' . $field[0], $field[1], $field[2], 'echo-settings', 'echo_section_front_post', $args );
	}

	// 外链中转页
	add_settings_section(
		'echo_section_link_go',
		__( '外链中转页', 'echo' ),
		'__return_false',
		'echo-settings'
	);

	$echo_lgo_fields = array(
		array( 'lgo_enabled', __( '启用外链跳转提醒', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '开启后，全站外部链接点击时先显示提醒中转页，再跳转到目标网站。', 'echo' ) ) ),
		array( 'lgo_base', __( '中转页别名', 'echo' ), 'echo_field_lgo_base', array() ),
		array( 'lgo_mode', __( '跳转方式', 'echo' ), 'echo_field_select', array( 'options' => array( 'auto' => __( '倒计时自动跳转', 'echo' ), 'manual' => __( '手动点击才跳转', 'echo' ) ) ) ),
		array( 'lgo_delay', __( '倒计时秒数', 'echo' ), 'echo_field_number', array( 'min' => 1, 'max' => 30, 'step' => 1, 'suffix' => __( '秒', 'echo' ) ) ),
		array( 'lgo_title', __( '提醒标题', 'echo' ), 'echo_field_text', array() ),
		array( 'lgo_message', __( '提醒文案', 'echo' ), 'echo_field_text', array() ),
		array( 'lgo_btn_text', __( '继续按钮文字', 'echo' ), 'echo_field_text', array() ),
		array( 'lgo_new_tab', __( '目标链接新窗口打开', 'echo' ), 'echo_field_checkbox', array( 'instant' => false ) ),
		array( 'lgo_whitelist', __( '白名单域名', 'echo' ), 'echo_field_textarea', array( 'rows' => 5, 'class' => 'echo-code-textarea', 'desc' => __( '每行一个域名，这些域名的链接不经过中转。支持 *.example.com 匹配子域。', 'echo' ) ) ),
	);

	foreach ( $echo_lgo_fields as $field ) {
		$args            = isset( $field[3] ) ? $field[3] : array();
		$args['label_for'] = $field[0];
		add_settings_field( 'echo_' . $field[0], $field[1], $field[2], 'echo-settings', 'echo_section_link_go', $args );
	}

	// 阅读互动
	add_settings_section(
		'echo_section_eng',
		__( '阅读互动', 'echo' ),
		'__return_false',
		'echo-settings'
	);

	$echo_eng_fields = array(
		array( 'eng_views_enable', __( '启用阅读量统计', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '统计文章阅读次数，并在文章卡片与文章页显示。同一访客在去重窗口内重复访问只计一次。', 'echo' ) ) ),
		array( 'eng_view_dedup_h', __( '阅读量去重窗口', 'echo' ), 'echo_field_number', array( 'min' => 0, 'max' => 720, 'step' => 1, 'suffix' => __( '小时', 'echo' ), 'desc' => __( '同一访客在该时长内重复阅读同一篇不重复计数；填 0 关闭去重（每次访问都计）。', 'echo' ) ) ),
		array( 'eng_like_enable', __( '启用点赞', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '文章页显示点赞按钮，仅登录用户可点赞，每人每篇一次，可取消。', 'echo' ) ) ),
		array( 'eng_favorite_enable', __( '启用收藏', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '文章页显示收藏按钮，收藏的文章会汇总到个人中心「我的收藏」。', 'echo' ) ) ),
		array( 'eng_hot_count', __( '热门文章数量', 'echo' ), 'echo_field_number', array( 'min' => 1, 'max' => 20, 'step' => 1, 'desc' => __( '[echo_hot_posts] 短代码默认显示条数，也可在小工具中单独设置。', 'echo' ) ) ),
	);

	foreach ( $echo_eng_fields as $field ) {
		$args            = isset( $field[3] ) ? $field[3] : array();
		$args['label_for'] = $field[0];
		add_settings_field( 'echo_' . $field[0], $field[1], $field[2], 'echo-settings', 'echo_section_eng', $args );
	}

	// 表情
	add_settings_section(
		'echo_section_emoji',
		__( '表情', 'echo' ),
		'__return_false',
		'echo-settings'
	);

	$echo_emoji_fields = array(
		array( 'emoji_enable', __( '启用表情', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '总开关：关闭后正文/评论不再渲染表情，输入框也不再显示表情按钮。', 'echo' ) ) ),
		array( 'emoji_in_content', __( '正文渲染表情', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '将文章正文中的 [.表情名] 显示为表情图片（含前台发的文章）。', 'echo' ) ) ),
		array( 'emoji_in_comment', __( '评论渲染表情', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '将评论内容中的 [.表情名] 显示为表情图片。', 'echo' ) ) ),
		array( 'emoji_picker_post', __( '写文章显示表情按钮', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '在前台写文章页正文区显示表情选择器。', 'echo' ) ) ),
		array( 'emoji_picker_comment', __( '评论框显示表情按钮', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '在评论输入框旁显示表情选择器。', 'echo' ) ) ),
		array( 'emoji_size', __( '表情显示尺寸', 'echo' ), 'echo_field_number', array( 'min' => 12, 'max' => 48, 'step' => 1, 'suffix' => __( 'px', 'echo' ), 'desc' => __( '正文与评论中表情图片的显示大小，12–48 px。', 'echo' ) ) ),
	);

	foreach ( $echo_emoji_fields as $field ) {
		$args              = isset( $field[3] ) ? $field[3] : array();
		$args['label_for'] = $field[0];
		add_settings_field( 'echo_' . $field[0], $field[1], $field[2], 'echo-settings', 'echo_section_emoji', $args );
	}

	// 相关文章
	add_settings_section(
		'echo_section_rel',
		__( '相关文章', 'echo' ),
		'__return_false',
		'echo-settings'
	);

	$echo_rel_fields = array(
		array( 'rel_enable', __( '显示相关文章', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '在文章底部「上一篇/下一篇」下方显示相关文章推荐。', 'echo' ) ) ),
		array( 'rel_count', __( '推荐数量', 'echo' ), 'echo_field_number', array( 'min' => 1, 'max' => 12, 'step' => 1, 'desc' => __( '最多显示的相关文章条数，1–12 条。', 'echo' ) ) ),
		array( 'rel_method', __( '匹配方式', 'echo' ), 'echo_field_select', array( 'options' => array( 'both' => __( '分类 + 标签（推荐）', 'echo' ), 'category' => __( '仅同分类', 'echo' ), 'tag' => __( '仅同标签', 'echo' ) ), 'desc' => __( '按同分类、同标签或两者结合匹配相关文章。', 'echo' ) ) ),
		array( 'rel_show_thumb', __( '显示缩略图', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '相关文章卡片显示文章特色图；无特色图时用占位块。', 'echo' ) ) ),
		array( 'rel_title', __( '区块标题', 'echo' ), 'echo_field_text', array( 'desc' => __( '相关文章区块的标题文字，默认「相关文章」。', 'echo' ) ) ),
	);

	foreach ( $echo_rel_fields as $field ) {
		$args              = isset( $field[3] ) ? $field[3] : array();
		$args['label_for'] = $field[0];
		add_settings_field( 'echo_' . $field[0], $field[1], $field[2], 'echo-settings', 'echo_section_rel', $args );
	}

	// 评论互动
	add_settings_section( 'echo_section_comment', __( '评论互动', 'echo' ), '__return_false', 'echo-settings' );
	$echo_cl_fields = array(
		array( 'cl_enable', __( '启用评论点赞', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '每条评论显示点赞按钮，仅登录用户可点赞，可取消。', 'echo' ) ) ),
		array( 'cl_floor', __( '显示楼层号', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '在评论作者旁显示 #1、#2 楼层号。', 'echo' ) ) ),
		array( 'cl_badge', __( '显示身份标识', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '文章作者与管理员的评论显示身份徽章。', 'echo' ) ) ),
		array( 'cl_hot_sort', __( '默认按热度排序', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '默认按点赞数排序评论；访客可用 ?corder=hot / ?corder= 切换。', 'echo' ) ) ),
	);
	foreach ( $echo_cl_fields as $field ) {
		$args              = isset( $field[3] ) ? $field[3] : array();
		$args['label_for'] = $field[0];
		add_settings_field( 'echo_' . $field[0], $field[1], $field[2], 'echo-settings', 'echo_section_comment', $args );
	}

	// 分享按钮
	add_settings_section( 'echo_section_share', __( '分享按钮', 'echo' ), '__return_false', 'echo-settings' );
	$echo_sh_fields = array(
		array( 'sh_enable', __( '启用分享按钮', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '在文章正文前后显示分享按钮组。', 'echo' ) ) ),
		array( 'sh_position', __( '显示位置', 'echo' ), 'echo_field_select', array( 'options' => array( 'after' => __( '正文之后', 'echo' ), 'before' => __( '正文之前', 'echo' ) ) ) ),
		array( 'sh_qq', __( '显示 QQ', 'echo' ), 'echo_field_checkbox', array( 'instant' => false ) ),
		array( 'sh_qzone', __( '显示 QQ 空间', 'echo' ), 'echo_field_checkbox', array( 'instant' => false ) ),
		array( 'sh_weibo', __( '显示微博', 'echo' ), 'echo_field_checkbox', array( 'instant' => false ) ),
		array( 'sh_copy', __( '显示复制链接', 'echo' ), 'echo_field_checkbox', array( 'instant' => false ) ),
	);
	foreach ( $echo_sh_fields as $field ) {
		$args              = isset( $field[3] ) ? $field[3] : array();
		$args['label_for'] = $field[0];
		add_settings_field( 'echo_' . $field[0], $field[1], $field[2], 'echo-settings', 'echo_section_share', $args );
	}

	// 签到打卡
	add_settings_section( 'echo_section_checkin', __( '签到打卡', 'echo' ), '__return_false', 'echo-settings' );
	$echo_ci_fields = array(
		array( 'ci_enable', __( '启用签到打卡', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '开启后个人主页侧栏显示签到卡片，也可用短代码 [echo_checkin] 插入到任意页面。仅记录累计/连续天数，不涉及积分商城。', 'echo' ) ) ),
	);
	foreach ( $echo_ci_fields as $field ) {
		$args              = isset( $field[3] ) ? $field[3] : array();
		$args['label_for'] = $field[0];
		add_settings_field( 'echo_' . $field[0], $field[1], $field[2], 'echo-settings', 'echo_section_checkin', $args );
	}

	// 搜索增强
	add_settings_section( 'echo_section_search', __( '搜索增强', 'echo' ), '__return_false', 'echo-settings' );
	$echo_se_fields = array(
		array( 'se_enable', __( '启用搜索增强', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '在搜索结果页显示历史/热词/Tab/排序增强面板。', 'echo' ) ) ),
		array( 'se_history', __( '搜索历史', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '浏览器本地保存最近 8 条搜索词（仅本机可见）。', 'echo' ) ) ),
		array( 'se_hot', __( '热门搜索词', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '按站内搜索次数统计热词（一周内），显示在搜索页。', 'echo' ) ) ),
		array( 'se_user_tab', __( '用户 Tab', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '搜索结果页增加「用户」Tab，可搜索站内用户。', 'echo' ) ) ),
		array( 'se_sort', __( '排序切换', 'echo' ), 'echo_field_checkbox', array( 'instant' => false, 'desc' => __( '搜索结果页提供默认/最新/最早/标题排序切换。', 'echo' ) ) ),
	);
	foreach ( $echo_se_fields as $field ) {
		$args              = isset( $field[3] ) ? $field[3] : array();
		$args['label_for'] = $field[0];
		add_settings_field( 'echo_' . $field[0], $field[1], $field[2], 'echo-settings', 'echo_section_search', $args );
	}

	// 友情链接（数据在独立区块管理，这里放显示参数）
	add_settings_section(
		'echo_section_links',
		__( '友情链接', 'echo' ),
		'__return_false',
		'echo-settings'
	);

	add_settings_field(
		'echo_links_cols',
		__( '链接列数', 'echo' ),
		'echo_field_number',
		'echo-settings',
		'echo_section_links',
		array(
			'label_for' => 'links_cols',
			'min'       => 2,
			'max'       => 4,
			'step'      => 1,
			'desc'      => __( '短代码与默认布局的列数，移动端自动降为 1 列。', 'echo' ),
		)
	);

	add_settings_field(
		'echo_links_show_desc',
		__( '显示描述', 'echo' ),
		'echo_field_checkbox',
		'echo-settings',
		'echo_section_links',
		array(
			'label_for' => 'links_show_desc',
		)
	);

	add_settings_field(
		'echo_links_show_logo',
		__( '显示图标', 'echo' ),
		'echo_field_checkbox',
		'echo-settings',
		'echo_section_links',
		array(
			'label_for' => 'links_show_logo',
			'desc'      => __( '没有图标时显示名称首字。', 'echo' ),
		)
	);

	add_settings_field(
		'echo_links_blank',
		__( '新窗口打开', 'echo' ),
		'echo_field_checkbox',
		'echo-settings',
		'echo_section_links',
		array(
			'label_for' => 'links_blank',
		)
	);

	add_settings_field(
		'echo_links_nofollow',
		__( '添加 nofollow', 'echo' ),
		'echo_field_checkbox',
		'echo-settings',
		'echo_section_links',
		array(
			'label_for' => 'links_nofollow',
		)
	);

	add_settings_field(
		'echo_links_show_sidebar',
		__( '模板页显示侧边栏', 'echo' ),
		'echo_field_checkbox',
		'echo-settings',
		'echo_section_links',
		array(
			'label_for' => 'links_show_sidebar',
			'desc'      => __( '仅影响选择「友情链接」页面模板的页面；短代码不受影响。', 'echo' ),
		)
	);


	add_settings_field(
		'echo_exclude_categories',
		__( '首页排除的分类', 'echo' ),
		'echo_field_exclude_categories',
		'echo-settings',
		'echo_section_categories',
		array(
			'label_for' => 'exclude_categories',
			'desc'      => __( '勾选的分类将不会显示在首页文章列表中。不勾选任何项即显示全部分类。', 'echo' ),
		)
	);

	add_settings_field(
		'echo_show_category_badge',
		__( '显示分类徽章', 'echo' ),
		'echo_field_checkbox',
		'echo-settings',
		'echo_section_categories',
		array(
			'label_for' => 'show_category_badge',
			'desc'      => __( '在文章列表和文章页顶部显示分类徽章。', 'echo' ),
		)
	);

	add_settings_field(
		'echo_footer_text',
		__( '页脚版权文字', 'echo' ),
		'echo_field_footer_text',
		'echo-settings',
		'echo_section_footer',
		array(
			'label_for' => 'echo_footer_text',
			'desc'      => __( '显示在页脚的自定义文字，留空则显示默认版权信息。', 'echo' ),
		)
	);

	add_settings_field(
		'echo_footer_credit',
		__( '显示主题署名', 'echo' ),
		'echo_field_checkbox',
		'echo-settings',
		'echo_section_footer',
		array(
			'label_for' => 'footer_credit',
			'desc'      => __( '在页脚显示「使用 Echo 主题」的署名链接。', 'echo' ),
		)
	);

	add_settings_field(
		'echo_hide_tagline',
		__( '隐藏站点副标题', 'echo' ),
		'echo_field_checkbox',
		'echo-settings',
		'echo_section_footer',
		array(
			'label_for' => 'hide_tagline',
			'desc'      => __( '在页脚隐藏站点描述文字。', 'echo' ),
		)
	);
}
add_action( 'admin_init', 'echo_settings_init' );

/**
 * 清洗并保存设置
 *
 * @param array $input 提交的原始数据。
 * @return array
 */
function echo_sanitize_settings( $input ) {
	$defaults = echo_default_settings();
	$output   = array();

	// Logo：存附件 ID，并同步到 WordPress 的 custom_logo 选项
	$output['custom_logo'] = isset( $input['custom_logo'] ) ? absint( $input['custom_logo'] ) : 0;
	set_theme_mod( 'custom_logo', $output['custom_logo'] );

	// 文字 Logo
	$output['text_logo_enable'] = isset( $input['text_logo_enable'] ) && '1' === (string) $input['text_logo_enable'];
	$echo_text_logo             = isset( $input['text_logo'] ) ? sanitize_text_field( wp_unslash( $input['text_logo'] ) ) : '';
	$output['text_logo']        = '' !== $echo_text_logo ? $echo_text_logo : $defaults['text_logo'];
	$output['text_logo_accent'] = isset( $input['text_logo_accent'] ) ? sanitize_text_field( wp_unslash( $input['text_logo_accent'] ) ) : '';

	// 站点标题 / 副标题：同步到 WordPress 标准选项
	if ( isset( $input['site_title'] ) ) {
		$site_title = sanitize_text_field( $input['site_title'] );
		if ( '' !== $site_title ) {
			update_option( 'blogname', $site_title );
		}
	}

	if ( isset( $input['site_tagline'] ) ) {
		$site_tagline = sanitize_text_field( $input['site_tagline'] );
		update_option( 'blogdescription', $site_tagline );
	}

	$output['primary_color'] = isset( $input['primary_color'] ) ? sanitize_hex_color( $input['primary_color'] ) : $defaults['primary_color'];
	if ( '' === $output['primary_color'] ) {
		$output['primary_color'] = $defaults['primary_color'];
	}

	$output['sidebar_position'] = ( isset( $input['sidebar_position'] ) && 'left' === $input['sidebar_position'] ) ? 'left' : 'right';

	// 界面风格：classic / miuix / md3
	$ui_style = isset( $input['ui_style'] ) ? (string) $input['ui_style'] : 'classic';
	$output['ui_style'] = in_array( $ui_style, array( 'classic', 'miuix', 'md3' ), true ) ? $ui_style : 'classic';

	// 全站深浅色：默认模式仅允许 system / light / dark
	$theme_mode = isset( $input['theme_mode'] ) ? (string) $input['theme_mode'] : 'system';
	$output['theme_mode'] = in_array( $theme_mode, array( 'system', 'light', 'dark' ), true ) ? $theme_mode : 'system';
	$output['theme_mode_toggle'] = isset( $input['theme_mode_toggle'] ) && '1' === (string) $input['theme_mode_toggle'];

	$width                   = isset( $input['content_width'] ) ? absint( $input['content_width'] ) : $defaults['content_width'];
	$output['content_width'] = max( 800, min( 1600, $width ) );

	$output['footer_text'] = isset( $input['footer_text'] ) ? wp_kses_post( $input['footer_text'] ) : '';

	// 复选框：勾选时值为 "1"，未勾选时字段不提交，需分别处理
	$output['footer_credit']  = isset( $input['footer_credit'] ) && '1' === (string) $input['footer_credit'];
	$output['hide_tagline']   = isset( $input['hide_tagline'] ) && '1' === (string) $input['hide_tagline'];
	$output['hide_admin_bar'] = isset( $input['hide_admin_bar'] ) && '1' === (string) $input['hide_admin_bar'];
	$output['show_category_badge'] = isset( $input['show_category_badge'] ) && '1' === (string) $input['show_category_badge'];
	$output['ascii_slug']          = isset( $input['ascii_slug'] ) && '1' === (string) $input['ascii_slug'];
	$output['admin_post_columns']  = isset( $input['admin_post_columns'] ) && '1' === (string) $input['admin_post_columns'];

	// 固定链接结构：写入 WP 核心选项（仅在变化时）
	if ( isset( $input['permalink_structure'] ) ) {
		$structure = echo_sanitize_permalink_structure( $input['permalink_structure'] );
		if ( '' !== $structure && get_option( 'permalink_structure' ) !== $structure ) {
			update_option( 'permalink_structure', $structure );
			// 标记需要刷新重写规则（在 admin_init 之后执行）
			set_transient( 'echo_flush_rewrite', 1, 60 );
		}
	}

	// 排除分类：数组，每项为分类 ID（正整数）
	$output['exclude_categories'] = array();
	if ( isset( $input['exclude_categories'] ) && is_array( $input['exclude_categories'] ) ) {
		foreach ( $input['exclude_categories'] as $cat_id ) {
			$cat_id = absint( $cat_id );
			if ( $cat_id > 0 ) {
				$output['exclude_categories'][] = $cat_id;
			}
		}
		$output['exclude_categories'] = array_values( array_unique( $output['exclude_categories'] ) );
	}

	// 「我的」界面与前端微调
	echo_sanitize_extra_settings( $input, $output );

	// 登录 / 注册
	echo_sanitize_auth_settings( $input, $output );

	// 邮件 / SMTP 与注册邮件
	echo_sanitize_mail_settings( $input, $output );

	// 彩虹聚合登录
	echo_sanitize_social_settings( $input, $output );

	// 云湖登录
	if ( function_exists( 'echo_sanitize_yh_settings' ) ) {
		echo_sanitize_yh_settings( $input, $output );
	}

	// 用户主页
	echo_sanitize_user_settings( $input, $output );

	// 友情链接
	echo_sanitize_links_settings( $input, $output );

	// 前台发文章
	echo_sanitize_front_post_settings( $input, $output );
	echo_sanitize_link_go_settings( $input, $output );

	// 阅读互动
	if ( function_exists( 'echo_sanitize_eng_settings' ) ) {
		echo_sanitize_eng_settings( $input, $output );
	}
	if ( function_exists( 'echo_sanitize_emoji_settings' ) ) {
		echo_sanitize_emoji_settings( $input, $output );
	}
	if ( function_exists( 'echo_sanitize_rel_settings' ) ) {
		echo_sanitize_rel_settings( $input, $output );
	}
	// 社区互动增强
	if ( function_exists( 'echo_sanitize_cl_settings' ) ) {
		echo_sanitize_cl_settings( $input, $output );
	}
	if ( function_exists( 'echo_sanitize_sh_settings' ) ) {
		echo_sanitize_sh_settings( $input, $output );
	}
	if ( function_exists( 'echo_sanitize_ci_settings' ) ) {
		echo_sanitize_ci_settings( $input, $output );
	}
	if ( function_exists( 'echo_sanitize_se_settings' ) ) {
		echo_sanitize_se_settings( $input, $output );
	}

	return $output;
}

/**
 * 设置页 HTML
 *
 * @return void
 */
function echo_settings_page_html() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$sections = isset( $GLOBALS['wp_settings_sections']['echo-settings'] )
		? $GLOBALS['wp_settings_sections']['echo-settings']
		: array();

	// 展示顺序（未列出的按注册顺序排在后面）
	$nav_order = array_keys( echo_settings_sections_map() );
	$ordered = array();
	foreach ( $nav_order as $section_id ) {
		if ( isset( $sections[ $section_id ] ) ) {
			$ordered[ $section_id ] = $sections[ $section_id ];
		}
	}
	foreach ( $sections as $section_id => $section ) {
		if ( ! isset( $ordered[ $section_id ] ) ) {
			$ordered[ $section_id ] = $section;
		}
	}

	$section_ids = array_keys( $ordered );
	$first_id    = ! empty( $section_ids ) ? $section_ids[0] : '';

	// 从左侧菜单子项进入时（?panel=xxx）直接激活对应分类
	$requested = isset( $_GET['panel'] ) ? sanitize_key( wp_unslash( $_GET['panel'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$active_id = ( $requested && in_array( $requested, $section_ids, true ) ) ? $requested : $first_id;
	?>
	<div class="wrap echo-settings-wrap">
		<h1 class="echo-settings-title"><?php esc_html_e( 'Echo 主题设置', 'echo' ); ?></h1>
		<p class="echo-settings-intro"><?php esc_html_e( '自定义站点外观与显示选项。', 'echo' ); ?></p>

		<form method="post" action="options.php">
			<?php settings_fields( 'echo_settings_group' ); ?>

			<div class="echo-settings-shell" data-current="<?php echo esc_attr( $active_id ); ?>">
				<nav class="echo-settings-nav" aria-label="<?php esc_attr_e( '设置分类', 'echo' ); ?>">
					<?php
					// 按功能域分组：建立 section_id => group_key 映射，未分组归入 other。
					$groups      = function_exists( 'echo_settings_groups' ) ? echo_settings_groups() : array();
					$section_map = array();
					foreach ( $groups as $group_key => $group ) {
						if ( empty( $group['sections'] ) || ! is_array( $group['sections'] ) ) {
							continue;
						}
						foreach ( $group['sections'] as $sid ) {
							$section_map[ $sid ] = $group_key;
						}
					}

					$grouped = array();
					foreach ( $ordered as $section_id => $section ) {
						$group_key             = isset( $section_map[ $section_id ] ) ? $section_map[ $section_id ] : 'other';
						$grouped[ $group_key ][] = array( $section_id, $section );
					}

					// 未分组分类兜底组
					if ( ! empty( $grouped['other'] ) ) {
						$groups['other'] = array(
							'label' => __( '其他', 'echo' ),
							'icon'  => 'system',
						);
					}

					foreach ( $groups as $group_key => $group ) :
						if ( empty( $grouped[ $group_key ] ) ) {
							continue;
						}
						$group_has_active = false;
						foreach ( $grouped[ $group_key ] as $pair ) {
							if ( $pair[0] === $active_id ) {
								$group_has_active = true;
								break;
							}
						}
						?>
						<div class="echo-nav-group<?php echo $group_has_active ? ' has-active' : ''; ?>" data-group="<?php echo esc_attr( $group_key ); ?>">
							<button type="button" class="echo-nav-group__head" aria-expanded="true">
								<span class="echo-nav-group__icon">
									<?php if ( function_exists( 'echo_settings_group_icon' ) ) { echo echo_settings_group_icon( isset( $group['icon'] ) ? $group['icon'] : '' ); } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</span>
								<span class="echo-nav-group__label"><?php echo esc_html( isset( $group['label'] ) ? $group['label'] : $group_key ); ?></span>
								<svg class="echo-nav-group__chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"></polyline></svg>
							</button>
							<div class="echo-nav-group__items">
								<?php foreach ( $grouped[ $group_key ] as $pair ) : ?>
									<?php
									$section_id = $pair[0];
									$section    = $pair[1];
									$active     = ( $section_id === $active_id ) ? ' is-active' : '';
									$label      = ! empty( $section['title'] ) ? $section['title'] : $section_id;
									?>
									<button type="button"
										class="echo-settings-nav__item<?php echo esc_attr( $active ); ?>"
										data-target="<?php echo esc_attr( $section_id ); ?>">
										<?php if ( function_exists( 'echo_settings_icon' ) ) : ?>
											<span class="echo-settings-nav__icon"><?php echo echo_settings_icon( $section_id ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
										<?php endif; ?>
										<span class="echo-settings-nav__text"><?php echo esc_html( $label ); ?></span>
									</button>
								<?php endforeach; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</nav>

				<div class="echo-settings-panels">
					<?php
					$index = 0;
					foreach ( $ordered as $section_id => $section ) :
						$active = ( $section_id === $active_id ) ? ' is-active' : '';
						?>
						<section class="echo-settings-panel<?php echo esc_attr( $active ); ?>"
							id="echo-panel-<?php echo esc_attr( $section_id ); ?>"
							data-panel="<?php echo esc_attr( $section_id ); ?>">
							<?php
							if ( ! empty( $section['title'] ) ) {
								$icon_html = function_exists( 'echo_settings_icon' ) ? echo_settings_icon( $section_id ) : '';
								printf(
									'<h2 class="echo-settings-panel__title">%s<span>%s</span></h2>',
									$icon_html, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
									esc_html( $section['title'] )
								);
							}
							if ( ! empty( $section['callback'] ) ) {
								call_user_func( $section['callback'], $section );
							}
							if ( ! empty( $GLOBALS['wp_settings_fields']['echo-settings'][ $section_id ] ) ) {
								echo '<table class="form-table" role="presentation"><tbody>';
								do_settings_fields( 'echo-settings', $section_id );
								echo '</tbody></table>';
							}
							?>
						</section>
						<?php
						++$index;
					endforeach;
					?>
				</div>
			</div>

			<div class="echo-settings-actions">
				<?php submit_button( __( '保存设置', 'echo' ), 'primary', 'submit', false ); ?>
				<span class="echo-settings-actions__hint"><?php esc_html_e( '修改后记得保存。', 'echo' ); ?></span>
			</div>
		</form>

		<?php echo_render_category_manager(); ?>
		<?php echo_render_links_manager(); ?>
		<?php echo_render_post_manager(); ?>
		<?php echo_render_backup_manager(); ?>

		<!-- 即时保存用的 AJAX 数据（兜底，避免 localize 失效） -->
		<div id="echo-ajax-data" style="display:none;"
			data-ajax-url="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>"
			data-nonce="<?php echo esc_attr( wp_create_nonce( 'echo_settings_nonce' ) ); ?>"></div>

		<?php echo_permalink_admin_script(); ?>
	</div>
	<?php
}

/* ============================================================
 * 分类管理（独立于 options.php 主表单，走 AJAX）
 * ============================================================ */

/**
 * 取全部文章分类（含空分类）
 *
 * @return array
 */
function echo_get_all_categories() {
	return get_categories(
		array(
			'taxonomy'   => 'category',
			'hide_empty' => false,
			'orderby'    => 'name',
			'order'      => 'ASC',
		)
	);
}

/**
 * 生成父级分类下拉选项
 *
 * @param int $selected   当前选中项。
 * @param int $exclude_id 需要排除的分类 ID（编辑时排除自身）。
 * @return string
 */
function echo_render_parent_options( $selected = 0, $exclude_id = 0 ) {
	$html = '<option value="0">' . esc_html__( '— 无父级 —', 'echo' ) . '</option>';

	foreach ( echo_get_all_categories() as $cat ) {
		if ( (int) $cat->term_id === (int) $exclude_id ) {
			continue;
		}

		$html .= sprintf(
			'<option value="%1$s" %3$s>%2$s</option>',
			esc_attr( $cat->term_id ),
			esc_html( $cat->name ),
			selected( (int) $selected, (int) $cat->term_id, false )
		);
	}

	return $html;
}

/**
 * 生成分类表格的全部行（主行 + 隐藏的编辑行）
 *
 * @return string
 */
function echo_render_category_rows() {
	$categories   = echo_get_all_categories();
	$default_cat  = absint( get_option( 'default_category' ) );

	ob_start();

	if ( empty( $categories ) ) {
		echo '<tr class="echo-cat-empty"><td colspan="4">' . esc_html__( '暂无分类，请在上方添加。', 'echo' ) . '</td></tr>';
	}

	foreach ( $categories as $cat ) {
		$id         = (int) $cat->term_id;
		$is_default = ( $id === $default_cat );
		?>
		<tr class="echo-cat-row" data-id="<?php echo esc_attr( $id ); ?>">
			<td class="echo-cat-name">
				<?php echo esc_html( $cat->name ); ?>
				<?php if ( $is_default ) : ?>
					<span class="echo-cat-default"><?php esc_html_e( '默认', 'echo' ); ?></span>
				<?php endif; ?>
			</td>
			<td><code><?php echo esc_html( $cat->slug ); ?></code></td>
			<td><?php echo esc_html( absint( $cat->count ) ); ?></td>
			<td class="echo-cat-actions">
				<button type="button" class="button button-small echo-cat-edit"><?php esc_html_e( '编辑', 'echo' ); ?></button>
				<?php if ( ! $is_default ) : ?>
					<button type="button" class="button button-small echo-cat-set-default"><?php esc_html_e( '设为默认', 'echo' ); ?></button>
					<button type="button" class="button button-small echo-cat-del"><?php esc_html_e( '删除', 'echo' ); ?></button>
				<?php endif; ?>
			</td>
		</tr>
		<tr class="echo-cat-edit-row" data-id="<?php echo esc_attr( $id ); ?>" style="display:none;">
			<td colspan="4">
				<div class="echo-cat-edit-form">
					<label>
						<span><?php esc_html_e( '名称', 'echo' ); ?></span>
						<input type="text" class="echo-cat-f-name regular-text" value="<?php echo esc_attr( $cat->name ); ?>" />
					</label>
					<label>
						<span><?php esc_html_e( 'Slug', 'echo' ); ?></span>
						<input type="text" class="echo-cat-f-slug regular-text" value="<?php echo esc_attr( $cat->slug ); ?>" />
					</label>
					<label>
						<span><?php esc_html_e( '父级', 'echo' ); ?></span>
						<select class="echo-cat-f-parent"><?php echo echo_render_parent_options( $cat->parent, $id ); // phpcs:ignore WordPress.Security.EscapeOutput ?></select>
					</label>
					<label>
						<span><?php esc_html_e( '描述', 'echo' ); ?></span>
						<textarea class="echo-cat-f-desc large-text" rows="2"><?php echo esc_textarea( $cat->description ); ?></textarea>
					</label>
					<div class="echo-cat-edit-actions">
						<button type="button" class="button button-primary echo-cat-save"><?php esc_html_e( '保存修改', 'echo' ); ?></button>
						<button type="button" class="button echo-cat-cancel"><?php esc_html_e( '取消', 'echo' ); ?></button>
					</div>
				</div>
			</td>
		</tr>
		<?php
	}

	return ob_get_clean();
}

/**
 * 渲染分类管理区块
 *
 * @return void
 */
function echo_render_category_manager() {
	if ( ! current_user_can( 'manage_categories' ) ) {
		return;
	}
	?>
	<div id="echo-cat-manager" class="echo-cat-manager">
		<h2><?php esc_html_e( '分类管理', 'echo' ); ?></h2>
		<p class="description"><?php esc_html_e( '等同于后台「文章 → 分类」，此处可直接新增、编辑、删除分类，操作即时生效。', 'echo' ); ?></p>

		<form class="echo-cat-add-form">
			<div class="echo-cat-add-grid">
				<label>
					<span><?php esc_html_e( '名称', 'echo' ); ?></span>
					<input type="text" class="echo-cat-add-name regular-text" required placeholder="<?php esc_attr_e( '新分类名称', 'echo' ); ?>" />
				</label>
				<label>
					<span><?php esc_html_e( 'Slug', 'echo' ); ?></span>
					<input type="text" class="echo-cat-add-slug regular-text" placeholder="<?php esc_attr_e( '留空自动生成', 'echo' ); ?>" />
				</label>
				<label>
					<span><?php esc_html_e( '父级', 'echo' ); ?></span>
					<select class="echo-cat-add-parent"><?php echo echo_render_parent_options( 0, 0 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></select>
				</label>
				<label>
					<span><?php esc_html_e( '描述', 'echo' ); ?></span>
					<input type="text" class="echo-cat-add-desc regular-text" placeholder="<?php esc_attr_e( '可选', 'echo' ); ?>" />
				</label>
			</div>
			<p><button type="submit" class="button button-primary"><?php esc_html_e( '添加分类', 'echo' ); ?></button></p>
		</form>

		<table class="widefat striped echo-cat-list">
			<thead>
				<tr>
					<th><?php esc_html_e( '名称', 'echo' ); ?></th>
					<th><?php esc_html_e( 'Slug', 'echo' ); ?></th>
					<th><?php esc_html_e( '文章数', 'echo' ); ?></th>
					<th><?php esc_html_e( '操作', 'echo' ); ?></th>
				</tr>
			</thead>
			<tbody id="echo-cat-rows"><?php echo echo_render_category_rows(); // phpcs:ignore WordPress.Security.EscapeOutput ?></tbody>
		</table>

		<p class="description echo-cat-note">
			<?php esc_html_e( '删除分类不会删除文章，该分类下的文章会移动到默认分类。默认分类不可删除。', 'echo' ); ?>
		</p>
	</div>
	<?php
}

/**
 * AJAX：新增 / 编辑 / 删除 / 设为默认分类
 *
 * @return void
 */
function echo_ajax_manage_category() {
	if ( ! current_user_can( 'manage_categories' ) ) {
		wp_send_json_error( array( 'message' => __( '无权限', 'echo' ) ), 403 );
	}

	$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'echo_settings_nonce' ) ) {
		wp_send_json_error( array( 'message' => __( '安全校验失败，请刷新页面后重试', 'echo' ) ), 403 );
	}

	$op = isset( $_POST['op'] ) ? sanitize_key( wp_unslash( $_POST['op'] ) ) : '';
	$id = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0;

	$respond = function ( $message ) {
		wp_send_json_success(
			array(
				'message' => $message,
				'rows'    => echo_render_category_rows(),
				'options' => echo_render_parent_options( 0, 0 ),
			)
		);
	};

	// 删除
	if ( 'delete' === $op ) {
		if ( ! $id ) {
			wp_send_json_error( array( 'message' => __( '缺少分类 ID', 'echo' ) ), 400 );
		}
		if ( $id === absint( get_option( 'default_category' ) ) ) {
			wp_send_json_error( array( 'message' => __( '默认分类不能删除', 'echo' ) ), 400 );
		}
		$result = wp_delete_term( $id, 'category' );
		if ( is_wp_error( $result ) ) {
			wp_send_json_error( array( 'message' => $result->get_error_message() ), 400 );
		}
		$respond( __( '分类已删除', 'echo' ) );
	}

	// 设为默认
	if ( 'set_default' === $op ) {
		if ( ! $id || ! term_exists( $id, 'category' ) ) {
			wp_send_json_error( array( 'message' => __( '分类不存在', 'echo' ) ), 400 );
		}
		update_option( 'default_category', $id );
		$respond( __( '已设为默认分类', 'echo' ) );
	}

	// 新增 / 编辑
	$name   = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$slug   = isset( $_POST['slug'] ) ? sanitize_title( wp_unslash( $_POST['slug'] ) ) : '';
	$parent = isset( $_POST['parent'] ) ? absint( $_POST['parent'] ) : 0;
	$desc   = isset( $_POST['description'] ) ? sanitize_textarea_field( wp_unslash( $_POST['description'] ) ) : '';

	if ( '' === $name ) {
		wp_send_json_error( array( 'message' => __( '分类名称不能为空', 'echo' ) ), 400 );
	}

	$args = array(
		'name'        => $name,
		'parent'      => $parent,
		'description' => $desc,
	);
	if ( '' !== $slug ) {
		$args['slug'] = $slug;
	}

	if ( 'create' === $op ) {
		$result = wp_insert_term( $name, 'category', $args );
		if ( is_wp_error( $result ) ) {
			wp_send_json_error( array( 'message' => $result->get_error_message() ), 400 );
		}
		$respond( __( '分类已创建', 'echo' ) );
	}

	if ( 'update' === $op ) {
		if ( ! $id ) {
			wp_send_json_error( array( 'message' => __( '缺少分类 ID', 'echo' ) ), 400 );
		}
		// 防止把父级设为自己
		if ( $parent === $id ) {
			$args['parent'] = 0;
		}
		$result = wp_update_term( $id, 'category', $args );
		if ( is_wp_error( $result ) ) {
			wp_send_json_error( array( 'message' => $result->get_error_message() ), 400 );
		}
		$respond( __( '分类已更新', 'echo' ) );
	}

	wp_send_json_error( array( 'message' => __( '未知操作', 'echo' ) ), 400 );
}
add_action( 'wp_ajax_echo_manage_category', 'echo_ajax_manage_category' );

/* ============================================================
 * 固定链接
 * ============================================================ */

/**
 * 「固定链接」分组说明
 *
 * @return void
 */
function echo_section_permalink_desc() {
	$current = get_option( 'permalink_structure' );
	$has_index = ( is_string( $current ) && 0 === stripos( $current, '/index.php' ) );

	echo '<p class="description" style="margin:0 0 10px;">';
	esc_html_e( '文章地址由 WordPress 的固定链接结构决定。带 /index.php/ 前缀说明服务器尚未启用 URL 重写，请先按下方配置服务器。', 'echo' );
	echo '</p>';

	if ( $has_index ) {
		echo '<div class="notice notice-warning inline" style="margin:0 0 10px;"><p>';
		esc_html_e( '检测到当前结构包含 /index.php，需配置服务器重写规则后才能彻底去掉。', 'echo' );
		echo '</p></div>';
	}
}

/**
 * 清洗固定链接结构
 *
 * @param string $raw 原始结构。
 * @return string
 */
function echo_sanitize_permalink_structure( $raw ) {
	$structure = trim( (string) $raw );

	// 去掉 index.php 前缀
	$structure = preg_replace( '#^/?index\.php/?#i', '/', $structure );
	$structure = '/' . ltrim( $structure, '/' );

	// 允许的结构标签
	$tags = array( '%post_id%', '%postname%', '%year%', '%monthnum%', '%day%', '%category%', '%author%' );
	$rest = str_replace( $tags, '', $structure );

	// 去掉标签后只允许字母数字与 / - _
	if ( preg_match( '#[^a-zA-Z0-9/_\-]#', $rest ) ) {
		return '';
	}

	if ( '/' !== substr( $structure, -1 ) ) {
		$structure .= '/';
	}

	// 至少包含一个可唯一标识文章的标签
	if ( false === strpos( $structure, '%post_id%' ) && false === strpos( $structure, '%postname%' ) ) {
		return '';
	}

	return $structure;
}

/**
 * 链接结构字段
 *
 * @param array $args 字段参数。
 * @return void
 */
function echo_field_permalink_structure( $args ) {
	$current = (string) get_option( 'permalink_structure' );
	$home    = untrailingslashit( home_url() );

	$presets = array(
		'/archives/%post_id%'                  => array( __( '文章 ID（推荐中文站）', 'echo' ), '/archives/123' ),
		'/%postname%'                          => array( __( '文章名', 'echo' ), '/a-random-welcome-api' ),
		'/%year%/%monthnum%/%day%/%post_id%'   => array( __( '日期 + ID', 'echo' ), '/2026/10/16/123' ),
		'/%post_id%'                           => array( __( '纯 ID', 'echo' ), '/123' ),
	);

	// 自定义结构：不在预设里时作为当前值
	$is_custom = ( '' !== $current && ! isset( $presets[ $current ] ) );
	?>
	<p style="margin:0 0 12px;">
		<?php esc_html_e( '当前结构：', 'echo' ); ?>
		<code style="padding:2px 6px;background:#f0f0f1;border-radius:2px;"><?php echo esc_html( $current ? $current : __( '（朴素）', 'echo' ) ); ?></code>
	</p>

	<fieldset class="echo-permalink-choices">
		<?php foreach ( $presets as $struct => $info ) : ?>
			<label>
				<input type="radio" name="echo_settings[permalink_structure]" value="<?php echo esc_attr( $struct ); ?>"
					<?php checked( $current, $struct ); ?> />
				<strong><?php echo esc_html( $info[0] ); ?></strong>
				<code><?php echo esc_html( $home . $info[1] ); ?></code>
			</label>
		<?php endforeach; ?>

		<?php
		$custom_value = $is_custom ? $current : '/archives/%post_id%';
		?>
		<label>
			<input type="radio" class="echo-permalink-custom-radio" name="echo_settings[permalink_structure]"
				value="<?php echo esc_attr( $custom_value ); ?>" <?php checked( $is_custom, true ); ?> />
			<strong><?php esc_html_e( '自定义', 'echo' ); ?></strong>
			<input type="text" class="echo-permalink-custom regular-text" style="width:260px;"
				placeholder="/archives/%post_id%"
				value="<?php echo esc_attr( $is_custom ? $current : '' ); ?>" />
		</label>
	</fieldset>

	<p class="description">
		<?php esc_html_e( '可用标签：%post_id% %postname% %year% %monthnum% %day% %category% %author%。修改后旧链接会失效，建议配置 301 重定向。', 'echo' ); ?>
	</p>
	<?php
}

/**
 * 服务器重写配置字段
 *
 * @param array $args 字段参数。
 * @return void
 */
/**
 * 云湖回调地址（只读展示，供复制到开放平台登记）。
 *
 * @param array $args 字段参数。
 * @return void
 */
function echo_field_yh_callback( $args ) {
	$url = home_url( 'index.php/wp-json/echo-yunhu/callback/' );
	printf(
		'<p class="description" style="margin:0 0 6px;">%s</p><code class="echo-yh-callback" style="display:inline-block;padding:6px 10px;background:var(--echo-bg-alt,#f6f7f9);border:1px solid var(--echo-border,#e5e7eb);border-radius:6px;word-break:break-all;font-size:12px;">%s</code>',
		esc_html__( '请在云湖应用后台登记此地址（协议 / 域名 / 路径 / 斜杠需完全一致）：', 'echo' ),
		esc_html( $url )
	);
}

function echo_field_rewrite_help( $args ) {
	$software = isset( $_SERVER['SERVER_SOFTWARE'] ) ? sanitize_text_field( wp_unslash( $_SERVER['SERVER_SOFTWARE'] ) ) : '';
	$is_nginx = ( false !== stripos( $software, 'nginx' ) );

	if ( $is_nginx ) {
		$title = __( 'Nginx（在 server 块中添加）', 'echo' );
		$code  = "location / {\n    try_files \$uri \$uri/ /index.php?\$args;\n}";
	} else {
		$title = __( 'Apache（网站根目录 .htaccess）', 'echo' );
		$code  = "# BEGIN WordPress\n<IfModule mod_rewrite.c>\nRewriteEngine On\nRewriteBase /\nRewriteRule ^index\\.php\$ - [L]\nRewriteCond %{REQUEST_FILENAME} !-f\nRewriteCond %{REQUEST_FILENAME} !-d\nRewriteRule . /index.php [L]\n</IfModule>\n# END WordPress";
	}
	?>
	<p class="description" style="margin:0 0 6px;">
		<?php echo esc_html( $title ); ?>
		<?php if ( '' !== $software ) : ?>
			· <?php echo esc_html( sprintf( __( '检测到：%s', 'echo' ), $software ) ); ?>
		<?php endif; ?>
	</p>
	<textarea readonly rows="9" class="large-text echo-rewrite-code" style="font-family:monospace;font-size:12px;"><?php echo esc_textarea( $code ); ?></textarea>
	<p class="description">
		<?php esc_html_e( '配置好服务器后，回到本页选择不带 index.php 的结构并保存即可。', 'echo' ); ?>
	</p>
	<?php
}

/**
 * 自定义结构选中时，把输入值同步到单选按钮
 *
 * @return void
 */
function echo_permalink_admin_script() {
	?>
	<script>
	(function () {
		var custom = document.querySelector('.echo-permalink-custom');
		var radio = document.querySelector('.echo-permalink-custom-radio');
		if (!custom || !radio) { return; }
		var fallback = radio.value;
		custom.addEventListener('focus', function () { radio.checked = true; });
		custom.addEventListener('input', function () {
			radio.value = custom.value || fallback;
			radio.checked = true;
		});
	})();
	</script>
	<?php
}

/**
 * 界面风格字段（可视化选择）
 *
 * @param array $args 字段参数。
 * @return void
 */
function echo_field_ui_style( $args ) {
	$value = echo_get_setting( 'ui_style', 'classic' );
	?>
	<div class="echo-style-choices">
		<label class="echo-style-choice">
			<input type="radio" name="echo_settings[ui_style]" value="classic" <?php checked( $value, 'classic' ); ?> />
			<span class="echo-style-choice__box echo-style-choice__box--classic">
				<span class="echo-style-mock">
					<span class="echo-style-mock__bar"></span>
					<span class="echo-style-mock__card"></span>
					<span class="echo-style-mock__card"></span>
				</span>
				<span class="echo-style-choice__label"><?php esc_html_e( '经典', 'echo' ); ?></span>
				<span class="echo-style-choice__sub"><?php esc_html_e( '细边框 · 紧凑', 'echo' ); ?></span>
			</span>
		</label>

		<label class="echo-style-choice">
			<input type="radio" name="echo_settings[ui_style]" value="miuix" <?php checked( $value, 'miuix' ); ?> />
			<span class="echo-style-choice__box echo-style-choice__box--miuix">
				<span class="echo-style-mock">
					<span class="echo-style-mock__bar"></span>
					<span class="echo-style-mock__card"></span>
					<span class="echo-style-mock__card"></span>
				</span>
				<span class="echo-style-choice__label"><?php esc_html_e( 'Miuix', 'echo' ); ?></span>
				<span class="echo-style-choice__sub"><?php esc_html_e( 'HyperOS · 大圆角', 'echo' ); ?></span>
			</span>
		</label>

		<label class="echo-style-choice">
			<input type="radio" name="echo_settings[ui_style]" value="md3" <?php checked( $value, 'md3' ); ?> />
			<span class="echo-style-choice__box echo-style-choice__box--md3">
				<span class="echo-style-mock">
					<span class="echo-style-mock__bar"></span>
					<span class="echo-style-mock__card"></span>
					<span class="echo-style-mock__card"></span>
				</span>
				<span class="echo-style-choice__label"><?php esc_html_e( 'Material 3', 'echo' ); ?></span>
				<span class="echo-style-choice__sub"><?php esc_html_e( 'Material You · 动态色彩', 'echo' ); ?></span>
			</span>
		</label>
	</div>
	<?php
	if ( ! empty( $args['desc'] ) ) {
		printf( '<p class="description">%s</p>', esc_html( $args['desc'] ) );
	}
}

/**
 * Logo 上传字段（使用 WordPress 媒体库）
 *
 * @param array $args 字段参数。
 * @return void
 */
function echo_field_logo( $args ) {
	$logo_id = absint( echo_get_setting( 'custom_logo', get_theme_mod( 'custom_logo', 0 ) ) );
	$preview = $logo_id ? wp_get_attachment_image( $logo_id, 'medium', false, array( 'class' => 'echo-logo-preview' ) ) : '';
	?>
	<div class="echo-logo-field">
		<div class="echo-logo-preview-wrap">
			<?php
			if ( '' !== $preview ) {
				echo $preview; // phpcs:ignore WordPress.Security.EscapeOutput
			} else {
				echo '<span class="echo-logo-placeholder">' . esc_html__( '尚未上传 Logo', 'echo' ) . '</span>';
			}
			?>
		</div>
		<input type="hidden" id="echo_custom_logo" name="echo_settings[custom_logo]" value="<?php echo esc_attr( $logo_id ); ?>" />
		<p>
			<button type="button" class="button echo-logo-upload"><?php esc_html_e( '选择 / 上传 Logo', 'echo' ); ?></button>
			<button type="button" class="button button-link-delete echo-logo-remove" <?php echo $logo_id ? '' : 'style="display:none;"'; ?>>
				<?php esc_html_e( '移除', 'echo' ); ?>
			</button>
		</p>
		<?php if ( ! empty( $args['desc'] ) ) : ?>
			<p class="description"><?php echo esc_html( $args['desc'] ); ?></p>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * 站点标题字段
 *
 * @param array $args 字段参数。
 * @return void
 */
function echo_field_site_title( $args ) {
	printf(
		'<input type="text" id="echo_site_title" name="echo_settings[site_title]" value="%s" class="regular-text" />',
		esc_attr( get_bloginfo( 'name' ) )
	);
}

/**
 * 站点副标题字段
 *
 * @param array $args 字段参数。
 * @return void
 */
function echo_field_site_tagline( $args ) {
	printf(
		'<input type="text" id="echo_site_tagline" name="echo_settings[site_tagline]" value="%s" class="regular-text" />',
		esc_attr( get_bloginfo( 'description' ) )
	);
}

/**
 * 渲染文字 Logo 的 HTML（强调前缀用主题色）
 *
 * @return string 已转义的 Logo HTML。
 */
function echo_render_text_logo() {
	$text   = (string) echo_get_setting( 'text_logo', 'EcHo' );
	$accent = (string) echo_get_setting( 'text_logo_accent', 'Ec' );

	if ( '' === $text ) {
		$text = 'EcHo';
	}

	if ( '' !== $accent && 0 === strpos( $text, $accent ) ) {
		$rest  = function_exists( 'mb_substr' ) ? mb_substr( $text, mb_strlen( $accent ) ) : substr( $text, strlen( $accent ) );
		$html  = '<span class="echo-brand__textlogo-accent">' . esc_html( $accent ) . '</span>';
		$html .= esc_html( $rest );
		return $html;
	}

	return esc_html( $text );
}

/**
 * 主题色字段
 *
 * @param array $args 字段参数。
 * @return void
 */
function echo_field_color( $args ) {
	$value = echo_get_setting( 'primary_color', '#2563eb' );

	// 预设配色
	$presets = array(
		'#2563eb' => __( '经典蓝', 'echo' ),
		'#7c3aed' => __( '紫罗兰', 'echo' ),
		'#db2777' => __( '玫瑰红', 'echo' ),
		'#ea580c' => __( '活力橙', 'echo' ),
		'#16a34a' => __( '森林绿', 'echo' ),
		'#0891b2' => __( '青蓝', 'echo' ),
		'#475569' => __( '石墨灰', 'echo' ),
		'#111827' => __( '墨黑', 'echo' ),
	);
	?>
	<div class="echo-color-presets">
		<?php foreach ( $presets as $hex => $name ) : ?>
			<button type="button"
				class="echo-color-preset <?php echo ( strtolower( $value ) === strtolower( $hex ) ) ? 'is-active' : ''; ?>"
				data-color="<?php echo esc_attr( $hex ); ?>"
				style="background:<?php echo esc_attr( $hex ); ?>"
				title="<?php echo esc_attr( $name ); ?>"
				aria-label="<?php echo esc_attr( $name ); ?>"></button>
		<?php endforeach; ?>
	</div>
	<?php
	printf(
		'<input type="text" id="echo_primary_color" name="echo_settings[primary_color]" value="%s" class="echo-color-field" data-default-color="#2563eb" />',
		esc_attr( $value )
	);

	if ( ! empty( $args['desc'] ) ) {
		printf( '<p class="description">%s</p>', esc_html( $args['desc'] ) );
	}
}

/**
 * 侧边栏位置字段
 *
 * @param array $args 字段参数。
 * @return void
 */
function echo_field_sidebar_position( $args ) {
	$value = echo_get_setting( 'sidebar_position', 'right' );
	?>
	<div class="echo-layout-choices">
		<label class="echo-layout-choice">
			<input type="radio" name="echo_settings[sidebar_position]" value="right" <?php checked( $value, 'right' ); ?> />
			<span class="echo-layout-choice__box">
				<span class="echo-layout-preview">
					<span class="echo-layout-preview__main"></span>
					<span class="echo-layout-preview__side"></span>
				</span>
				<span class="echo-layout-choice__label"><?php esc_html_e( '侧边栏在右', 'echo' ); ?></span>
			</span>
		</label>

		<label class="echo-layout-choice">
			<input type="radio" name="echo_settings[sidebar_position]" value="left" <?php checked( $value, 'left' ); ?> />
			<span class="echo-layout-choice__box">
				<span class="echo-layout-preview">
					<span class="echo-layout-preview__side"></span>
					<span class="echo-layout-preview__main"></span>
				</span>
				<span class="echo-layout-choice__label"><?php esc_html_e( '侧边栏在左', 'echo' ); ?></span>
			</span>
		</label>
	</div>
	<?php
}

/**
 * 内容宽度字段
 *
 * @param array $args 字段参数。
 * @return void
 */
function echo_field_content_width( $args ) {
	$value = absint( echo_get_setting( 'content_width', 1180 ) );
	?>
	<div class="echo-width-control">
		<input type="range" id="echo_content_width_range" min="800" max="1600" step="20" value="<?php echo esc_attr( $value ); ?>" />
		<span class="echo-width-value">
			<span id="echo_content_width_display"><?php echo esc_html( $value ); ?></span> px
		</span>
		<input type="hidden" id="echo_content_width" name="echo_settings[content_width]" value="<?php echo esc_attr( $value ); ?>" />
	</div>
	<?php
	if ( ! empty( $args['desc'] ) ) {
		printf( '<p class="description">%s</p>', esc_html( $args['desc'] ) );
	}
}

/**
 * 页脚文字字段
 *
 * @param array $args 字段参数。
 * @return void
 */
function echo_field_footer_text( $args ) {
	$value = echo_get_setting( 'footer_text', '' );
	printf(
		'<textarea id="echo_footer_text" name="echo_settings[footer_text]" rows="3" class="large-text">%s</textarea>',
		esc_textarea( $value )
	);

	if ( ! empty( $args['desc'] ) ) {
		printf( '<p class="description">%s</p>', esc_html( $args['desc'] ) );
	}
}

/**
 * 复选框字段
 *
 * @param array $args 字段参数。
 * @return void
 */
function echo_field_checkbox( $args ) {
	$key     = $args['label_for'];
	$value   = echo_get_setting( $key, false );
	// 默认即时保存；传 'instant' => false 则随「保存设置」按钮一起提交
	$instant = ! isset( $args['instant'] ) || ! empty( $args['instant'] );
	?>
	<label class="echo-switch-label">
		<input type="checkbox" class="echo-switch-input" id="<?php echo esc_attr( $key ); ?>"
			name="echo_settings[<?php echo esc_attr( $key ); ?>]" value="1"
			<?php checked( $value, true ); ?>
			<?php if ( $instant ) : ?>data-instant="1" data-key="<?php echo esc_attr( $key ); ?>"<?php endif; ?> />
		<span class="echo-switch" aria-hidden="true"><span class="echo-switch__knob"></span></span>
		<span class="echo-switch-state"><?php echo $value ? esc_html__( '已开启', 'echo' ) : esc_html__( '已关闭', 'echo' ); ?></span>
	</label>
	<?php
	if ( ! empty( $args['desc'] ) ) {
		printf( '<p class="description">%s</p>', esc_html( $args['desc'] ) );
	}
}

/**
 * 排除分类多选框字段
 *
 * @param array $args 字段参数。
 * @return void
 */
/**
 * 聚合登录平台多选（带平台图标）
 *
 * @param array $args 字段参数。
 * @return void
 */
function echo_field_social_types( $args ) {
	$key     = isset( $args['label_for'] ) ? $args['label_for'] : 'social_types';
	$value   = echo_get_setting( $key, array() );
	$value   = is_array( $value ) ? $value : array();
	$all     = function_exists( 'echo_social_platforms' ) ? echo_social_platforms() : array();
	$base    = get_template_directory_uri() . '/inc/clogin/icon/';
	?>
	<div class="echo-social-types">
		<?php foreach ( $all as $type => $label ) : ?>
			<?php $icon = $base . $type . '.png'; ?>
			<label class="echo-social-type<?php echo in_array( $type, $value, true ) ? ' is-on' : ''; ?>">
				<input type="checkbox" name="echo_settings[<?php echo esc_attr( $key ); ?>][]"
					value="<?php echo esc_attr( $type ); ?>" <?php checked( in_array( $type, $value, true ), true ); ?> />
				<img src="<?php echo esc_url( $icon ); ?>" alt="" />
				<span><?php echo esc_html( $label ); ?></span>
			</label>
		<?php endforeach; ?>
	</div>
	<p class="description"><?php esc_html_e( '勾选要启用的平台。前台只显示这里勾选的按钮。', 'echo' ); ?></p>
	<?php
}

function echo_field_exclude_categories( $args ) {
	$excluded = echo_get_setting( 'exclude_categories', array() );
	$excluded = is_array( $excluded ) ? $excluded : array();

	$categories = get_categories(
		array(
			'hide_empty' => false,
			'orderby'    => 'name',
		)
	);

	if ( empty( $categories ) ) {
		echo '<p class="description">' . esc_html__( '当前站点还没有任何分类，请先在「文章 → 分类」中创建。', 'echo' ) . '</p>';
		return;
	}

	echo '<fieldset class="echo-category-list">';
	foreach ( $categories as $cat ) {
		printf(
			'<label><input type="checkbox" name="echo_settings[exclude_categories][]" value="%1$s" %2$s /><span>%3$s</span></label>',
			esc_attr( $cat->term_id ),
			checked( in_array( (int) $cat->term_id, array_map( 'intval', $excluded ), true ), true, false ),
			esc_html( $cat->name )
		);
	}
	echo '</fieldset>';

	if ( ! empty( $args['desc'] ) ) {
		printf( '<p class="description">%s</p>', esc_html( $args['desc'] ) );
	}
}

/**
 * 在设置页加载 WordPress 取色器（iris）
 *
 * @param string $hook 当前页面 hook。
 * @return void
 */
function echo_settings_enqueue( $hook ) {
	// 仅在本主题设置页加载（兼容不同 hook 名）
	if ( false === strpos( $hook, 'echo-settings' ) ) {
		return;
	}

	wp_enqueue_media(); // 媒体上传器
	wp_enqueue_style( 'wp-color-picker' );
	wp_enqueue_script(
		'echo-settings-js',
		get_template_directory_uri() . '/assets/js/settings.js',
		array( 'wp-color-picker', 'jquery' ),
		ECHO_VERSION,
		true
	);

	// 传递 AJAX 数据给前端脚本
	wp_localize_script(
		'echo-settings-js',
		'echoSettingsData',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'echo_settings_nonce' ),
		)
	);

	// 设置页专用样式
	wp_enqueue_style(
		'echo-admin-settings',
		get_template_directory_uri() . '/assets/css/admin-settings.css',
		array( 'wp-color-picker' ),
		ECHO_VERSION
	);
}
add_action( 'admin_enqueue_scripts', 'echo_settings_enqueue' );

/**
 * 输出前端动态 CSS 变量
 *
 * @return void
 */
function echo_settings_css() {
	$primary_color = echo_get_setting( 'primary_color', '#2563eb' );
	$content_width = absint( echo_get_setting( 'content_width', 1180 ) );
	$ui_style      = echo_get_setting( 'ui_style', 'classic' );

	// 按风格采用默认主题色（用户自定义色不受影响）
	$default_blue = '#2563eb';
	if ( '#2563eb' === strtolower( (string) $primary_color ) ) {
		if ( 'miuix' === $ui_style ) {
			$primary_color = '#3482ff';
		} elseif ( 'md3' === $ui_style ) {
			$primary_color = '#6750a4';
		}
	}

	$primary_hover = echo_darken_hex( $primary_color, -18 );

	$css = ':root{';
	$css .= '--echo-primary:' . sanitize_hex_color( $primary_color ) . ';';
	$css .= '--echo-primary-hover:' . sanitize_hex_color( $primary_hover ) . ';';
	$css .= '--echo-content-width:' . $content_width . 'px;';
	$css .= '}';

	if ( 'left' === echo_get_setting( 'sidebar_position', 'right' ) ) {
		$css .= '.echo-layout{grid-template-columns:320px minmax(0,1fr);}';
		$css .= '.echo-sidebar{order:1;}';
		$css .= '.echo-content{order:2;}';
	}

	// 正文字号 / 行高 / 宽度、微调开关与自定义 CSS
	$css .= echo_extra_css();

	// 登录 / 注册页的自定义 CSS
	$css .= echo_auth_css();

	// 用户主页的自定义 CSS
	$css .= echo_user_css();

	wp_register_style( 'echo-settings-inline', false, array( 'echo-style' ), ECHO_VERSION );
	wp_enqueue_style( 'echo-settings-inline' );
	wp_add_inline_style( 'echo-settings-inline', $css );
}
add_action( 'wp_enqueue_scripts', 'echo_settings_css', 20 );

/**
 * 加载 Miuix 风格样式（仅在选用 miuix 时加载）
 *
 * @return void
 */
function echo_enqueue_style_layer() {
	$ui_style = echo_get_setting( 'ui_style', 'classic' );

	if ( 'miuix' === $ui_style ) {
		wp_enqueue_style(
			'echo-miuix',
			get_template_directory_uri() . '/assets/css/miuix.css',
			array( 'echo-style' ),
			ECHO_VERSION
		);
	} elseif ( 'md3' === $ui_style ) {
		wp_enqueue_style(
			'echo-md3',
			get_template_directory_uri() . '/assets/css/md3.css',
			array( 'echo-style' ),
			ECHO_VERSION
		);
	}
}
add_action( 'wp_enqueue_scripts', 'echo_enqueue_style_layer', 25 );

/**
 * 为 body 添加风格 class
 *
 * @param array $classes 已有 class。
 * @return array
 */
function echo_style_body_class( $classes ) {
	$ui_style = echo_get_setting( 'ui_style', 'classic' );
	if ( 'miuix' === $ui_style ) {
		$classes[] = 'echo-style-miuix';
	} elseif ( 'md3' === $ui_style ) {
		$classes[] = 'echo-style-md3';
	}
	return echo_extra_body_class( $classes );
}
add_filter( 'body_class', 'echo_style_body_class' );

/**
 * 固定链接变更后刷新重写规则
 *
 * sanitize 回调里先打标记，等重定向回后台页时再 flush，避免时机过早。
 *
 * @return void
 */
function echo_maybe_flush_rewrite() {
	if ( ! get_transient( 'echo_flush_rewrite' ) ) {
		return;
	}

	delete_transient( 'echo_flush_rewrite' );
	flush_rewrite_rules();
}
add_action( 'admin_init', 'echo_maybe_flush_rewrite', 999 );

/**
 * 新文章：中文 slug 自动改用文章 ID
 *
 * 仅处理含非 ASCII 字符的 slug，用户手动指定的英文 slug 保持不变。
 *
 * @param string $slug        原 slug。
 * @param int    $post_ID     文章 ID。
 * @param string $post_status 状态。
 * @param string $post_type   类型。
 * @return string
 */
function echo_ascii_post_slug( $slug, $post_ID, $post_status, $post_type ) {
	if ( 'post' !== $post_type || ! echo_get_setting( 'ascii_slug', false ) ) {
		return $slug;
	}

	if ( '' !== $slug && preg_match( '/[^\x20-\x7E]/', $slug ) ) {
		return (string) absint( $post_ID );
	}

	return $slug;
}
add_filter( 'wp_unique_post_slug', 'echo_ascii_post_slug', 10, 4 );

/**
 * 首页排除指定分类
 *
 * @param WP_Query $query 主查询对象。
 * @return void
 */
function echo_exclude_categories_from_home( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	// 仅首页（博客文章列表）生效
	if ( ! $query->is_home() ) {
		return;
	}

	$excluded = echo_get_setting( 'exclude_categories', array() );
	$excluded = is_array( $excluded ) ? array_filter( array_map( 'absint', $excluded ) ) : array();

	if ( empty( $excluded ) ) {
		return;
	}

	$query->set( 'category__not_in', $excluded );
}
add_action( 'pre_get_posts', 'echo_exclude_categories_from_home' );

/**
 * 隐藏前台管理员工具栏（Admin Bar）
 *
 * 仅在启用设置时隐藏前台的黑条；后台不受影响。
 *
 * @param bool $show 是否显示。
 * @return bool
 */
function echo_hide_admin_bar( $show ) {
	if ( is_admin() ) {
		return $show;
	}

	if ( echo_get_setting( 'hide_admin_bar', false ) ) {
		return false;
	}

	return $show;
}
add_filter( 'show_admin_bar', 'echo_hide_admin_bar' );

/**
 * AJAX：即时保存单个设置项（用于开关等即时生效字段）
 *
 * @return void
 */
function echo_ajax_save_setting() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'message' => __( '无权限', 'echo' ) ), 403 );
	}

	// 手动校验 nonce，失败时返回 JSON 而非 die(-1)，避免前端解析出错
	$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'echo_settings_nonce' ) ) {
		wp_send_json_error( array( 'message' => __( '安全校验失败，请刷新页面后重试', 'echo' ) ), 403 );
	}

	$key = isset( $_POST['key'] ) ? sanitize_key( wp_unslash( $_POST['key'] ) ) : '';
	$val = isset( $_POST['value'] ) ? wp_unslash( $_POST['value'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized

	// 仅允许白名单内的键，防止任意写入
	$allowed = array( 'hide_admin_bar', 'footer_credit', 'hide_tagline', 'show_category_badge', 'ascii_slug', 'admin_post_columns', 'primary_color', 'sidebar_position', 'content_width' );

	if ( ! in_array( $key, $allowed, true ) ) {
		wp_send_json_error( array( 'message' => __( '非法的设置项', 'echo' ) ), 400 );
	}

	$settings = echo_get_settings();

	// 按类型清洗
	switch ( $key ) {
		case 'hide_admin_bar':
		case 'footer_credit':
		case 'hide_tagline':
		case 'show_category_badge':
		case 'ascii_slug':
		case 'admin_post_columns':
			$settings[ $key ] = ( '1' === (string) $val || 'true' === (string) $val || true === $val );
			break;

		case 'primary_color':
			$clean = sanitize_hex_color( $val );
			if ( '' !== $clean ) {
				$settings[ $key ] = $clean;
			}
			break;

		case 'sidebar_position':
			$settings[ $key ] = ( 'left' === $val ) ? 'left' : 'right';
			break;

		case 'content_width':
			$settings[ $key ] = max( 800, min( 1600, absint( $val ) ) );
			break;
	}

	update_option( ECHO_OPTION, $settings );

	wp_send_json_success(
		array(
			'message' => __( '已保存', 'echo' ),
			'key'     => $key,
			'value'   => $settings[ $key ],
		)
	);
}
add_action( 'wp_ajax_echo_save_setting', 'echo_ajax_save_setting' );

/**
 * 调整十六进制颜色亮度（负值加深，正值提亮）
 *
 * @param string $hex   十六进制颜色，如 #2563eb。
 * @param int    $steps -255 ~ 255 的调整量。
 * @return string
 */
function echo_darken_hex( $hex, $steps ) {
	$hex = sanitize_hex_color( $hex );

	if ( '' === $hex ) {
		return '#1d4ed8';
	}

	$hex = ltrim( $hex, '#' );

	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}

	$r = max( 0, min( 255, hexdec( substr( $hex, 0, 2 ) ) + $steps ) );
	$g = max( 0, min( 255, hexdec( substr( $hex, 2, 2 ) ) + $steps ) );
	$b = max( 0, min( 255, hexdec( substr( $hex, 4, 2 ) ) + $steps ) );

	return sprintf( '#%02x%02x%02x', $r, $g, $b );
}
