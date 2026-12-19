<?php
/**
 * Plugin Name:       Brooklyn Click Table of Contents
 * Plugin URI:        https://www.brooklynclick.com/
 * Description:       A table of contents that guides readers station by station, with real reading time, progress, and green checks that stay done.
 * Version:           1.0.3
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Abdul Khokhar
 * Author URI:        https://www.brooklynclick.com/
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       brooklyn-click-table-of-contents
 */

if (!defined('ABSPATH')) {
    exit;
}

define('BCTOC_VERSION', '1.0.3');
define('BCTOC_FILE', __FILE__);
define('BCTOC_DIR', plugin_dir_path(__FILE__));
define('BCTOC_URL', plugin_dir_url(__FILE__));

/**
 * The 7 styles. Slugs never change: saved settings and category styles
 * from v1.0.x keep working.
 */
function bctoc_styles() {
    return array(
        'journey'  => array(
            'label' => __('Journey', 'brooklyn-click-table-of-contents'),
            'best'  => __('Guides and lessons', 'brooklyn-click-table-of-contents'),
            'desc'  => __('Stations on a line, real reading time per section, done sections turn green and stay green. Best for guides and lessons.', 'brooklyn-click-table-of-contents'),
        ),
        'modern'   => array(
            'label' => __('Modern', 'brooklyn-click-table-of-contents'),
            'best'  => __('General posts and news', 'brooklyn-click-table-of-contents'),
            'desc'  => __('Gradient header, section count, numbered white card with a soft shadow. Best for general posts and news.', 'brooklyn-click-table-of-contents'),
        ),
        'progress' => array(
            'label' => __('Progress', 'brooklyn-click-table-of-contents'),
            'best'  => __('Long reads', 'brooklyn-click-table-of-contents'),
            'desc'  => __('Shows how far through the article the reader is, with a progress bar. Best for long reads.', 'brooklyn-click-table-of-contents'),
        ),
        'lesson'   => array(
            'label' => __('Lesson Plan', 'brooklyn-click-table-of-contents'),
            'best'  => __('Teaching material', 'brooklyn-click-table-of-contents'),
            'desc'  => __('Looks like a teacher plan book, with a total time at the top. Best for teaching material.', 'brooklyn-click-table-of-contents'),
        ),
        'problem'  => array(
            'label' => __('Problem-First', 'brooklyn-click-table-of-contents'),
            'best'  => __('How-to and troubleshooting', 'brooklyn-click-table-of-contents'),
            'desc'  => __('Asks "What is your problem?" first, then each heading is the fix. Best for how-to and troubleshooting posts.', 'brooklyn-click-table-of-contents'),
        ),
        'cards'    => array(
            'label' => __('Cards', 'brooklyn-click-table-of-contents'),
            'best'  => __('List posts', 'brooklyn-click-table-of-contents'),
            'desc'  => __('Each section is a card in a two-column grid on desktop, one column on phone. Best for list posts.', 'brooklyn-click-table-of-contents'),
        ),
        'minimal'  => array(
            'label' => __('Minimal', 'brooklyn-click-table-of-contents'),
            'best'  => __('Clean blogs', 'brooklyn-click-table-of-contents'),
            'desc'  => __('Clean and quiet, plain numbered list, inherits your theme colours. Least colour, fastest look.', 'brooklyn-click-table-of-contents'),
        ),
    );
}

function bctoc_sanitize_style($style, $default = 'journey') {
    $styles = bctoc_styles();
    return isset($styles[$style]) ? $style : $default;
}


function bctoc_floating_designs() {
    return array(
        'rail' => array(
            'label' => __('Journey Rail', 'brooklyn-click-table-of-contents'),
            'best' => __('Long guides and lessons', 'brooklyn-click-table-of-contents'),
            'why' => __('The whole journey stays visible on the edge of the screen. Plain floating buttons hide everything behind one tap.', 'brooklyn-click-table-of-contents'),
        ),
        'dock' => array(
            'label' => __('Reading Dock', 'brooklyn-click-table-of-contents'),
            'best' => __('Step-by-step reading', 'brooklyn-click-table-of-contents'),
            'why' => __('Previous and next section arrows let readers move through the article without opening a menu.', 'brooklyn-click-table-of-contents'),
        ),
        'orb' => array(
            'label' => __('Journey Orb', 'brooklyn-click-table-of-contents'),
            'best' => __('Clean, modern blogs', 'brooklyn-click-table-of-contents'),
            'why' => __('A premium animated orb with progress only, blooming into the full journey panel when tapped.', 'brooklyn-click-table-of-contents'),
        ),
        'bar' => array(
            'label' => __('Journey Bar', 'brooklyn-click-table-of-contents'),
            'best' => __('Long articles and tutorials', 'brooklyn-click-table-of-contents'),
            'why' => __('A video chapter bar for articles: every section is a segment sized by its real reading time.', 'brooklyn-click-table-of-contents'),
        ),
        'ribbon' => array(
            'label' => __('Bookmark Ribbon', 'brooklyn-click-table-of-contents'),
            'best' => __('Stories and lessons', 'brooklyn-click-table-of-contents'),
            'why' => __('An elegant bookmark readers pull down for the contents, then it rolls back up out of the way.', 'brooklyn-click-table-of-contents'),
        ),
    );
}

function bctoc_default_settings() {
    return array(
        'style'             => 'journey',
        'accent'            => '#7c3aed',
        'font_size'         => 16,
        'radius'            => 16,
        'title'             => __('In This Article', 'brooklyn-click-table-of-contents'),
        'journey_title'     => __('Your Reading Journey', 'brooklyn-click-table-of-contents'),
        'show_count'        => 1,
        'auto_insert'       => 1,
        'position'          => 'top',
        'post_types'        => array('post', 'page'),
        'levels'            => array(2, 3, 4),
        'sequence'          => 'nested',
        'min_headings'      => 2,
        'show_time'         => 1,
        'words_per_minute'  => 200,
        'show_tags'         => 0,
        'enable_toggle'     => 1,
        'start_collapsed'   => 0,
        'scroll_offset'     => 80,
        'remember_progress' => 0,
        'show_preview'      => 1,
        'floating_enabled'  => 0,
        'floating_style'    => 'rail',
        'floating_position' => 'bottom-right',
        'floating_show_after' => 300,
        'floating_mode'     => 'together',
        'floating_size'     => 100,
        'ribbon_width'      => 58,
        'ribbon_length'     => 140,
        'ribbon_color'      => 'purple',
        'ribbon_percent'    => 1,
        'rail_dot_size'     => 14,
        'bar_height'        => 14,
        'category_styles'   => array(),
    );
}

/**
 * Categories on THIS website, read live from WordPress. Nothing from
 * another site is ever listed or saved.
 */
function bctoc_site_categories() {
    if (!function_exists('get_categories')) {
        return array();
    }
    $cats = get_categories(array('hide_empty' => false, 'orderby' => 'name', 'order' => 'ASC'));
    if (is_wp_error($cats) || empty($cats)) {
        return array();
    }
    $out = array();
    foreach ($cats as $cat) {
        $out[] = array('slug' => $cat->slug, 'name' => $cat->name, 'count' => (int) $cat->count);
    }
    return $out;
}

function bctoc_sanitize_category_styles($input) {
    if (!is_array($input)) {
        return array();
    }
    $valid_slugs = array();
    foreach (bctoc_site_categories() as $cat) {
        $valid_slugs[] = $cat['slug'];
    }
    $clean = array();
    foreach ($input as $slug => $style) {
        $slug = sanitize_title((string) $slug);
        if ($slug === '' || !in_array($slug, $valid_slugs, true)) {
            continue;
        }
        $style = sanitize_text_field((string) $style);
        if ($style === '' || $style === 'default') {
            continue;
        }
        $clean[$slug] = bctoc_sanitize_style($style, 'journey');
    }
    return $clean;
}

function bctoc_clamp_int($value, $min, $max, $default) {
    if (!is_numeric($value)) {
        return $default;
    }
    return max($min, min($max, (int) $value));
}

/**
 * One sanitizer for the settings form, the JSON import and the
 * v1.0.x migration, so every path is checked the same way.
 */
function bctoc_sanitize_settings($input) {
    $defaults = bctoc_default_settings();
    if (!is_array($input)) {
        return $defaults;
    }
    $out = $defaults;

    if (isset($input['style'])) {
        $out['style'] = bctoc_sanitize_style(sanitize_text_field((string) $input['style']), 'journey');
    }
    if (isset($input['accent'])) {
        $accent = sanitize_hex_color((string) $input['accent']);
        $out['accent'] = $accent ? $accent : $defaults['accent'];
    }
    if (isset($input['font_size'])) {
        $out['font_size'] = bctoc_clamp_int($input['font_size'], 12, 22, $defaults['font_size']);
    }
    if (isset($input['radius'])) {
        $out['radius'] = bctoc_clamp_int($input['radius'], 0, 32, $defaults['radius']);
    }
    if (isset($input['title'])) {
        $title = sanitize_text_field((string) $input['title']);
        $out['title'] = $title !== '' ? $title : $defaults['title'];
    }
    if (isset($input['journey_title'])) {
        $journey_title = sanitize_text_field((string) $input['journey_title']);
        $out['journey_title'] = $journey_title !== '' ? $journey_title : $defaults['journey_title'];
    }
    if (isset($input['position'])) {
        $positions = array('top', 'bottom', 'before_first', 'after_first');
        $position = sanitize_text_field((string) $input['position']);
        $out['position'] = in_array($position, $positions, true) ? $position : 'top';
    }
    if (isset($input['sequence'])) {
        $sequence = sanitize_text_field((string) $input['sequence']);
        $out['sequence'] = in_array($sequence, array('nested', 'flat'), true) ? $sequence : 'nested';
    }
    if (isset($input['floating_style'])) {
        $floating_style = sanitize_text_field((string) $input['floating_style']);
        // Migrate the v1.3 floating styles to their closest new design.
        $floating_migration = array('ring' => 'orb', 'glass' => 'orb', 'midnight' => 'rail', 'constellation' => 'rail');
        if (isset($floating_migration[$floating_style])) {
            $floating_style = $floating_migration[$floating_style];
        }
        $out['floating_style'] = isset(bctoc_floating_designs()[$floating_style]) ? $floating_style : 'rail';
    }
    if (isset($input['floating_position'])) {
        $floating_position = sanitize_text_field((string) $input['floating_position']);
        $out['floating_position'] = in_array($floating_position, array('bottom-right', 'bottom-left'), true) ? $floating_position : 'bottom-right';
    }
    if (isset($input['floating_mode'])) {
        $floating_mode = sanitize_text_field((string) $input['floating_mode']);
        $out['floating_mode'] = in_array($floating_mode, array('together', 'only'), true) ? $floating_mode : 'together';
    }
    if (isset($input['floating_show_after'])) {
        $out['floating_show_after'] = max(0, min(2000, (int) $input['floating_show_after']));
    }
    $floating_ranges = array(
        'floating_size' => array(80, 140),
        'ribbon_width' => array(44, 84),
        'ribbon_length' => array(90, 220),
        'rail_dot_size' => array(10, 22),
        'bar_height' => array(8, 24),
    );
    foreach ($floating_ranges as $range_key => $range) {
        if (isset($input[$range_key])) {
            $out[$range_key] = max($range[0], min($range[1], (int) $input[$range_key]));
        }
    }
    if (isset($input['ribbon_color'])) {
        $ribbon_color = sanitize_text_field((string) $input['ribbon_color']);
        $out['ribbon_color'] = in_array($ribbon_color, array('purple', 'emerald', 'crimson', 'gold', 'midnight'), true) ? $ribbon_color : 'purple';
    }
    if (isset($input['post_types']) && is_array($input['post_types'])) {
        $public_types = function_exists('get_post_types')
            ? get_post_types(array('public' => true), 'names')
            : array('post', 'page');
        $types = array();
        foreach ($input['post_types'] as $type) {
            $type = sanitize_key((string) $type);
            if (isset($public_types[$type]) && $type !== 'attachment') {
                $types[] = $type;
            }
        }
        $out['post_types'] = array_values(array_unique($types));
    }
    if (isset($input['levels']) && is_array($input['levels'])) {
        $levels = array();
        foreach ($input['levels'] as $level) {
            $level = (int) $level;
            // H1 is the post title, so it is never included.
            if ($level >= 2 && $level <= 6) {
                $levels[] = $level;
            }
        }
        $levels = array_values(array_unique($levels));
        sort($levels);
        $out['levels'] = !empty($levels) ? $levels : $defaults['levels'];
    }
    if (isset($input['min_headings'])) {
        $out['min_headings'] = bctoc_clamp_int($input['min_headings'], 1, 20, $defaults['min_headings']);
    }
    if (isset($input['words_per_minute'])) {
        $out['words_per_minute'] = bctoc_clamp_int($input['words_per_minute'], 100, 400, $defaults['words_per_minute']);
    }
    if (isset($input['scroll_offset'])) {
        $out['scroll_offset'] = bctoc_clamp_int($input['scroll_offset'], 0, 300, $defaults['scroll_offset']);
    }
    $checkboxes = array('show_count', 'auto_insert', 'show_time', 'show_tags', 'enable_toggle', 'start_collapsed', 'remember_progress', 'show_preview', 'floating_enabled', 'ribbon_percent');
    foreach ($checkboxes as $key) {
        if (isset($input[$key])) {
            $out[$key] = !empty($input[$key]) ? 1 : 0;
        }
    }
    if (isset($input['category_styles'])) {
        $out['category_styles'] = bctoc_sanitize_category_styles($input['category_styles']);
    }

    return $out;
}

