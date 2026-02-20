<?php
/**
 * Malte Races Theme Functions
 *
 * @package MalteRaces
 */

defined('ABSPATH') || exit;

define('MALTE_RACES_VERSION', '1.7.0');

/**
 * Theme setup
 */
function malte_races_setup(): void {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ]);

    register_nav_menus([
        'primary' => __('Hauptnavigation', 'malte-races'),
        'footer'  => __('Footer-Navigation', 'malte-races'),
    ]);
}
add_action('after_setup_theme', 'malte_races_setup');

/**
 * Enqueue styles and scripts
 */
function malte_races_enqueue_assets(): void {
    wp_enqueue_style(
        'malte-races-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600&display=swap',
        [],
        null
    );

    wp_enqueue_style(
        'leaflet',
        'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css',
        [],
        '1.9.4'
    );

    wp_enqueue_style(
        'malte-races-style',
        get_theme_file_uri('assets/css/main.css'),
        ['leaflet'],
        MALTE_RACES_VERSION
    );

    wp_enqueue_script(
        'leaflet',
        'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js',
        [],
        '1.9.4',
        true
    );

    wp_enqueue_script(
        'malte-races-script',
        get_theme_file_uri('assets/js/main.js'),
        ['leaflet'],
        MALTE_RACES_VERSION,
        true
    );

    wp_localize_script('malte-races-script', 'malteRaces', [
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('malte_races_load_more'),
    ]);
}
add_action('wp_enqueue_scripts', 'malte_races_enqueue_assets');

/**
 * Query past race posts (fallback if plugin not active)
 */
if (!function_exists('malte_races_get_races')) {
    function malte_races_get_races(int $count = 3, int $offset = 0): WP_Query {
        return new WP_Query([
            'post_type'      => 'race',
            'posts_per_page' => $count,
            'offset'         => $offset,
            'orderby'        => 'meta_value',
            'meta_key'       => '_race_date',
            'order'          => 'DESC',
            'post_status'    => 'publish',
            'meta_query'     => [
                [
                    'key'     => '_race_date',
                    'value'   => date('Y-m-d'),
                    'compare' => '<=',
                    'type'    => 'DATE',
                ],
            ],
        ]);
    }
}

/**
 * Query upcoming race posts (fallback if plugin not active)
 */
if (!function_exists('malte_races_get_upcoming')) {
    function malte_races_get_upcoming(): WP_Query {
        return new WP_Query([
            'post_type'      => 'race',
            'posts_per_page' => -1,
            'orderby'        => 'meta_value',
            'meta_key'       => '_race_date',
            'order'          => 'ASC',
            'post_status'    => 'publish',
            'meta_query'     => [
                [
                    'key'     => '_race_date',
                    'value'   => date('Y-m-d'),
                    'compare' => '>',
                    'type'    => 'DATE',
                ],
            ],
        ]);
    }
}

/**
 * Get aggregated stats across all past races (fallback if plugin not active)
 */
if (!function_exists('malte_races_get_total_stats')) {
    function malte_races_get_total_stats(): array {
        $races = new WP_Query([
            'post_type'      => 'race',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
            'meta_query'     => [
                [
                    'key'     => '_race_date',
                    'value'   => date('Y-m-d'),
                    'compare' => '<=',
                    'type'    => 'DATE',
                ],
            ],
        ]);

        $stats = [
            'race_count'      => $races->found_posts,
            'total_distance'   => 0,
            'total_elevation'  => 0,
            'total_time'       => 0,
        ];

        while ($races->have_posts()) {
            $races->the_post();
            $id = get_the_ID();
            $stats['total_distance']  += (float) get_post_meta($id, '_race_distance', true);
            $stats['total_elevation'] += (int) get_post_meta($id, '_race_elevation_gain', true);
            $stats['total_time']      += (int) get_post_meta($id, '_race_moving_time', true);
        }
        wp_reset_postdata();

        return $stats;
    }
}

/**
 * AJAX handler: load more race cards
 */
function malte_races_load_more(): void {
    check_ajax_referer('malte_races_load_more', 'nonce');

    $offset = (int) ($_POST['offset'] ?? 0);
    $races = malte_races_get_races(6, $offset);

    if ($races->have_posts()) {
        ob_start();
        while ($races->have_posts()) {
            $races->the_post();
            get_template_part('template-parts/race-card');
        }
        wp_reset_postdata();
        $html = ob_get_clean();

        wp_send_json_success([
            'html'    => $html,
            'hasMore' => ($offset + 6) < $races->found_posts,
        ]);
    } else {
        wp_send_json_success(['html' => '', 'hasMore' => false]);
    }
}
add_action('wp_ajax_malte_races_load_more', 'malte_races_load_more');
add_action('wp_ajax_nopriv_malte_races_load_more', 'malte_races_load_more');

/**
 * Format seconds into a readable time string (fallback if plugin not active)
 */
if (!function_exists('malte_races_format_time')) {
    function malte_races_format_time(int $seconds): string {
        $hours = floor($seconds / 3600);
        $mins  = floor(($seconds % 3600) / 60);
        $secs  = $seconds % 60;

        if ($hours > 0) {
            return sprintf('%d:%02d h', $hours, $mins);
        }

        return sprintf('%d:%02d min', $mins, $secs);
    }
}

/**
 * Format total hours from seconds (fallback if plugin not active)
 */
if (!function_exists('malte_races_format_total_hours')) {
    function malte_races_format_total_hours(int $seconds): string {
        $hours = floor($seconds / 3600);
        $mins  = floor(($seconds % 3600) / 60);

        return sprintf('%d:%02d', $hours, $mins);
    }
}
