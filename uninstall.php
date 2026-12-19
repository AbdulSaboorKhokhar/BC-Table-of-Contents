<?php
/**
 * Uninstall Brooklyn Click Table of Contents.
 *
 * Runs only when the plugin is deleted from WordPress, not on
 * deactivation. Removes its settings and per-post choices.
 */

if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

delete_option('bctoc_settings');
delete_option('bctoc_version');

// Leftover v1.0.x options, in case the site never ran the upgrade.
$bctoc_legacy_keys = array('hover_colors', 'font_weights', 'font_styles', 'font_families', 'icon', 'toggle_expanded_icon', 'toggle_collapsed_icon', 'custom_size', 'auto_update', 'auto_update_existing', 'position', 'alignment', 'box_style', 'list_color', 'list_spacing', 'list_hover_bg', 'list_active_bg', 'width', 'max_width', 'title', 'title_align', 'title_bg', 'title_size', 'title_padding', 'title_margin', 'title_border_radius', 'heading_title_color', 'heading_title_font', 'title_font_style', 'title_font_family', 'list_font_family', 'container_border_color', 'container_border_width', 'container_border_radius', 'container_padding', 'container_margin', 'container_box_shadow', 'animation_type', 'animation_duration', 'exclude_headings', 'enable_toggle', 'start_collapsed', 'min_headings', 'disable_pages', 'style', 'journey_title', 'show_count', 'category_styles', 'bg_color', 'old_version_data', 'transient_7.6', 'transient_7.8.1');
foreach (array('bctoc_', 'uitoc_', 'eduqia_') as $bctoc_prefix) {
    foreach ($bctoc_legacy_keys as $bctoc_key) {
        delete_option($bctoc_prefix . $bctoc_key);
    }
}
delete_option('uitoc_manual_shortcode');
delete_option('uitoc_version');
delete_transient('bctoc_transient');
delete_transient('uitoc_transient');
delete_transient('eduqia_transient');

delete_post_meta_by_key('_bctoc_disable');
delete_post_meta_by_key('_bctoc_style');