function bctoc_get_settings() {
    $saved = get_option('bctoc_settings', array());
    if (!is_array($saved) || empty($saved)) {
        return bctoc_default_settings();
    }
    return bctoc_sanitize_settings(array_merge(bctoc_default_settings(), $saved));
}

/**
 * Old v1.0.x option names, deleted after migration so they stop
 * loading on every request.
 */
function bctoc_legacy_option_names() {
    $keys = array('hover_colors', 'font_weights', 'font_styles', 'font_families', 'icon', 'toggle_expanded_icon', 'toggle_collapsed_icon', 'custom_size', 'auto_update', 'auto_update_existing', 'position', 'alignment', 'box_style', 'list_color', 'list_spacing', 'list_hover_bg', 'list_active_bg', 'width', 'max_width', 'title', 'title_align', 'title_bg', 'title_size', 'title_padding', 'title_margin', 'title_border_radius', 'heading_title_color', 'heading_title_font', 'title_font_style', 'title_font_family', 'list_font_family', 'container_border_color', 'container_border_width', 'container_border_radius', 'container_padding', 'container_margin', 'container_box_shadow', 'animation_type', 'animation_duration', 'exclude_headings', 'enable_toggle', 'start_collapsed', 'min_headings', 'disable_pages', 'style', 'journey_title', 'show_count', 'category_styles', 'bg_color', 'old_version_data', 'transient_7.6', 'transient_7.8.1');
    $names = array();
    foreach (array('bctoc_', 'uitoc_', 'eduqia_') as $prefix) {
        foreach ($keys as $key) {
            $names[] = $prefix . $key;
        }
    }
    $names[] = 'uitoc_manual_shortcode';
    $names[] = 'uitoc_version';
    return $names;
}

/**
 * Convert a v1.0.x category map (slug-keyed, or name-keyed from the
 * oldest versions) to the slug-keyed map, dropping anything that is
 * not a category on this site.
 */
function bctoc_migrate_category_map($old_map) {
    if (!is_array($old_map) || empty($old_map)) {
        return array();
    }
    $by_name = array();
    $by_slug = array();
    foreach (bctoc_site_categories() as $cat) {
        $by_name[strtolower(trim($cat['name']))] = $cat['slug'];
        $by_slug[strtolower(trim($cat['slug']))] = $cat['slug'];
    }
    $clean = array();
    foreach ($old_map as $name => $style) {
        $key = strtolower(trim((string) $name));
        if (isset($by_slug[$key])) {
            $clean[$by_slug[$key]] = bctoc_sanitize_style(sanitize_text_field((string) $style), 'journey');
        } elseif (isset($by_name[$key])) {
            $clean[$by_name[$key]] = bctoc_sanitize_style(sanitize_text_field((string) $style), 'journey');
        }
    }
    return $clean;
}

/**
 * Upgrade routine. Runs on plugins_loaded, not only on activation,
 * because a normal plugin update does not fire the activation hook.
 */
function bctoc_maybe_upgrade() {
    $stored_version = get_option('bctoc_version', '0');
    if (version_compare($stored_version, BCTOC_VERSION, '>=')) {
        return;
    }

    if (get_option('bctoc_settings', false) === false) {
        // First run of the new dashboard: carry the v1.0.x settings over.
        $old = array();
        foreach (array('style', 'title', 'journey_title', 'show_count', 'auto_update', 'auto_update_existing', 'position', 'min_headings', 'exclude_headings', 'enable_toggle', 'start_collapsed', 'disable_pages', 'custom_size', 'container_border_radius', 'category_styles') as $key) {
            $value = get_option('bctoc_' . $key, false);
            if ($value === false) {
                $value = get_option('uitoc_' . $key, false);
            }
            if ($value === false) {
                $value = get_option('eduqia_' . $key, false);
            }
            if ($value !== false) {
                $old[$key] = $value;
            }
        }

        $settings = bctoc_default_settings();
        if (isset($old['style'])) {
            $settings['style'] = $old['style'];
        }
        if (isset($old['title'])) {
            $settings['title'] = $old['title'];
        }
        if (isset($old['journey_title']) && $old['journey_title'] !== 'Your Journey Through This Lesson') {
            // A custom title is kept; the old lesson-only default becomes
            // the new generic default.
            $settings['journey_title'] = $old['journey_title'];
        }
        if (isset($old['show_count'])) {
            $settings['show_count'] = $old['show_count'];
        }
        if (isset($old['auto_update']) || isset($old['auto_update_existing'])) {
            $settings['auto_insert'] = (!empty($old['auto_update']) || !empty($old['auto_update_existing'])) ? 1 : 0;
        }
        if (isset($old['position'])) {
            $settings['position'] = $old['position'];
        }
        if (isset($old['min_headings'])) {
            $settings['min_headings'] = $old['min_headings'];
        }
        if (isset($old['exclude_headings']) && is_array($old['exclude_headings'])) {
            $levels = array();
            foreach (array(2, 3, 4, 5, 6) as $level) {
                if (!in_array('h' . $level, $old['exclude_headings'], true)) {
                    $levels[] = $level;
                }
            }
            if (!empty($levels)) {
                $settings['levels'] = $levels;
            }
        }
        if (isset($old['enable_toggle'])) {
            $settings['enable_toggle'] = $old['enable_toggle'];
        }
        if (isset($old['start_collapsed'])) {
            $settings['start_collapsed'] = $old['start_collapsed'];
        }
        if (!empty($old['disable_pages'])) {
            $settings['post_types'] = array('post');
        }
        if (isset($old['custom_size'])) {
            $settings['font_size'] = (int) $old['custom_size'];
        }
        if (isset($old['container_border_radius'])) {
            $settings['radius'] = (int) $old['container_border_radius'];
        }
        if (isset($old['category_styles'])) {
            $settings['category_styles'] = bctoc_migrate_category_map($old['category_styles']);
        }

        update_option('bctoc_settings', bctoc_sanitize_settings($settings));
    }

    foreach (bctoc_legacy_option_names() as $name) {
        delete_option($name);
    }
    delete_transient('bctoc_transient');
    delete_transient('uitoc_transient');
    delete_transient('eduqia_transient');
    update_option('bctoc_version', BCTOC_VERSION);
}
add_action('plugins_loaded', 'bctoc_maybe_upgrade');

function bctoc_activate() {
    bctoc_maybe_upgrade();
}
register_activation_hook(__FILE__, 'bctoc_activate');

function bctoc_load_textdomain() {
    load_plugin_textdomain('brooklyn-click-table-of-contents', false, dirname(plugin_basename(__FILE__)) . '/languages');
}
add_action('init', 'bctoc_load_textdomain');

/**
 * Count real words in a section of HTML, for honest reading time.
 */
function bctoc_count_words($html) {
    $text = wp_strip_all_tags(strip_shortcodes((string) $html));
    $text = html_entity_decode($text, ENT_QUOTES, 'UTF-8');
    if (trim($text) === '') {
        return 0;
    }
    $count = preg_match_all('/[\p{L}\p{N}]+(?:[\'\x{2019}-][\p{L}\p{N}]+)*/u', $text, $matches);
    return $count ? (int) $count : 0;
}

/**
 * Scan content for eligible headings.
 *
 * Returns a list of headings, each with level, text, a unique id,
 * the word count of the section under it, and its position in the
 * content. Duplicate heading text, duplicate existing ids, empty
 * headings and headings whose text makes an empty slug are all
 * handled, and headings with class "no-toc" are skipped.
 */
function bctoc_scan_headings($content, $levels, $words_per_minute = 200) {
    $headings = array();
    if (!is_string($content) || $content === '') {
        return $headings;
    }
    if (!preg_match_all('/<h([1-6])\b([^>]*)>(.*?)<\/h\1>/is', $content, $matches, PREG_OFFSET_CAPTURE)) {
        return $headings;
    }

    $used_ids = array();
    $found = array();
    foreach ($matches[0] as $i => $full) {
        $level = (int) $matches[1][$i][0];
        $attrs = $matches[2][$i][0];
        $inner = $matches[3][$i][0];
        if (!in_array($level, $levels, true)) {
            continue;
        }
        if (preg_match('/class\s*=\s*["\']([^"\']*)["\']/i', $attrs, $class_match)) {
            $classes = preg_split('/\s+/', trim($class_match[1]));
            if (in_array('no-toc', $classes, true) || in_array('bctoc-skip', $classes, true)) {
                continue;
            }
        }
        $text = trim(preg_replace('/\s+/u', ' ', html_entity_decode(wp_strip_all_tags($inner), ENT_QUOTES, 'UTF-8')));
        if ($text === '') {
            continue;
        }

        $existing_id = '';
        if (preg_match('/\bid\s*=\s*["\']([^"\']*)["\']/i', $attrs, $id_match)) {
            $existing_id = trim(html_entity_decode($id_match[1], ENT_QUOTES, 'UTF-8'));
        }
        if ($existing_id !== '' && !isset($used_ids[$existing_id])) {
            $id = $existing_id;
        } else {
            $base = $existing_id !== '' ? $existing_id : sanitize_title($text);
            if ($base === '') {
                $base = 'section';
            }
            $id = $base;
            $suffix = 2;
            while (isset($used_ids[$id])) {
                $id = $base . '-' . $suffix;
                $suffix++;
            }
        }
        $used_ids[$id] = true;

        $found[] = array(
            'level'  => $level,
            'text'   => $text,
            'id'     => $id,
            'attrs'  => $attrs,
            'inner'  => $inner,
            'html'   => $full[0],
            'offset' => $full[1],
            'length' => strlen($full[0]),
        );
    }

    $total = count($found);
    foreach ($found as $i => $heading) {
        $section_start = $heading['offset'] + $heading['length'];
        $section_end = ($i + 1 < $total) ? $found[$i + 1]['offset'] : strlen($content);
        $words = bctoc_count_words(substr($content, $section_start, max(0, $section_end - $section_start)));
        $heading['words'] = $words;
        $heading['minutes'] = $words_per_minute > 0 ? $words / $words_per_minute : 0;
        $headings[] = $heading;
    }

    return $headings;
}

/**
 * Write the scanned ids back into the content headings. Replacements
 * run from the end of the content backwards so earlier offsets stay
 * valid, and each heading is replaced at its own position, so two
 * identical headings get two different ids.
 */
function bctoc_add_heading_ids($content, $headings) {
    for ($i = count($headings) - 1; $i >= 0; $i--) {
        $heading = $headings[$i];
        if (preg_match('/\bid\s*=\s*["\'][^"\']*["\']/i', $heading['attrs'])) {
            $new_attrs = preg_replace('/\bid\s*=\s*["\'][^"\']*["\']/i', 'id="' . esc_attr($heading['id']) . '"', $heading['attrs'], 1);
        } else {
            $new_attrs = rtrim($heading['attrs']) . ' id="' . esc_attr($heading['id']) . '"';
        }
        $new_heading = '<h' . $heading['level'] . $new_attrs . '>' . $heading['inner'] . '</h' . $heading['level'] . '>';
        $content = substr_replace($content, $new_heading, $heading['offset'], $heading['length']);
    }
    return $content;
}

/**
 * Task tag from the heading's own words only. No keyword, no tag:
 * tags are never cycled by position.
 */
