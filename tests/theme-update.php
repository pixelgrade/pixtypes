<?php
// Run with wp eval-file on a disposable site with PixTypes and Pile active.
defined( 'WP_CLI' ) && WP_CLI || exit;
if ( ! class_exists( 'wpgrade' ) || ! post_type_exists( 'pile_portfolio' ) ) {
	WP_CLI::error( 'Activate Pile and PixTypes first.' );
}

$settings = get_option( 'pixtypes_settings' );
$old = $settings;
$old['wpgrade_theme_version'] = '0.0.1';
$old['enable_portfolio'] = true;
$old['portfolio_change_single_item_slug'] = true;
$old['portfolio_new_single_item_slug'] = 'studio-project';
update_option( 'pixtypes_settings', $old );

try {
	$GLOBALS['pixtypes_plugin']->theme_version_check();
	$current = get_option( 'pixtypes_settings' );
	$slug = $current['themes']['pile']['post_types']['pile_portfolio']['rewrite']['slug'];
	$ok = wpgrade::themeversion() === $current['wpgrade_theme_version'] && 'studio-project' === $slug;
} finally {
	update_option( 'pixtypes_settings', $settings );
}
if ( ! $ok ) {
	WP_CLI::error( 'The theme version or the saved project slug did not survive the refresh.' );
}
WP_CLI::success( 'Theme refresh retained the saved project slug without submitting a settings form.' );
