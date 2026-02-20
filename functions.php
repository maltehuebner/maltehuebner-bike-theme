<?php
/**
 * Malte Races Theme Functions
 *
 * @package MalteRaces
 */

defined('ABSPATH') || exit;

define('MALTE_RACES_VERSION', '1.0.0');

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
    ]);
}
add_action('after_setup_theme', 'malte_races_setup');

/**
 * Enqueue styles and scripts
 */
function malte_races_enqueue_assets(): void {
    // Google Fonts
    wp_enqueue_style(
        'malte-races-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600&display=swap',
        [],
        null
    );

    // Leaflet CSS
    wp_enqueue_style(
        'leaflet',
        'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css',
        [],
        '1.9.4'
    );

    // Theme styles
    wp_enqueue_style(
        'malte-races-style',
        get_theme_file_uri('assets/css/main.css'),
        ['leaflet'],
        MALTE_RACES_VERSION
    );

    // Leaflet JS
    wp_enqueue_script(
        'leaflet',
        'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js',
        [],
        '1.9.4',
        true
    );

    // Theme scripts
    wp_enqueue_script(
        'malte-races-script',
        get_theme_file_uri('assets/js/main.js'),
        ['leaflet'],
        MALTE_RACES_VERSION,
        true
    );
}
add_action('wp_enqueue_scripts', 'malte_races_enqueue_assets');

/**
 * Query race posts for the front page
 */
function malte_races_get_races(int $count = 12): WP_Query {
    return new WP_Query([
        'post_type'      => 'race',
        'posts_per_page' => $count,
        'orderby'        => 'meta_value',
        'meta_key'       => '_race_date',
        'order'          => 'DESC',
        'post_status'    => 'publish',
    ]);
}

/**
 * Get aggregated season stats
 */
function malte_races_get_season_stats(int $year = 0): array {
    if ($year === 0) {
        $year = (int) date('Y');
    }

    $races = new WP_Query([
        'post_type'      => 'race',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'meta_query'     => [
            [
                'key'     => '_race_date',
                'value'   => [$year . '-01-01', $year . '-12-31'],
                'compare' => 'BETWEEN',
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

/**
 * Format seconds into a readable time string
 */
function malte_races_format_time(int $seconds): string {
    $hours = floor($seconds / 3600);
    $mins  = floor(($seconds % 3600) / 60);
    $secs  = $seconds % 60;

    if ($hours > 0) {
        return sprintf('%d:%02d h', $hours, $mins);
    }

    return sprintf('%d:%02d min', $mins, $secs);
}

/**
 * Format total hours from seconds
 */
function malte_races_format_total_hours(int $seconds): string {
    $hours = floor($seconds / 3600);
    $mins  = floor(($seconds % 3600) / 60);

    return sprintf('%d:%02d', $hours, $mins);
}

/**
 * Get race type label and CSS class
 */
function malte_races_get_type_info(string $type): array {
    $types = [
        'road'    => ['label' => 'Straße', 'class' => 'road'],
        'gravel'  => ['label' => 'Gravel', 'class' => 'gravel'],
        'crit'    => ['label' => 'Kriterium', 'class' => 'crit'],
        'tt'      => ['label' => 'Zeitfahren', 'class' => 'tt'],
        'cx'      => ['label' => 'Cyclocross', 'class' => 'cx'],
        'track'   => ['label' => 'Bahn', 'class' => 'track'],
        'default' => ['label' => 'Rennen', 'class' => 'road'],
    ];

    return $types[$type] ?? $types['default'];
}