function bctoc_tag_for_heading($text) {
    $t = strtolower($text);
    if (strpos($t, 'faq') !== false || strpos($t, 'question') !== false || strpos($t, 'check') !== false || strpos($t, 'test yourself') !== false) {
        return __('Check', 'brooklyn-click-table-of-contents');
    }
    if (strpos($t, 'verdict') !== false || strpos($t, 'conclusion') !== false || strpos($t, 'final') !== false || strpos($t, 'summary') !== false) {
        return __('Finish', 'brooklyn-click-table-of-contents');
    }
    if (strpos($t, 'mistake') !== false || strpos($t, 'error') !== false || strpos($t, 'fix') !== false || strpos($t, 'problem') !== false || strpos($t, 'troubleshoot') !== false) {
        return __('Fix', 'brooklyn-click-table-of-contents');
    }
    if (strpos($t, 'example') !== false || strpos($t, 'practice') !== false || strpos($t, 'try ') !== false || strpos($t, 'exercise') !== false) {
        return __('Try', 'brooklyn-click-table-of-contents');
    }
    if (strpos($t, 'what is') !== false || strpos($t, 'how to') !== false || strpos($t, 'guide') !== false || strpos($t, 'introduction') !== false) {
        return __('Learn', 'brooklyn-click-table-of-contents');
    }
    return '';
}

function bctoc_format_minutes($minutes) {
    if ($minutes < 0.75) {
        return __('under 1 min', 'brooklyn-click-table-of-contents');
    }
    $rounded = max(1, (int) round($minutes));
    /* translators: %d: number of minutes. */
    return sprintf(_n('%d min', '%d min', $rounded, 'brooklyn-click-table-of-contents'), $rounded);
}

/**
 * Style for the current post: shortcode choice first, then the
 * per-post choice, then the first matching category, then default.
 */
function bctoc_resolve_style($settings, $forced_style = '') {
    if ($forced_style !== '') {
        return bctoc_sanitize_style($forced_style, $settings['style']);
    }
    global $post;
    if ($post && isset($post->ID)) {
        $post_style = get_post_meta($post->ID, '_bctoc_style', true);
        if (is_string($post_style) && $post_style !== '') {
            return bctoc_sanitize_style($post_style, $settings['style']);
        }
    }
    if (!empty($settings['category_styles']) && function_exists('get_the_category')) {
        $cats = get_the_category();
        if (!empty($cats) && !is_wp_error($cats)) {
            foreach ($cats as $cat) {
                if (isset($cat->slug) && isset($settings['category_styles'][$cat->slug])) {
                    return bctoc_sanitize_style($settings['category_styles'][$cat->slug], $settings['style']);
                }
            }
        }
    }
    return $settings['style'];
}

function bctoc_asset_version($file) {
    $path = plugin_dir_path(__FILE__) . $file;
    $mtime = file_exists($path) ? filemtime($path) : 0;
    return BCTOC_VERSION . ($mtime ? '.' . $mtime : '');
}

function bctoc_register_assets() {
    wp_register_style('bctoc-frontend-style', BCTOC_URL . 'frontend.css', array(), bctoc_asset_version('frontend.css'));
    wp_register_script('bctoc-frontend-script', BCTOC_URL . 'frontend.js', array(), bctoc_asset_version('frontend.js'), true);
    wp_localize_script('bctoc-frontend-script', 'bctocI18n', array(
        /* translators: 1: percent, 2: sections done, 3: total sections. */
        'progress' => __('You are %1$s%% through — %2$s of %3$s sections done', 'brooklyn-click-table-of-contents'),
    ));
}
add_action('wp_enqueue_scripts', 'bctoc_register_assets');
add_action('admin_enqueue_scripts', 'bctoc_register_assets');

function bctoc_enqueue_frontend_assets() {
    if (!wp_style_is('bctoc-frontend-style', 'registered')) {
        bctoc_register_assets();
    }
    wp_enqueue_style('bctoc-frontend-style');
    wp_enqueue_script('bctoc-frontend-script');
}

/**
 * Load frontend assets in the head only on singular posts that will
 * actually show a table of contents. Everywhere else they are not
 * loaded at all.
 */
function bctoc_is_front_page() {
    return (function_exists('is_front_page') && is_front_page()) || (function_exists('is_home') && is_home());
}

function bctoc_maybe_enqueue_assets() {
    if (!is_singular() || bctoc_is_front_page()) {
        return;
    }
    global $post;
    if (!$post || empty($post->post_content)) {
        return;
    }
    $settings = bctoc_get_settings();
    $has_shortcode = has_shortcode($post->post_content, 'brooklyn_click_table_of_contents');
    $auto = !empty($settings['auto_insert'])
        && !bctoc_is_front_page()
        && in_array($post->post_type, $settings['post_types'], true)
        && !get_post_meta($post->ID, '_bctoc_disable', true);
    if (!$has_shortcode && !$auto) {
        return;
    }
    $headings = bctoc_scan_headings($post->post_content, $settings['levels'], $settings['words_per_minute']);
    if (count($headings) >= $settings['min_headings']) {
        bctoc_enqueue_frontend_assets();
    }
}
add_action('wp_enqueue_scripts', 'bctoc_maybe_enqueue_assets', 20);

/**
 * Build the table of contents HTML from scanned headings.
 */
function bctoc_build_toc($headings, $settings, $forced_style = '', $forced_title = '') {
    static $instance = 0;
    $instance++;
    $list_id = 'bctoc-list-' . $instance;

    $style = bctoc_resolve_style($settings, $forced_style);
    $total = count($headings);
    // Sequence: the shallowest heading level present is the station
    // level (usually H2). Deeper headings (H3, H4...) nest under the
    // station above them, numbered 03.1, 03.2, in one group.
    $flat = isset($settings['sequence']) && $settings['sequence'] === 'flat';
    $base_level = $total ? min(array_column($headings, 'level')) : 2;
    $section_count = 0;
    foreach ($headings as $heading) {
        if ((int) $heading['level'] === $base_level) {
            $section_count++;
        }
    }
    if ($section_count === 0 || $flat) {
        $section_count = $total;
    }
    $title = $forced_title !== '' ? $forced_title : ($style === 'journey' ? $settings['journey_title'] : $settings['title']);
    $total_words = 0;
    foreach ($headings as $heading) {
        $total_words += isset($heading['words']) ? (int) $heading['words'] : 0;
    }
    $total_minutes = $settings['words_per_minute'] > 0 ? $total_words / $settings['words_per_minute'] : 0;

    bctoc_enqueue_frontend_assets();

    $container_style = '--bctoc-accent:' . esc_attr($settings['accent']) . ';'
        . '--bctoc-font-size:' . (int) $settings['font_size'] . 'px;'
        . '--bctoc-radius:' . (int) $settings['radius'] . 'px;';

    $html = '<nav class="bctoc-container bctoc-style-' . esc_attr($style) . (!empty($settings['enable_toggle']) ? ' bctoc-has-toggle' : '') . '" style="' . $container_style . '"'
        . ' data-bctoc-offset="' . (int) $settings['scroll_offset'] . '"'
        . ' data-bctoc-remember="' . (!empty($settings['remember_progress']) ? '1' : '0') . '"'
        . ' aria-label="' . esc_attr($title) . '">';

    $html .= '<div class="bctoc-header"><span class="bctoc-title">' . esc_html($title) . '</span>';
    if (!empty($settings['show_count'])) {
        /* translators: %d: number of sections. */
        $html .= ' <span class="bctoc-count">' . esc_html(sprintf(_n('%d section', '%d sections', $section_count, 'brooklyn-click-table-of-contents'), $section_count)) . '</span>';
    }
    if (!empty($settings['enable_toggle'])) {
        $expanded = empty($settings['start_collapsed']) ? 'true' : 'false';
        $html .= '<button type="button" class="bctoc-toggle" aria-expanded="' . $expanded . '" aria-controls="' . esc_attr($list_id) . '" aria-label="'
            . esc_attr__('Show or hide the table of contents', 'brooklyn-click-table-of-contents') . '"><span class="bctoc-chevron" aria-hidden="true"></span></button>';
    }
    $html .= '</div>';

    if (!empty($settings['show_time']) && ($style === 'journey' || $style === 'lesson')) {
        /* translators: %s: total reading time, for example "6 min". */
        $html .= '<p class="bctoc-sub">' . esc_html(sprintf(__('About %s in total, section by section.', 'brooklyn-click-table-of-contents'), bctoc_format_minutes($total_minutes))) . '</p>';
    }
    if ($style === 'problem') {
        $html .= '<p class="bctoc-sub">' . esc_html__('What is your problem? Find it below, then jump straight to the fix.', 'brooklyn-click-table-of-contents') . '</p>';
    }
    if ($style === 'progress') {
        $html .= '<div class="bctoc-progress" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" aria-label="'
            . esc_attr__('Reading progress', 'brooklyn-click-table-of-contents') . '"><div class="bctoc-progress-fill" style="width:0%"></div></div>'
            . '<p class="bctoc-progress-text">' . esc_html(sprintf(
                /* translators: 1: percent, 2: sections done, 3: total sections. */
                __('You are %1$s%% through — %2$s of %3$s sections done', 'brooklyn-click-table-of-contents'),
                '0',
                '0',
                (string) $total
            )) . '</p>';
    }

    $hidden = (!empty($settings['enable_toggle']) && !empty($settings['start_collapsed'])) ? ' hidden' : '';
    $html .= '<ol class="bctoc-list" id="' . esc_attr($list_id) . '"' . $hidden . '>';
    $counters = array();
    $open_depth = 0;
    foreach ($headings as $index => $heading) {
        $level = (int) $heading['level'];
        $depth = $flat ? 0 : max(0, $level - $base_level);
        if (!isset($counters[$level])) {
            $counters[$level] = 0;
        }
        $counters[$level]++;
        foreach (array_keys($counters) as $counter_level) {
            if ($counter_level > $level) {
                unset($counters[$counter_level]);
            }
        }
        if ($flat) {
            $num = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
        } elseif ($depth === 0) {
            $num = str_pad((string) $counters[$level], 2, '0', STR_PAD_LEFT);
        } else {
            $parts = array();
            for ($l = $base_level; $l <= $level; $l++) {
                $parts[] = isset($counters[$l]) ? (string) $counters[$l] : '1';
            }
            $num = implode('.', $parts);
        }
        // Never jump more than one nesting level at a time, and a
        // deeper heading before any station counts as a station, so
        // the nested lists are always valid HTML.
        if (!isset($started)) {
            $depth = 0;
        } elseif ($depth > $open_depth + 1) {
            $depth = $open_depth + 1;
        }
        // Open/close nested lists so each H3 sits in one group under
        // its H2, right after it, before the next H2 station.
        if ($depth > $open_depth) {
            for ($d = $open_depth; $d < $depth; $d++) {
                $html .= '<ol class="bctoc-sublist">';
            }
        } elseif ($depth < $open_depth) {
            for ($d = $depth; $d < $open_depth; $d++) {
                $html .= '</li></ol>';
            }
            $html .= '</li>';
        } elseif ($open_depth > 0 || isset($started)) {
            $html .= '</li>';
        }
        $started = true;
        $open_depth = $depth;
        $tag = !empty($settings['show_tags']) ? bctoc_tag_for_heading($heading['text']) : '';
        $html .= '<li class="bctoc-item bctoc-level-' . $level . ($depth > 0 ? ' bctoc-item-sub' : '') . '">'
            . '<a href="#' . esc_attr($heading['id']) . '">'
            . '<span class="bctoc-num" aria-hidden="true">' . esc_html($num) . '</span>'
            . '<span class="bctoc-item-text"><span class="bctoc-item-title">' . esc_html($heading['text']) . '</span>'
            . ' <span class="bctoc-now">' . esc_html__('Now', 'brooklyn-click-table-of-contents') . '</span>';
        if ($tag !== '' || !empty($settings['show_time'])) {
            $html .= '<span class="bctoc-item-meta">';
            if ($tag !== '') {
                $html .= '<span class="bctoc-tag">' . esc_html($tag) . '</span>';
            }
            if (!empty($settings['show_time'])) {
                /* translators: %s: reading time for one section, for example "2 min". */
                $html .= '<span class="bctoc-time">' . esc_html(sprintf(__('about %s', 'brooklyn-click-table-of-contents'), bctoc_format_minutes(isset($heading['minutes']) ? $heading['minutes'] : 0))) . '</span>';
            }
            $html .= '</span>';
        }
        $html .= '</span></a>';
    }
    for ($d = 0; $d < $open_depth; $d++) {
        $html .= '</li></ol>';
    }
    if ($total > 0) {
        $html .= '</li>';
    }
    $html .= '</ol>';
    if ($hidden !== '') {
        // Without JavaScript the toggle button cannot open the list,
        // so show it.
        $html .= '<noscript><style>#' . esc_attr($list_id) . '[hidden]{display:block !important;}</style></noscript>';
    }
    $html .= '</nav>';

    /**
     * Filter the finished table of contents HTML.
     *
     * @param string $html     Table of contents HTML.
     * @param array  $headings Scanned headings.
     * @param string $style    Active style slug.
     */
    return apply_filters('bctoc_toc_html', $html, $headings, $style);
}


/**
 * Floating table of contents, in five designs chosen in the Floating
 * tab: Journey Rail, Reading Dock, Journey Orb, Journey Bar,
 * and Bookmark Ribbon. No heading text sits on any
 * floating button. The panel reuses bctoc_build_toc() so numbering,
 * times, checks and the nested/flat sequence always match the
 * in-article copy.
 */
function bctoc_build_floating($headings, $settings, $forced_style = '', $forced_title = '') {
    if (empty($settings['floating_enabled']) || empty($headings)) {
        return '';
    }
    $designs = bctoc_floating_designs();
    $style = isset($settings['floating_style']) ? $settings['floating_style'] : 'rail';
    $migration = array('ring' => 'orb', 'glass' => 'orb', 'midnight' => 'rail', 'constellation' => 'rail');
    if (isset($migration[$style])) {
        $style = $migration[$style];
    }
    if (!isset($designs[$style])) {
        $style = 'rail';
    }
    $position = isset($settings['floating_position']) && $settings['floating_position'] === 'bottom-left' ? 'bottom-left' : 'bottom-right';
    $left = $position === 'bottom-left';
    $show_after = isset($settings['floating_show_after']) ? (int) $settings['floating_show_after'] : 300;
    $float_scale = isset($settings['floating_size']) ? max(80, min(140, (int) $settings['floating_size'])) / 100 : 1;
    $ribbon_width = isset($settings['ribbon_width']) ? max(44, min(84, (int) $settings['ribbon_width'])) : 58;
    $ribbon_length = isset($settings['ribbon_length']) ? max(90, min(220, (int) $settings['ribbon_length'])) : 140;
    $ribbon_color = isset($settings['ribbon_color']) && in_array($settings['ribbon_color'], array('purple', 'emerald', 'crimson', 'gold', 'midnight'), true) ? $settings['ribbon_color'] : 'purple';
    $rail_dot = isset($settings['rail_dot_size']) ? max(10, min(22, (int) $settings['rail_dot_size'])) : 14;
    $bar_height = isset($settings['bar_height']) ? max(8, min(24, (int) $settings['bar_height'])) : 14;
    $float_vars = ';--bctoc-float-scale:' . $float_scale . ';--bctoc-rail-dot:' . $rail_dot . 'px;--bctoc-bar-height:' . $bar_height . 'px;--bctoc-ribbon-width:' . $ribbon_width . 'px;--bctoc-ribbon-length:' . $ribbon_length . 'px';
    $panel = bctoc_build_toc($headings, $settings, $forced_style, $forced_title);
    $total = count($headings);
    $accent = isset($settings['accent']) ? $settings['accent'] : '#7c3aed';

    $ring = '<svg viewBox="0 0 44 44" width="44" height="44" aria-hidden="true"><circle class="bctoc-ring-track" cx="22" cy="22" r="19"></circle>'
        . '<circle class="bctoc-ring-fill" cx="22" cy="22" r="19"></circle></svg>';
    $icon = '<span class="bctoc-floating-icon" aria-hidden="true"><i></i><i></i><i></i></span>';
    $list_label = esc_attr__('Show or hide the floating table of contents', 'brooklyn-click-table-of-contents');
    $list_btn = '<button type="button" class="bctoc-float-list-btn" aria-expanded="false" aria-label="' . $list_label . '">' . $icon . '</button>';

    // Critical positioning inline, so the design truly floats even if
    // a cache plugin serves an older stylesheet.
    $side = $left ? 'left:18px' : 'right:18px';
    $panel_side = $left ? 'left:0' : 'right:0';
    $wrap_style = 'position:fixed;bottom:18px;' . $side . ';z-index:99999;--bctoc-accent:' . esc_attr($accent) . $float_vars;
    $panel_style = 'position:absolute;bottom:76px;' . $panel_side . ';width:min(380px,calc(100vw - 36px))';
    if ($style === 'rail') {
        $wrap_style = 'position:fixed;top:50%;transform:translateY(-50%);' . ($left ? 'left:14px' : 'right:14px') . ';z-index:99999;--bctoc-accent:' . esc_attr($accent) . $float_vars;
        $panel_style = 'position:absolute;top:50%;transform:translateY(-50%);' . ($left ? 'left:64px' : 'right:64px') . ';width:min(380px,calc(100vw - 96px))';
    } elseif ($style === 'dock' || $style === 'bar') {
        $wrap_style = 'position:fixed;bottom:16px;left:50%;transform:translateX(-50%);z-index:99999;--bctoc-accent:' . esc_attr($accent) . $float_vars;
        $panel_style = 'position:absolute;bottom:76px;left:50%;transform:translateX(-50%);width:min(380px,calc(100vw - 36px))';
    } elseif ($style === 'ribbon') {
        $wrap_style = 'position:fixed;top:0;' . ($left ? 'left:22px' : 'right:22px') . ';z-index:99999;--bctoc-accent:' . esc_attr($accent) . $float_vars;
        $panel_style = 'position:absolute;top:' . (int) round($ribbon_length * $float_scale + 12) . 'px;' . ($left ? 'left:0' : 'right:0') . ';width:min(380px,calc(100vw - 36px))';
    }

    $controls = '';
    if ($style === 'rail') {
        $controls .= '<div class="bctoc-rail"><span class="bctoc-rail-track" aria-hidden="true"><span class="bctoc-rail-fill"></span></span>';
        foreach ($headings as $i => $heading) {
            $controls .= '<a class="bctoc-rail-dot" data-bctoc-index="' . $i . '" href="#' . esc_attr($heading['id']) . '" aria-label="' . esc_attr($heading['text']) . '">'
                . '<span class="bctoc-rail-dot-mark" aria-hidden="true"></span>'
                . '<span class="bctoc-float-tooltip" aria-hidden="true">' . esc_html($heading['text']) . '</span></a>';
        }
        $controls .= '<span class="bctoc-floating-pct">0%</span>' . $list_btn . '</div>';
    } elseif ($style === 'dock') {
        $controls .= '<div class="bctoc-dock">'
            . '<button type="button" class="bctoc-dock-prev" aria-label="' . esc_attr__('Previous section', 'brooklyn-click-table-of-contents') . '">&#8592;</button>'
            . '<span class="bctoc-dock-ring">' . $ring . '<span class="bctoc-floating-pct">0%</span></span>'
            . '<span class="bctoc-dock-counter"><strong class="bctoc-dock-current">1</strong> ' . esc_html__('of', 'brooklyn-click-table-of-contents') . ' ' . $total . '</span>'
            . '<button type="button" class="bctoc-dock-next" aria-label="' . esc_attr__('Next section', 'brooklyn-click-table-of-contents') . '">&#8594;</button>'
            . $list_btn . '</div>';
    } elseif ($style === 'orb') {
        $controls .= '<button type="button" class="bctoc-orb bctoc-float-list-btn" aria-expanded="false" aria-label="' . $list_label . '">'
            . '<span class="bctoc-orb-ring">' . $ring . $icon . '<span class="bctoc-floating-pct">0%</span></span></button>';
    } elseif ($style === 'bar') {
        $controls .= '<div class="bctoc-journey-bar"><div class="bctoc-bar-segments">';
        foreach ($headings as $i => $heading) {
            $minutes = isset($heading['minutes']) ? max(0.35, (float) $heading['minutes']) : 1;
            $grow = max(1, (int) round($minutes * 10));
            /* translators: 1: section title, 2: reading time. */
            $tip = sprintf(__('%1$s, about %2$s', 'brooklyn-click-table-of-contents'), $heading['text'], bctoc_format_minutes(isset($heading['minutes']) ? $heading['minutes'] : 0));
            $controls .= '<a class="bctoc-bar-segment" data-bctoc-index="' . $i . '" style="flex-grow:' . $grow . '" href="#' . esc_attr($heading['id']) . '" aria-label="' . esc_attr($heading['text']) . '">'
                . '<span class="bctoc-bar-fill" aria-hidden="true"></span>'
                . '<span class="bctoc-bar-pct" aria-hidden="true">0%</span>'
                . '<span class="bctoc-float-tooltip" aria-hidden="true">' . esc_html($tip) . '</span></a>';
        }
        $controls .= '</div>' . $list_btn . '</div>';
    } elseif ($style === 'ribbon') {
        $controls .= '<button type="button" class="bctoc-ribbon bctoc-ribbon-' . esc_attr($ribbon_color) . ' bctoc-float-list-btn" aria-expanded="false" aria-label="' . $list_label . '">'
            . '<span class="bctoc-ribbon-medallion">' . (!empty($settings['ribbon_percent']) || !isset($settings['ribbon_percent']) ? '<span class="bctoc-floating-pct">0%</span>' : $icon) . '</span>'
            . '<span class="bctoc-ribbon-tail" aria-hidden="true"></span></button>';

    }

    return '<div class="bctoc-floating bctoc-floating-' . esc_attr($style) . ' bctoc-floating-' . esc_attr($position) . '"'
        . ' style="' . $wrap_style . '"'
        . ' data-bctoc-floating-style="' . esc_attr($style) . '"'
        . ' data-bctoc-show-after="' . esc_attr($show_after) . '" hidden>'
        . '<div class="bctoc-floating-panel" style="' . $panel_style . '" hidden>' . $panel . '</div>'
        . $controls . '</div>';
}


/**
 * Queue the floating TOC for wp_footer, outside the article
 * container, so theme transforms/filters on content wrappers can
 * never turn position:fixed into in-flow positioning.
 */
function bctoc_queue_floating($headings, $settings, $forced_style = '', $forced_title = '') {
    if (empty($settings['floating_enabled']) || empty($headings)) {
        return;
    }
    if (!empty($GLOBALS['bctoc_floating_queued'])) {
        return;
    }
    $GLOBALS['bctoc_floating_queued'] = array($headings, $settings, $forced_style, $forced_title);
    bctoc_enqueue_frontend_assets();
}

function bctoc_print_floating() {
    if (empty($GLOBALS['bctoc_floating_queued'])) {
        return;
    }
    list($headings, $settings, $forced_style, $forced_title) = $GLOBALS['bctoc_floating_queued'];
    echo bctoc_build_floating($headings, $settings, $forced_style, $forced_title); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built with escaped values.
}
add_action('wp_footer', 'bctoc_print_floating', 20);

/**
 * Add heading ids to singular content and, when enabled, insert the
 * table of contents. If the shortcode is already in the content the
 * automatic copy is skipped, so readers never see two.
 */
function bctoc_process_content($content) {
    static $processed_posts = array();

    if (is_admin() || is_feed() || !is_singular() || !in_the_loop() || !is_main_query()) {
        return $content;
    }
    if (defined('REST_REQUEST') && REST_REQUEST) {
        return $content;
    }
    global $post;
    if (!$post || isset($processed_posts[$post->ID])) {
        return $content;
    }
    $processed_posts[$post->ID] = true;

    $settings = bctoc_get_settings();
    $headings = bctoc_scan_headings($content, $settings['levels'], $settings['words_per_minute']);
    if (count($headings) < $settings['min_headings']) {
        return $content;
    }

    $content = bctoc_add_heading_ids($content, $headings);

    $auto = !empty($settings['auto_insert'])
        && !bctoc_is_front_page()
        && in_array($post->post_type, $settings['post_types'], true)
        && !get_post_meta($post->ID, '_bctoc_disable', true)
        && !has_shortcode($content, 'brooklyn_click_table_of_contents');
    if (!$auto) {
        return $content;
    }

    bctoc_queue_floating($headings, $settings);
    if (!empty($settings['floating_enabled']) && $settings['floating_mode'] === 'only') {
        return $content;
    }
    $toc = bctoc_build_toc($headings, $settings);
    switch ($settings['position']) {
        case 'bottom':
            $content .= $toc;
            break;
        case 'before_first':
        case 'after_first':
            $first_id = 'id="' . $headings[0]['id'] . '"';
            $id_pos = strpos($content, $first_id);
            if ($id_pos === false) {
                $content = $toc . $content;
                break;
            }
            if ($settings['position'] === 'before_first') {
                $heading_start = strrpos(substr($content, 0, $id_pos), '<h');
                $insert_at = $heading_start === false ? 0 : $heading_start;
            } else {
                $close_pos = strpos($content, '</h', $id_pos);
                $insert_at = $close_pos === false ? strlen($content) : strpos($content, '>', $close_pos) + 1;
            }
            $content = substr_replace($content, $toc, $insert_at, 0);
            break;
        case 'top':
        default:
            $content = $toc . $content;
            break;
    }

    return $content;
}
add_filter('the_content', 'bctoc_process_content', 10);

/**
 * Manual placement: [brooklyn_click_table_of_contents]
 * Optional: style="journey" title="In This Guide".
 * This is the only shortcode the plugin registers.
 */
function bctoc_shortcode_handler($atts = array()) {
    global $post;
    if (!$post || empty($post->post_content)) {
        return '';
    }
    $atts = shortcode_atts(array('style' => '', 'title' => ''), $atts, 'brooklyn_click_table_of_contents');
    $settings = bctoc_get_settings();
    $headings = bctoc_scan_headings($post->post_content, $settings['levels'], $settings['words_per_minute']);
    if (count($headings) < $settings['min_headings']) {
        return '';
    }
    $style = sanitize_text_field((string) $atts['style']);
    $title = sanitize_text_field((string) $atts['title']);
    bctoc_queue_floating($headings, $settings, $style, $title);
    return bctoc_build_toc($headings, $settings, $style, $title);
}

function bctoc_register_shortcode() {
    add_shortcode('brooklyn_click_table_of_contents', 'bctoc_shortcode_handler');
}
add_action('init', 'bctoc_register_shortcode');

/**
 * Per-post controls in the editor: turn auto-insert off for one post,
 * or force one style on one post.
 */
function bctoc_add_meta_box() {
    $settings = bctoc_get_settings();
    foreach ($settings['post_types'] as $post_type) {
        add_meta_box(
            'bctoc-post-settings',
            __('Table of Contents', 'brooklyn-click-table-of-contents'),
            'bctoc_render_meta_box',
            $post_type,
            'side',
            'default'
        );
    }
}
add_action('add_meta_boxes', 'bctoc_add_meta_box');

function bctoc_render_meta_box($post) {
    wp_nonce_field('bctoc_save_post_settings', 'bctoc_post_nonce');
    $disabled = get_post_meta($post->ID, '_bctoc_disable', true);
    $post_style = get_post_meta($post->ID, '_bctoc_style', true);
    ?>
    <p>
        <label>
            <input type="checkbox" name="bctoc_disable" value="1" <?php checked(!empty($disabled)); ?>>
            <?php esc_html_e('Do not auto-insert on this post', 'brooklyn-click-table-of-contents'); ?>
        </label>
    </p>
    <p>
        <label for="bctoc-post-style"><?php esc_html_e('Style for this post', 'brooklyn-click-table-of-contents'); ?></label><br>
        <select id="bctoc-post-style" name="bctoc_post_style" style="width:100%;">
            <option value="" <?php selected($post_style, ''); ?>><?php esc_html_e('Default / category style', 'brooklyn-click-table-of-contents'); ?></option>
            <?php foreach (bctoc_styles() as $slug => $info) : ?>
                <option value="<?php echo esc_attr($slug); ?>" <?php selected($post_style, $slug); ?>><?php echo esc_html($info['label']); ?></option>
            <?php endforeach; ?>
        </select>
    </p>
    <p class="description"><?php esc_html_e('Manual placement still works with the shortcode [brooklyn_click_table_of_contents].', 'brooklyn-click-table-of-contents'); ?></p>
    <?php
}

function bctoc_save_post_settings($post_id) {
    if (!isset($_POST['bctoc_post_nonce']) || !check_admin_referer('bctoc_save_post_settings', 'bctoc_post_nonce')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (wp_is_post_revision($post_id) || !current_user_can('edit_post', $post_id)) {
        return;
    }
    if (isset($_POST['bctoc_disable'])) {
        update_post_meta($post_id, '_bctoc_disable', 1);
    } else {
        delete_post_meta($post_id, '_bctoc_disable');
    }
    $post_style = isset($_POST['bctoc_post_style']) ? sanitize_text_field(wp_unslash($_POST['bctoc_post_style'])) : '';
    if ($post_style !== '' && isset(bctoc_styles()[$post_style])) {
        update_post_meta($post_id, '_bctoc_style', $post_style);
    } else {
        delete_post_meta($post_id, '_bctoc_style');
    }
}
add_action('save_post', 'bctoc_save_post_settings');

function bctoc_plugin_action_links($links) {
    $settings_link = '<a href="' . esc_url(admin_url('admin.php?page=bctoc-settings')) . '">'
        . esc_html__('Settings', 'brooklyn-click-table-of-contents') . '</a>';
    array_unshift($links, $settings_link);
    return $links;
}
add_filter('plugin_action_links_' . plugin_basename(__FILE__), 'bctoc_plugin_action_links');

function bctoc_plugin_row_meta($links, $file) {
    if ($file === plugin_basename(__FILE__)) {
        $links[] = '<a href="https://wordpress.org/support/plugin/brooklyn-click-table-of-contents/" target="_blank" rel="noopener">'
            . esc_html__('Support', 'brooklyn-click-table-of-contents') . '</a>';
    }
    return $links;
}
add_filter('plugin_row_meta', 'bctoc_plugin_row_meta', 10, 2);

function bctoc_admin_menu() {
    add_menu_page(
        __('Brooklyn Click Table of Contents', 'brooklyn-click-table-of-contents'),
        __('Brooklyn Click TOC', 'brooklyn-click-table-of-contents'),
        'manage_options',
        'bctoc-settings',
        'bctoc_settings_page',
        'dashicons-list-view',
        58
    );
    $tabs = array(
        'design'     => __('Design', 'brooklyn-click-table-of-contents'),
        'categories' => __('Categories', 'brooklyn-click-table-of-contents'),
        'display'    => __('Display', 'brooklyn-click-table-of-contents'),
        'advanced'   => __('Advanced', 'brooklyn-click-table-of-contents'),
        'floating'   => __('Floating', 'brooklyn-click-table-of-contents'),
    );
    foreach ($tabs as $tab => $label) {
        add_submenu_page(
            'bctoc-settings',
            $label,
            $label,
            'manage_options',
            'admin.php?page=bctoc-settings&tab=' . $tab
        );
    }
}
add_action('admin_menu', 'bctoc_admin_menu');

function bctoc_admin_enqueue($hook) {
    if (strpos($hook, 'bctoc-settings') === false) {
        return;
    }
    wp_enqueue_style('wp-color-picker');
    wp_enqueue_style('bctoc-frontend-style');
    wp_enqueue_style('bctoc-admin-style', BCTOC_URL . 'admin.css', array(), bctoc_asset_version('admin.css'));
    wp_enqueue_script('bctoc-admin-script', BCTOC_URL . 'admin.js', array('jquery', 'wp-color-picker'), bctoc_asset_version('admin.js'), true);
    wp_localize_script('bctoc-admin-script', 'bctocAdmin', array(
        'resetConfirm'  => __('Reset all Table of Contents settings to defaults?', 'brooklyn-click-table-of-contents'),
        'importConfirm' => __('Replace your current settings with the imported ones?', 'brooklyn-click-table-of-contents'),
        'sections'      => __('sections', 'brooklyn-click-table-of-contents'),
        'now'           => __('Now', 'brooklyn-click-table-of-contents'),
        'about'         => __('about', 'brooklyn-click-table-of-contents'),
        'min'           => __('min', 'brooklyn-click-table-of-contents'),
        'totalSuffix'   => __('min in total, section by section.', 'brooklyn-click-table-of-contents'),
        'problemText'   => __('What is your problem? Find it below, then jump straight to the fix.', 'brooklyn-click-table-of-contents'),
        'progressText'  => __('You are %1$s%% through — %2$s of %3$s sections done', 'brooklyn-click-table-of-contents'),
    ));
}
add_action('admin_enqueue_scripts', 'bctoc_admin_enqueue', 20);

function bctoc_export_settings() {
    if (!current_user_can('manage_options') || !check_admin_referer('bctoc_export_settings')) {
        wp_die(esc_html__('You do not have sufficient permissions to access this page.', 'brooklyn-click-table-of-contents'));
    }
    $json = wp_json_encode(bctoc_get_settings(), JSON_PRETTY_PRINT);
    header('Content-Type: application/json; charset=utf-8');
    header('Content-Disposition: attachment; filename="brooklyn-click-table-of-contents-settings.json"');
    echo $json; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON download of sanitized settings.
    exit;
}
add_action('admin_post_bctoc_export', 'bctoc_export_settings');

function bctoc_checkbox_field($settings, $key, $label, $help = '') {
    ?>
    <label class="bctoc-switch-row">
        <input type="hidden" name="bctoc_settings[<?php echo esc_attr($key); ?>]" value="0">
        <span class="bctoc-switch">
            <input type="checkbox" name="bctoc_settings[<?php echo esc_attr($key); ?>]" value="1"
                data-bctoc-setting="<?php echo esc_attr($key); ?>" <?php checked(!empty($settings[$key])); ?>>
            <span class="bctoc-switch-track" aria-hidden="true"></span>
        </span>
        <span><?php echo esc_html($label); ?>
            <?php if ($help !== '') : ?><small><?php echo esc_html($help); ?></small><?php endif; ?>
        </span>
    </label>
    <?php
}

function bctoc_settings_page() {
    if (!current_user_can('manage_options')) {
        wp_die(esc_html__('You do not have sufficient permissions to access this page.', 'brooklyn-click-table-of-contents'));
    }

    $notice = '';
    if (isset($_POST['bctoc_nonce']) && check_admin_referer('bctoc_save_settings', 'bctoc_nonce')) {
        if (isset($_POST['bctoc_reset'])) {
            update_option('bctoc_settings', bctoc_default_settings());
            $notice = __('Settings reset to defaults.', 'brooklyn-click-table-of-contents');
        } elseif (isset($_POST['bctoc_import'])) {
            $raw = isset($_POST['bctoc_import_json']) ? wp_unslash($_POST['bctoc_import_json']) : '';
            $decoded = is_string($raw) ? json_decode($raw, true) : null;
            if (is_array($decoded)) {
                update_option('bctoc_settings', bctoc_sanitize_settings($decoded));
                $notice = __('Settings imported.', 'brooklyn-click-table-of-contents');
            } else {
                $notice = __('Import failed: that is not valid settings JSON. Nothing was changed.', 'brooklyn-click-table-of-contents');
            }
        } elseif (isset($_POST['bctoc_save'])) {
            $input = isset($_POST['bctoc_settings']) && is_array($_POST['bctoc_settings'])
                ? wp_unslash($_POST['bctoc_settings']) // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized in bctoc_sanitize_settings().
                : array();
            update_option('bctoc_settings', bctoc_sanitize_settings($input));
            $notice = __('Settings saved.', 'brooklyn-click-table-of-contents');
        }
    }

    $settings = bctoc_get_settings();
    $active_tab = isset($_GET['tab']) ? sanitize_key(wp_unslash($_GET['tab'])) : 'design'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- tab choice only.
    if (!in_array($active_tab, array('design', 'categories', 'display', 'advanced', 'floating'), true)) {
        $active_tab = 'design';
    }
    $all_styles = bctoc_styles();
    $site_cats = bctoc_site_categories();
    $public_types = get_post_types(array('public' => true), 'objects');
    unset($public_types['attachment']);
    $export_url = wp_nonce_url(admin_url('admin-post.php?action=bctoc_export'), 'bctoc_export_settings');
    ?>
    <div class="wrap bctoc-settings-wrap">
        <form method="post" id="bctoc-settings-form">
            <?php wp_nonce_field('bctoc_save_settings', 'bctoc_nonce'); ?>
        <div class="bctoc-hero">
            <div class="bctoc-hero-main">
                <h1><?php esc_html_e('Brooklyn Click Table of Contents', 'brooklyn-click-table-of-contents'); ?>
                    <span class="bctoc-version">v<?php echo esc_html(BCTOC_VERSION); ?></span></h1>
                <p><?php esc_html_e('The journey table of contents: real reading times, green progress checks, a style per category, and a live preview for every change.', 'brooklyn-click-table-of-contents'); ?></p>
                <p class="bctoc-hero-shortcode"><code>[brooklyn_click_table_of_contents]</code>
                    <button type="button" class="button bctoc-copy-shortcode"><?php esc_html_e('Copy shortcode', 'brooklyn-click-table-of-contents'); ?></button>
                    <a class="bctoc-review-btn" href="https://wordpress.org/support/plugin/brooklyn-click-table-of-contents/reviews/#new-post" target="_blank" rel="noopener">&#9733; <?php esc_html_e('Leave a review', 'brooklyn-click-table-of-contents'); ?></a> <a class="bctoc-guide-btn" href="http://www.brooklynclick.com/wordpress-plugins/BC-TOC-guidelines.html" target="_blank" rel="noopener"><?php esc_html_e('Live demo &amp; guide', 'brooklyn-click-table-of-contents'); ?></a></p>
            </div>
            <div class="bctoc-hero-side">
                <div class="bctoc-preview-setting">
                    <span class="bctoc-preview-setting-label"><?php esc_html_e('Live preview', 'brooklyn-click-table-of-contents'); ?></span>
                    <?php bctoc_checkbox_field($settings, 'show_preview', __('Show', 'brooklyn-click-table-of-contents'), __('Hide to use the full width.', 'brooklyn-click-table-of-contents')); ?>
                </div>
            <div class="bctoc-hero-cards">
                <div class="bctoc-stat"><strong><?php echo esc_html($all_styles[$settings['style']]['label']); ?></strong><span><?php esc_html_e('Default style', 'brooklyn-click-table-of-contents'); ?></span></div>
                <div class="bctoc-stat"><strong><?php echo !empty($settings['auto_insert']) ? esc_html__('On', 'brooklyn-click-table-of-contents') : esc_html__('Off', 'brooklyn-click-table-of-contents'); ?></strong><span><?php esc_html_e('Auto-insert', 'brooklyn-click-table-of-contents'); ?></span></div>
                <div class="bctoc-stat"><strong><?php echo esc_html(number_format_i18n(count($settings['category_styles']))); ?></strong><span><?php esc_html_e('Category styles', 'brooklyn-click-table-of-contents'); ?></span></div>
                <div class="bctoc-stat"><strong><?php echo $settings['sequence'] === 'flat' ? esc_html__('Flat', 'brooklyn-click-table-of-contents') : esc_html__('Nested', 'brooklyn-click-table-of-contents'); ?></strong><span><?php esc_html_e('H3-H6 sequence', 'brooklyn-click-table-of-contents'); ?></span></div>
            </div>
            </div>
        </div>
        <?php if ($notice !== '') : ?>
            <div class="notice notice-success is-dismissible"><p><?php echo esc_html($notice); ?></p></div>
        <?php endif; ?>

            <div class="bctoc-admin-layout<?php echo empty($settings['show_preview']) ? ' bctoc-no-preview' : ''; ?>">
                <div class="bctoc-admin-main">
                    <div class="bctoc-tabs" role="tablist" aria-label="<?php esc_attr_e('Settings sections', 'brooklyn-click-table-of-contents'); ?>">
                        <button type="button" class="bctoc-tab<?php echo $active_tab === 'design' ? ' is-active' : ''; ?>" role="tab" aria-selected="<?php echo $active_tab === 'design' ? 'true' : 'false'; ?>" data-tab="design"><span class="bctoc-tab-icon dashicons dashicons-art" aria-hidden="true"></span><span class="bctoc-tab-text"><strong><?php esc_html_e('Design', 'brooklyn-click-table-of-contents'); ?></strong><small><?php esc_html_e('7 styles and colours', 'brooklyn-click-table-of-contents'); ?></small></span><span class="bctoc-tab-num" aria-hidden="true">01</span><span class="bctoc-tab-open"><?php esc_html_e('Open now', 'brooklyn-click-table-of-contents'); ?></span></button>
                        <button type="button" class="bctoc-tab<?php echo $active_tab === 'categories' ? ' is-active' : ''; ?>" role="tab" aria-selected="<?php echo $active_tab === 'categories' ? 'true' : 'false'; ?>" data-tab="categories"><span class="bctoc-tab-icon dashicons dashicons-category" aria-hidden="true"></span><span class="bctoc-tab-text"><strong><?php esc_html_e('Categories', 'brooklyn-click-table-of-contents'); ?></strong><small><?php esc_html_e('Style per category', 'brooklyn-click-table-of-contents'); ?></small></span><span class="bctoc-tab-num" aria-hidden="true">02</span><span class="bctoc-tab-open"><?php esc_html_e('Open now', 'brooklyn-click-table-of-contents'); ?></span></button>
                        <button type="button" class="bctoc-tab<?php echo $active_tab === 'display' ? ' is-active' : ''; ?>" role="tab" aria-selected="<?php echo $active_tab === 'display' ? 'true' : 'false'; ?>" data-tab="display"><span class="bctoc-tab-icon dashicons dashicons-visibility" aria-hidden="true"></span><span class="bctoc-tab-text"><strong><?php esc_html_e('Display', 'brooklyn-click-table-of-contents'); ?></strong><small><?php esc_html_e('Headings and sequence', 'brooklyn-click-table-of-contents'); ?></small></span><span class="bctoc-tab-num" aria-hidden="true">03</span><span class="bctoc-tab-open"><?php esc_html_e('Open now', 'brooklyn-click-table-of-contents'); ?></span></button>
                        <button type="button" class="bctoc-tab<?php echo $active_tab === 'advanced' ? ' is-active' : ''; ?>" role="tab" aria-selected="<?php echo $active_tab === 'advanced' ? 'true' : 'false'; ?>" data-tab="advanced"><span class="bctoc-tab-icon dashicons dashicons-admin-tools" aria-hidden="true"></span><span class="bctoc-tab-text"><strong><?php esc_html_e('Advanced', 'brooklyn-click-table-of-contents'); ?></strong><small><?php esc_html_e('Progress, export, reset', 'brooklyn-click-table-of-contents'); ?></small></span><span class="bctoc-tab-num" aria-hidden="true">04</span><span class="bctoc-tab-open"><?php esc_html_e('Open now', 'brooklyn-click-table-of-contents'); ?></span></button>
                        <button type="button" class="bctoc-tab<?php echo $active_tab === 'floating' ? ' is-active' : ''; ?>" role="tab" aria-selected="<?php echo $active_tab === 'floating' ? 'true' : 'false'; ?>" data-tab="floating"><span class="bctoc-tab-icon dashicons dashicons-move" aria-hidden="true"></span><span class="bctoc-tab-text"><strong><?php esc_html_e('Floating', 'brooklyn-click-table-of-contents'); ?></strong><small><?php esc_html_e('Rail, Dock or Orb', 'brooklyn-click-table-of-contents'); ?></small></span><span class="bctoc-tab-num" aria-hidden="true">05</span><span class="bctoc-tab-open"><?php esc_html_e('Open now', 'brooklyn-click-table-of-contents'); ?></span></button>
                    </div>

                    <div class="bctoc-panel<?php echo $active_tab === 'design' ? ' is-active' : ''; ?>" id="bctoc-panel-design" role="tabpanel"<?php echo $active_tab === 'design' ? '' : ' hidden'; ?>>
                        <h2><?php esc_html_e('Default style', 'brooklyn-click-table-of-contents'); ?></h2>
                        <p><?php esc_html_e('Used on every post that has no category style and no per-post style.', 'brooklyn-click-table-of-contents'); ?></p>
                        <div class="bctoc-style-cards">
                            <?php foreach ($all_styles as $slug => $info) : ?>
                                <label class="bctoc-style-card <?php echo $settings['style'] === $slug ? 'is-selected' : ''; ?>">
                                    <input type="radio" name="bctoc_settings[style]" value="<?php echo esc_attr($slug); ?>"
                                        data-bctoc-setting="style" <?php checked($settings['style'], $slug); ?>>
                                    <span class="bctoc-selected-badge" aria-hidden="true">&#10003; <?php esc_html_e('Selected', 'brooklyn-click-table-of-contents'); ?></span>
                                    <span class="bctoc-thumb bctoc-thumb-<?php echo esc_attr($slug); ?>" aria-hidden="true">
                                        <span class="bctoc-thumb-head"></span>
                                        <span class="bctoc-thumb-row is-done"><b>&#10003;</b><i></i><em>1 min</em></span>
                                        <span class="bctoc-thumb-row is-now"><b>02</b><i></i><em>2 min</em></span>
                                        <span class="bctoc-thumb-row"><b>03</b><i></i><em>1 min</em></span>
                                        <span class="bctoc-thumb-row is-sub"><b>3.1</b><i></i><em>1 min</em></span>
                                    </span>
                                    <span class="bctoc-style-name"><?php echo esc_html($info['label']); ?></span>
                                    <span class="bctoc-style-desc"><?php echo esc_html($info['desc']); ?></span>
                                    <?php if (!empty($info['best'])) : ?><span class="bctoc-best-chip"><?php esc_html_e('Best for', 'brooklyn-click-table-of-contents'); ?>: <?php echo esc_html($info['best']); ?></span><?php endif; ?>
                                </label>
                            <?php endforeach; ?>
                        </div>
                        <table class="form-table" role="presentation">
                            <tr>
                                <th scope="row"><label for="bctoc-accent"><?php esc_html_e('Accent colour', 'brooklyn-click-table-of-contents'); ?></label></th>
                                <td><input type="text" id="bctoc-accent" class="bctoc-color-field" name="bctoc_settings[accent]"
                                    value="<?php echo esc_attr($settings['accent']); ?>" data-bctoc-setting="accent"></td>
                            </tr>
                            <tr>
                                <th scope="row"><label for="bctoc-title"><?php esc_html_e('Title', 'brooklyn-click-table-of-contents'); ?></label></th>
                                <td><input type="text" id="bctoc-title" name="bctoc_settings[title]"
                                    value="<?php echo esc_attr($settings['title']); ?>" data-bctoc-setting="title"></td>
                            </tr>
                            <tr>
                                <th scope="row"><label for="bctoc-journey-title"><?php esc_html_e('Journey title', 'brooklyn-click-table-of-contents'); ?></label></th>
                                <td><input type="text" id="bctoc-journey-title" name="bctoc_settings[journey_title]"
                                    value="<?php echo esc_attr($settings['journey_title']); ?>" data-bctoc-setting="journey_title">
                                    <small><?php esc_html_e('Used only by the Journey style.', 'brooklyn-click-table-of-contents'); ?></small></td>
                            </tr>
                            <tr>
                                <th scope="row"><label for="bctoc-font-size"><?php esc_html_e('Text size', 'brooklyn-click-table-of-contents'); ?></label></th>
                                <td><input type="range" id="bctoc-font-size" name="bctoc_settings[font_size]" min="12" max="22" step="1"
                                    value="<?php echo esc_attr($settings['font_size']); ?>" data-bctoc-setting="font_size">
                                    <output id="bctoc-font-size-out"><?php echo esc_html($settings['font_size']); ?>px</output></td>
                            </tr>
                            <tr>
                                <th scope="row"><label for="bctoc-radius"><?php esc_html_e('Corner roundness', 'brooklyn-click-table-of-contents'); ?></label></th>
                                <td><input type="range" id="bctoc-radius" name="bctoc_settings[radius]" min="0" max="32" step="1"
                                    value="<?php echo esc_attr($settings['radius']); ?>" data-bctoc-setting="radius">
                                    <output id="bctoc-radius-out"><?php echo esc_html($settings['radius']); ?>px</output></td>
                            </tr>
                            <tr>
                                <th scope="row"><?php esc_html_e('Section count', 'brooklyn-click-table-of-contents'); ?></th>
                                <td><?php bctoc_checkbox_field($settings, 'show_count', __('Show "8 sections" in the header', 'brooklyn-click-table-of-contents')); ?></td>
                            </tr>
                        </table>
                    </div>

                    <div class="bctoc-panel<?php echo $active_tab === 'categories' ? ' is-active' : ''; ?>" id="bctoc-panel-categories" role="tabpanel"<?php echo $active_tab === 'categories' ? '' : ' hidden'; ?>>
                        <h2><?php esc_html_e('Style by category', 'brooklyn-click-table-of-contents'); ?></h2>
                        <p><?php esc_html_e('These are the categories on this website, read live from Posts > Categories. A post uses the style of its first matching category. Leave a category on Default style to use the design above.', 'brooklyn-click-table-of-contents'); ?></p>
                        <?php if (empty($site_cats)) : ?>
                            <p><strong><?php esc_html_e('No categories on this site yet.', 'brooklyn-click-table-of-contents'); ?></strong>
                            <?php esc_html_e('Go to Posts > Categories, add a category, then come back here.', 'brooklyn-click-table-of-contents'); ?></p>
                        <?php else : ?>
                            <table class="form-table bctoc-cat-table" role="presentation">
                                <?php foreach ($site_cats as $cat) :
                                    $current = isset($settings['category_styles'][$cat['slug']]) ? $settings['category_styles'][$cat['slug']] : '';
                                    ?>
                                    <tr>
                                        <th scope="row"><?php echo esc_html($cat['name']); ?>
                                            <small>(<?php echo esc_html(sprintf(_n('%d post', '%d posts', $cat['count'], 'brooklyn-click-table-of-contents'), $cat['count'])); ?>)</small></th>
                                        <td>
                                            <select name="bctoc_settings[category_styles][<?php echo esc_attr($cat['slug']); ?>]"
                                                aria-label="<?php echo esc_attr(sprintf(__('Style for %s', 'brooklyn-click-table-of-contents'), $cat['name'])); ?>">
                                                <option value="" <?php selected($current, ''); ?>><?php esc_html_e('Default style', 'brooklyn-click-table-of-contents'); ?></option>
                                                <?php foreach ($all_styles as $slug => $info) : ?>
                                                    <option value="<?php echo esc_attr($slug); ?>" <?php selected($current, $slug); ?>><?php echo esc_html($info['label']); ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </table>
                        <?php endif; ?>
                    </div>

                    <div class="bctoc-panel<?php echo $active_tab === 'display' ? ' is-active' : ''; ?>" id="bctoc-panel-display" role="tabpanel"<?php echo $active_tab === 'display' ? '' : ' hidden'; ?>>
                        <h2><?php esc_html_e('Display', 'brooklyn-click-table-of-contents'); ?></h2>
                        <?php bctoc_checkbox_field($settings, 'auto_insert', __('Auto-insert on posts', 'brooklyn-click-table-of-contents'), __('Off means shortcode only: [brooklyn_click_table_of_contents]. If the shortcode is already in a post, the automatic copy is skipped, so readers never see two.', 'brooklyn-click-table-of-contents')); ?>
                        <table class="form-table" role="presentation">
                            <tr>
                                <th scope="row"><label for="bctoc-position"><?php esc_html_e('Position', 'brooklyn-click-table-of-contents'); ?></label></th>
                                <td>
                                    <select id="bctoc-position" name="bctoc_settings[position]">
                                        <option value="top" <?php selected($settings['position'], 'top'); ?>><?php esc_html_e('Top of content', 'brooklyn-click-table-of-contents'); ?></option>
                                        <option value="before_first" <?php selected($settings['position'], 'before_first'); ?>><?php esc_html_e('Before first heading', 'brooklyn-click-table-of-contents'); ?></option>
                                        <option value="after_first" <?php selected($settings['position'], 'after_first'); ?>><?php esc_html_e('After first heading', 'brooklyn-click-table-of-contents'); ?></option>
                                        <option value="bottom" <?php selected($settings['position'], 'bottom'); ?>><?php esc_html_e('Bottom of content', 'brooklyn-click-table-of-contents'); ?></option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row"><?php esc_html_e('Post types', 'brooklyn-click-table-of-contents'); ?></th>
                                <td>
                                    <?php foreach ($public_types as $type) : ?>
                                        <label class="bctoc-check-inline">
                                            <input type="checkbox" name="bctoc_settings[post_types][]" value="<?php echo esc_attr($type->name); ?>"
                                                <?php checked(in_array($type->name, $settings['post_types'], true)); ?>>
                                            <?php echo esc_html($type->labels->singular_name); ?>
                                        </label>
                                    <?php endforeach; ?>
                                    <small><?php esc_html_e('Auto-insert only. The shortcode works anywhere you place it.', 'brooklyn-click-table-of-contents'); ?></small>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row"><?php esc_html_e('Heading levels', 'brooklyn-click-table-of-contents'); ?></th>
                                <td>
                                    <?php for ($level = 2; $level <= 6; $level++) : ?>
                                        <label class="bctoc-check-inline">
                                            <input type="checkbox" name="bctoc_settings[levels][]" value="<?php echo esc_attr($level); ?>"
                                                <?php checked(in_array($level, $settings['levels'], true)); ?>>
                                            H<?php echo esc_html($level); ?>
                                        </label>
                                    <?php endfor; ?>
                                    <small><?php esc_html_e('H1 is always excluded, it is the post title. Add class no-toc to any heading to skip it.', 'brooklyn-click-table-of-contents'); ?></small>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row"><label for="bctoc-sequence"><?php esc_html_e('H3-H6 sequence', 'brooklyn-click-table-of-contents'); ?></label></th>
                                <td>
                                    <select id="bctoc-sequence" name="bctoc_settings[sequence]" data-bctoc-setting="sequence">
                                        <option value="nested" <?php selected($settings['sequence'], 'nested'); ?>><?php esc_html_e('Nested under H2 (03, then 03.1, 03.2)', 'brooklyn-click-table-of-contents'); ?></option>
                                        <option value="flat" <?php selected($settings['sequence'], 'flat'); ?>><?php esc_html_e('Same as H2, flat sequence (01, 02, 03, 04)', 'brooklyn-click-table-of-contents'); ?></option>
                                    </select>
                                    <small><?php esc_html_e('Nested groups H3-H6 under their H2. Flat shows every heading the same size and number style as H2, in article order.', 'brooklyn-click-table-of-contents'); ?></small>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row"><label for="bctoc-min-headings"><?php esc_html_e('Minimum headings', 'brooklyn-click-table-of-contents'); ?></label></th>
                                <td><input type="number" id="bctoc-min-headings" name="bctoc_settings[min_headings]" min="1" max="20"
                                    value="<?php echo esc_attr($settings['min_headings']); ?>">
                                    <small><?php esc_html_e('No table of contents below this many headings.', 'brooklyn-click-table-of-contents'); ?></small></td>
                            </tr>
                            <tr>
                                <th scope="row"><label for="bctoc-scroll-offset"><?php esc_html_e('Sticky header offset (px)', 'brooklyn-click-table-of-contents'); ?></label></th>
                                <td><input type="number" id="bctoc-scroll-offset" name="bctoc_settings[scroll_offset]" min="0" max="300"
                                    value="<?php echo esc_attr($settings['scroll_offset']); ?>">
                                    <small><?php esc_html_e('Space left above a heading after a jump, so a sticky header does not cover it.', 'brooklyn-click-table-of-contents'); ?></small></td>
                            </tr>
                        </table>
                        <?php bctoc_checkbox_field($settings, 'show_time', __('Show real reading time', 'brooklyn-click-table-of-contents'), __('Counted from the words in each section, not guessed.', 'brooklyn-click-table-of-contents')); ?>
                        <table class="form-table" role="presentation">
                            <tr>
                                <th scope="row"><label for="bctoc-wpm"><?php esc_html_e('Reading speed (words per minute)', 'brooklyn-click-table-of-contents'); ?></label></th>
                                <td><input type="number" id="bctoc-wpm" name="bctoc_settings[words_per_minute]" min="100" max="400" step="10"
                                    value="<?php echo esc_attr($settings['words_per_minute']); ?>"></td>
                            </tr>
                        </table>
                        <?php bctoc_checkbox_field($settings, 'show_tags', __('Show task tags', 'brooklyn-click-table-of-contents'), __('Learn / Try / Fix / Check / Finish, only when the heading itself earns the tag.', 'brooklyn-click-table-of-contents')); ?>
                        <?php bctoc_checkbox_field($settings, 'enable_toggle', __('Show collapse button', 'brooklyn-click-table-of-contents')); ?>
                        <?php bctoc_checkbox_field($settings, 'start_collapsed', __('Start collapsed', 'brooklyn-click-table-of-contents')); ?>

                    </div>

                    <div class="bctoc-panel<?php echo $active_tab === 'floating' ? ' is-active' : ''; ?>" id="bctoc-panel-floating" role="tabpanel"<?php echo $active_tab === 'floating' ? '' : ' hidden'; ?>>
                        <h2><?php esc_html_e('Floating design', 'brooklyn-click-table-of-contents'); ?></h2>
                        <p><?php esc_html_e('Five floating designs, not one plain button. No heading text sits on the floating button. Readers jump to a section from anywhere in the article, with green checks and real times.', 'brooklyn-click-table-of-contents'); ?></p>
                        <?php bctoc_checkbox_field($settings, 'floating_enabled', __('Show floating TOC', 'brooklyn-click-table-of-contents'), __('Appears after the reader scrolls. Works with the in-article table of contents, or alone.', 'brooklyn-click-table-of-contents')); ?>
                        <div class="bctoc-style-cards bctoc-floating-cards">
                            <?php foreach (bctoc_floating_designs() as $slug => $info) : ?>
                                <label class="bctoc-style-card bctoc-floating-card <?php echo $settings['floating_style'] === $slug ? 'is-selected' : ''; ?>">
                                    <input type="radio" name="bctoc_settings[floating_style]" value="<?php echo esc_attr($slug); ?>"
                                        data-bctoc-setting="floating_style" <?php checked($settings['floating_style'], $slug); ?>>
                                    <span class="bctoc-selected-badge" aria-hidden="true">&#10003; <?php esc_html_e('Selected', 'brooklyn-click-table-of-contents'); ?></span>
                                    <span class="bctoc-float-thumb bctoc-float-thumb-<?php echo esc_attr($slug); ?>" aria-hidden="true">
                                        <i></i><i></i><i></i><i></i><i></i>
                                    </span>
                                    <span class="bctoc-style-name"><?php echo esc_html($info['label']); ?></span>
                                    <span class="bctoc-style-desc"><?php echo esc_html($info['why']); ?></span>
                                    <span class="bctoc-best-chip"><?php esc_html_e('Best for', 'brooklyn-click-table-of-contents'); ?>: <?php echo esc_html($info['best']); ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                        <h3><?php esc_html_e('Floating size and customize', 'brooklyn-click-table-of-contents'); ?></h3>
                        <div class="bctoc-customize-grid">
                            <div class="bctoc-customize-card">
                                <label for="bctoc-floating-size"><strong><?php esc_html_e('Floating size', 'brooklyn-click-table-of-contents'); ?></strong>
                                <output id="bctoc-floating-size-out"><?php echo esc_html($settings['floating_size']); ?>%</output></label>
                                <input type="range" id="bctoc-floating-size" name="bctoc_settings[floating_size]" min="80" max="140" step="5"
                                    value="<?php echo esc_attr($settings['floating_size']); ?>" data-bctoc-output="bctoc-floating-size-out" data-bctoc-suffix="%">
                                <small><?php esc_html_e('Small 80% to Extra large 140%. Scales the selected floating design.', 'brooklyn-click-table-of-contents'); ?></small>
                            </div>
                            <div class="bctoc-customize-card" data-bctoc-customize-for="ribbon">
                                <strong><?php esc_html_e('Bookmark Ribbon', 'brooklyn-click-table-of-contents'); ?></strong>
                                <label for="bctoc-ribbon-width"><?php esc_html_e('Ribbon width', 'brooklyn-click-table-of-contents'); ?>
                                <output id="bctoc-ribbon-width-out"><?php echo esc_html($settings['ribbon_width']); ?>px</output></label>
                                <input type="range" id="bctoc-ribbon-width" name="bctoc_settings[ribbon_width]" min="44" max="84" step="2"
                                    value="<?php echo esc_attr($settings['ribbon_width']); ?>" data-bctoc-output="bctoc-ribbon-width-out" data-bctoc-suffix="px">
                                <label for="bctoc-ribbon-length"><?php esc_html_e('Ribbon length', 'brooklyn-click-table-of-contents'); ?>
                                <output id="bctoc-ribbon-length-out"><?php echo esc_html($settings['ribbon_length']); ?>px</output></label>
                                <input type="range" id="bctoc-ribbon-length" name="bctoc_settings[ribbon_length]" min="90" max="220" step="5"
                                    value="<?php echo esc_attr($settings['ribbon_length']); ?>" data-bctoc-output="bctoc-ribbon-length-out" data-bctoc-suffix="px">
                                <span class="bctoc-swatch-label"><?php esc_html_e('Ribbon colour', 'brooklyn-click-table-of-contents'); ?></span>
                                <span class="bctoc-swatches">
                                <?php foreach (array('purple', 'emerald', 'crimson', 'gold', 'midnight') as $ribbon_colour) : ?>
                                    <label class="bctoc-swatch bctoc-swatch-<?php echo esc_attr($ribbon_colour); ?>" title="<?php echo esc_attr(ucfirst($ribbon_colour)); ?>">
                                        <input type="radio" name="bctoc_settings[ribbon_color]" value="<?php echo esc_attr($ribbon_colour); ?>" <?php checked($settings['ribbon_color'], $ribbon_colour); ?>>
                                        <span aria-hidden="true"></span><em><?php echo esc_html(ucfirst($ribbon_colour)); ?></em>
                                    </label>
                                <?php endforeach; ?>
                                </span>
                                <?php bctoc_checkbox_field($settings, 'ribbon_percent', __('Show percent medallion', 'brooklyn-click-table-of-contents')); ?>
                            </div>
                            <div class="bctoc-customize-card" data-bctoc-customize-for="rail">
                                <label for="bctoc-rail-dot-size"><strong><?php esc_html_e('Journey Rail station dots', 'brooklyn-click-table-of-contents'); ?></strong>
                                <output id="bctoc-rail-dot-size-out"><?php echo esc_html($settings['rail_dot_size']); ?>px</output></label>
                                <input type="range" id="bctoc-rail-dot-size" name="bctoc_settings[rail_dot_size]" min="10" max="22" step="1"
                                    value="<?php echo esc_attr($settings['rail_dot_size']); ?>" data-bctoc-output="bctoc-rail-dot-size-out" data-bctoc-suffix="px">
                            </div>
                            <div class="bctoc-customize-card" data-bctoc-customize-for="bar">
                                <label for="bctoc-bar-height"><strong><?php esc_html_e('Journey Bar height', 'brooklyn-click-table-of-contents'); ?></strong>
                                <output id="bctoc-bar-height-out"><?php echo esc_html($settings['bar_height']); ?>px</output></label>
                                <input type="range" id="bctoc-bar-height" name="bctoc_settings[bar_height]" min="8" max="24" step="1"
                                    value="<?php echo esc_attr($settings['bar_height']); ?>" data-bctoc-output="bctoc-bar-height-out" data-bctoc-suffix="px">
                            </div>
                        </div>
                        <table class="form-table" role="presentation">
                            <tr>
                                <th scope="row"><label for="bctoc-floating-position"><?php esc_html_e('Floating position', 'brooklyn-click-table-of-contents'); ?></label></th>
                                <td><select id="bctoc-floating-position" name="bctoc_settings[floating_position]">
                                    <option value="bottom-right" <?php selected($settings['floating_position'], 'bottom-right'); ?>><?php esc_html_e('Right side', 'brooklyn-click-table-of-contents'); ?></option>
                                    <option value="bottom-left" <?php selected($settings['floating_position'], 'bottom-left'); ?>><?php esc_html_e('Left side', 'brooklyn-click-table-of-contents'); ?></option>
                                </select>
                                <small><?php esc_html_e('Reading Dock and Journey Bar stay centred at the bottom. Bookmark Ribbon hangs from the chosen top corner.', 'brooklyn-click-table-of-contents'); ?></small></td>
                            </tr>
                            <tr>
                                <th scope="row"><label for="bctoc-floating-mode"><?php esc_html_e('Floating with in-article TOC', 'brooklyn-click-table-of-contents'); ?></label></th>
                                <td><select id="bctoc-floating-mode" name="bctoc_settings[floating_mode]">
                                    <option value="together" <?php selected($settings['floating_mode'], 'together'); ?>><?php esc_html_e('Together: in-article plus floating', 'brooklyn-click-table-of-contents'); ?></option>
                                    <option value="only" <?php selected($settings['floating_mode'], 'only'); ?>><?php esc_html_e('Floating only, no in-article TOC', 'brooklyn-click-table-of-contents'); ?></option>
                                </select></td>
                            </tr>
                            <tr>
                                <th scope="row"><label for="bctoc-floating-show-after"><?php esc_html_e('Show after scrolling (px)', 'brooklyn-click-table-of-contents'); ?></label></th>
                                <td><input type="number" id="bctoc-floating-show-after" name="bctoc_settings[floating_show_after]" min="0" max="2000" step="50"
                                    value="<?php echo esc_attr($settings['floating_show_after']); ?>"></td>
                            </tr>
                        </table>
                    </div>

                    <div class="bctoc-panel<?php echo $active_tab === 'advanced' ? ' is-active' : ''; ?>" id="bctoc-panel-advanced" role="tabpanel"<?php echo $active_tab === 'advanced' ? '' : ' hidden'; ?>>
                        <h2><?php esc_html_e('Advanced', 'brooklyn-click-table-of-contents'); ?></h2>
                        <div class="bctoc-compare">
                            <h3><?php esc_html_e('Built to beat the plain TOC plugins', 'brooklyn-click-table-of-contents'); ?></h3>
                            <ul>
                                <li><?php esc_html_e('Real reading time per section, counted from your words. Plain plugins guess or show nothing.', 'brooklyn-click-table-of-contents'); ?></li>
                                <li><?php esc_html_e('Journey progress with green checks and a Now marker, so readers finish the article.', 'brooklyn-click-table-of-contents'); ?></li>
                                <li><?php esc_html_e('A different style per category, plus per-post control. Plain plugins give one look for the whole site.', 'brooklyn-click-table-of-contents'); ?></li>
                                <li><?php esc_html_e('Nested H3 sequence (03.1) or flat same-as-H2, your choice, with a live preview for every setting.', 'brooklyn-click-table-of-contents'); ?></li>
                                <li><?php esc_html_e('Assets load only on posts with a table of contents, and no jQuery on the frontend.', 'brooklyn-click-table-of-contents'); ?></li>
                            </ul>
                        </div>
                        <?php bctoc_checkbox_field($settings, 'remember_progress', __('Remember my progress', 'brooklyn-click-table-of-contents'), __('Green checks survive a page refresh. Stored only in the reader\'s own browser, nothing is sent anywhere.', 'brooklyn-click-table-of-contents')); ?>
                        <h3><?php esc_html_e('Export / import', 'brooklyn-click-table-of-contents'); ?></h3>
                        <p>
                            <a class="button" href="<?php echo esc_url($export_url); ?>"><?php esc_html_e('Export settings (JSON)', 'brooklyn-click-table-of-contents'); ?></a>
                        </p>
                        <p>
                            <label for="bctoc-import-json"><?php esc_html_e('Paste exported settings JSON to import:', 'brooklyn-click-table-of-contents'); ?></label><br>
                            <textarea id="bctoc-import-json" name="bctoc_import_json" rows="5" class="large-text code"></textarea>
                        </p>
                        <p>
                            <button type="submit" class="button" name="bctoc_import" value="1" id="bctoc-import-btn"><?php esc_html_e('Import settings', 'brooklyn-click-table-of-contents'); ?></button>
                            <button type="submit" class="button bctoc-danger" name="bctoc_reset" value="1" id="bctoc-reset-btn"><?php esc_html_e('Reset to defaults', 'brooklyn-click-table-of-contents'); ?></button>
                        </p>
                        <p class="description"><?php esc_html_e('Deleting the plugin removes its settings and per-post choices. Deactivating keeps them.', 'brooklyn-click-table-of-contents'); ?></p>
                    </div>

                    <p class="submit bctoc-save-row">
                        <button type="submit" class="button button-primary" name="bctoc_save" value="1"><?php esc_html_e('Save Settings', 'brooklyn-click-table-of-contents'); ?></button>
                    </p>
                </div>

                <aside class="bctoc-preview-wrap" aria-label="<?php esc_attr_e('Live preview', 'brooklyn-click-table-of-contents'); ?>">
                    <div class="bctoc-preview-head">
                        <strong><?php esc_html_e('Live preview', 'brooklyn-click-table-of-contents'); ?></strong>
                        <span class="bctoc-preview-toggle">
                            <button type="button" class="is-active" data-preview-width="article"><?php esc_html_e('Article', 'brooklyn-click-table-of-contents'); ?></button>
                            <button type="button" data-preview-width="phone"><?php esc_html_e('Phone', 'brooklyn-click-table-of-contents'); ?></button>
                        </span>
                    </div>
                    <div class="bctoc-preview-stage" id="bctoc-preview-stage">
                        <div id="bctoc-live-preview"></div>
                    </div>
                    <p class="description"><?php esc_html_e('Sample article. Click a section in the preview to see the green checks. Real times on your site are counted from each section\'s words.', 'brooklyn-click-table-of-contents'); ?></p>
                </aside>
            </div>
        </form>
        <section class="bctoc-dashboard-bottom">
            <div class="bctoc-before-after">
                            <h3><?php esc_html_e('Before vs After', 'brooklyn-click-table-of-contents'); ?></h3>
                            <div class="bctoc-ba-grid">
                                <div class="bctoc-ba-before">
                                    <span class="bctoc-ba-label"><?php esc_html_e('Before: plain TOC plugin', 'brooklyn-click-table-of-contents'); ?></span>
                                    <div class="bctoc-ba-plain">
                                        <strong><?php esc_html_e('Contents', 'brooklyn-click-table-of-contents'); ?></strong>
                                        <span>1. What Is a Table of Contents?</span>
                                        <span>2. Why Readers Skip Long Articles</span>
                                        <span>3. How Jump Links Help Google</span>
                                        <span>4. Common Mistakes to Avoid</span>
                                    </div>
                                </div>
                                <div class="bctoc-ba-arrow" aria-hidden="true">&#8594;</div>
                                <div class="bctoc-ba-after">
                                    <span class="bctoc-ba-label is-after"><?php esc_html_e('After: Brooklyn Click TOC', 'brooklyn-click-table-of-contents'); ?></span>
                                    <div class="bctoc-ba-journey">
                                        <div class="bctoc-ba-journey-head"><?php esc_html_e('Your Reading Journey', 'brooklyn-click-table-of-contents'); ?> <em>4 <?php esc_html_e('sections', 'brooklyn-click-table-of-contents'); ?></em></div>
                                        <span class="is-done"><b>&#10003;</b> What Is a Table of Contents? <em>about 1 min</em></span>
                                        <span class="is-done"><b>&#10003;</b> Why Readers Skip Long Articles <em>about 4 min</em></span>
                                        <span class="is-now"><b>03</b> How Jump Links Help Google <em>about 2 min</em> <strong><?php esc_html_e('Now', 'brooklyn-click-table-of-contents'); ?></strong></span>
                                        <span><b>04</b> Common Mistakes to Avoid <em>about 3 min</em></span>
                                    </div>
                                </div>
                            </div>
                            <div class="bctoc-feature-cards">
                                <div class="bctoc-feature-card"><span class="bctoc-feature-icon dashicons dashicons-clock" aria-hidden="true"></span>
                                    <strong><?php esc_html_e('Real reading times', 'brooklyn-click-table-of-contents'); ?></strong>
                                    <p><?php esc_html_e('Counted from each section’s own words — a long section never claims to take one minute.', 'brooklyn-click-table-of-contents'); ?></p></div>
                                <div class="bctoc-feature-card"><span class="bctoc-feature-icon dashicons dashicons-yes-alt" aria-hidden="true"></span>
                                    <strong><?php esc_html_e('Green progress checks', 'brooklyn-click-table-of-contents'); ?></strong>
                                    <p><?php esc_html_e('Finished sections turn green and stay green, with a clear Now marker on the current one.', 'brooklyn-click-table-of-contents'); ?></p></div>
                                <div class="bctoc-feature-card"><span class="bctoc-feature-icon dashicons dashicons-category" aria-hidden="true"></span>
                                    <strong><?php esc_html_e('A style per category', 'brooklyn-click-table-of-contents'); ?></strong>
                                    <p><?php esc_html_e('Tutorials can look like a lesson plan while news stays minimal — 7 styles, not one grey box.', 'brooklyn-click-table-of-contents'); ?></p></div>
                                <div class="bctoc-feature-card"><span class="bctoc-feature-icon dashicons dashicons-visibility" aria-hidden="true"></span>
                                    <strong><?php esc_html_e('Live preview, Show or Hide', 'brooklyn-click-table-of-contents'); ?></strong>
                                    <p><?php esc_html_e('See every change on a real article while you design, or hide the panel for full width.', 'brooklyn-click-table-of-contents'); ?></p></div>
                            </div>
                        </div>
            <div class="bctoc-review-banner">
                <div>
                    <strong><?php esc_html_e('Enjoying Brooklyn Click TOC?', 'brooklyn-click-table-of-contents'); ?></strong>
                    <span><?php esc_html_e('A short review helps other site owners find it and keeps new designs coming.', 'brooklyn-click-table-of-contents'); ?></span>
                </div>
                <a class="bctoc-review-btn" href="https://wordpress.org/support/plugin/brooklyn-click-table-of-contents/reviews/#new-post" target="_blank" rel="noopener">&#9733; <?php esc_html_e('Leave a review', 'brooklyn-click-table-of-contents'); ?></a>
            </div>
        </section>
        <footer class="bctoc-credits">
            <span><?php esc_html_e('Brooklyn Click Table of Contents, made with care by Abdul Khokhar', 'brooklyn-click-table-of-contents'); ?></span>
            <a href="https://www.eduqia.com/" target="_blank" rel="noopener">Eduqia.com</a>
            <a href="https://www.brooklynclick.com/" target="_blank" rel="noopener">BrooklynClick.com</a>
        </footer>
    </div>
    <?php
}
