<?php
/**
 * Single race template
 *
 * @package MalteRaces
 */

get_header();

while (have_posts()) :
    the_post();

    $post_id   = get_the_ID();
    $polyline  = get_post_meta($post_id, '_race_polyline', true);
    $distance  = (float) get_post_meta($post_id, '_race_distance', true);
    $time      = (int) get_post_meta($post_id, '_race_moving_time', true);
    $elapsed   = (int) get_post_meta($post_id, '_race_elapsed_time', true);
    $elevation = (int) get_post_meta($post_id, '_race_elevation_gain', true);
    $race_date = get_post_meta($post_id, '_race_date', true);
    $race_type = get_post_meta($post_id, '_race_type', true) ?: 'road';
    $speed     = $time > 0 ? ($distance / ($time / 3600)) : 0;

    $max_speed      = (float) get_post_meta($post_id, '_race_max_speed', true);
    $avg_watts      = (int) get_post_meta($post_id, '_race_average_watts', true);
    $avg_heartrate  = (int) get_post_meta($post_id, '_race_average_heartrate', true);
    $max_heartrate  = (int) get_post_meta($post_id, '_race_max_heartrate', true);
    $strava_id      = get_post_meta($post_id, '_race_strava_id', true);
    $youtube_url    = get_post_meta($post_id, '_race_youtube_url', true);

    $formatted_date = $race_date ? date_i18n('d. F Y', strtotime($race_date)) : '';
?>

<article class="single-race">
    <!-- Full-bleed map with title overlay -->
    <div class="race-hero">
        <div class="race-hero-map"
             id="map-single"
             data-polyline="<?php echo esc_attr($polyline); ?>"
             data-race-type="<?php echo esc_attr($race_type); ?>">
        </div>
        <div class="race-hero-overlay">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="back-link">&larr; Alle Rennen</a>
            <h1 class="race-hero-title"><?php the_title(); ?></h1>
            <time class="race-hero-date"><?php echo esc_html($formatted_date); ?></time>
        </div>
    </div>

    <!-- Key stats bar -->
    <div class="race-key-stats">
        <div class="race-key-stat">
            <span class="race-key-stat-value"><?php echo esc_html(number_format($distance, 1, ',', '.')); ?></span>
            <span class="race-key-stat-unit">km</span>
        </div>
        <div class="race-key-stat">
            <span class="race-key-stat-value"><?php echo esc_html(malte_races_format_time($time)); ?></span>
        </div>
        <div class="race-key-stat">
            <span class="race-key-stat-value"><?php echo esc_html(number_format($speed, 1, ',', '.')); ?></span>
            <span class="race-key-stat-unit">km/h</span>
        </div>
        <div class="race-key-stat">
            <span class="race-key-stat-value"><?php echo esc_html(number_format($elevation, 0, ',', '.')); ?></span>
            <span class="race-key-stat-unit">Hm</span>
        </div>
    </div>

    <!-- Extended stats -->
    <div class="race-details">
        <?php if ($max_speed > 0 || $avg_watts > 0 || $avg_heartrate > 0) : ?>
        <div class="race-detail-grid">
            <?php if ($max_speed > 0) : ?>
            <div class="race-detail">
                <div class="race-detail-value"><?php echo esc_html(number_format($max_speed, 1, ',', '.')); ?></div>
                <div class="race-detail-label">Max km/h</div>
            </div>
            <?php endif; ?>
            <?php if ($avg_watts > 0) : ?>
            <div class="race-detail">
                <div class="race-detail-value"><?php echo esc_html($avg_watts); ?></div>
                <div class="race-detail-label">Watt (Ø)</div>
            </div>
            <?php endif; ?>
            <?php if ($avg_heartrate > 0) : ?>
            <div class="race-detail">
                <div class="race-detail-value"><?php echo esc_html($avg_heartrate); ?></div>
                <div class="race-detail-label">HF (Ø)</div>
            </div>
            <?php endif; ?>
            <?php if ($max_heartrate > 0) : ?>
            <div class="race-detail">
                <div class="race-detail-value"><?php echo esc_html($max_heartrate); ?></div>
                <div class="race-detail-label">HF (Max)</div>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php if (get_the_content()) : ?>
        <div class="race-description">
            <?php the_content(); ?>
        </div>
        <?php endif; ?>

        <?php if ($strava_id || $youtube_url) : ?>
        <div class="race-external-links">
            <?php if ($strava_id) : ?>
            <a href="https://www.strava.com/activities/<?php echo esc_attr($strava_id); ?>"
               class="strava-link" target="_blank" rel="noopener">
                <svg viewBox="0 0 24 24" fill="currentColor" width="18" height="18"><path d="M15.387 17.944l-2.089-4.116h-3.065L15.387 24l5.15-10.172h-3.066m-7.008-5.599l2.836 5.598h4.172L10.463 0l-7 13.828h4.169"/></svg>
                Auf Strava ansehen
            </a>
            <?php endif; ?>
            <?php if ($youtube_url) : ?>
            <a href="<?php echo esc_url($youtube_url); ?>"
               class="youtube-link" target="_blank" rel="noopener">
                <svg viewBox="0 0 24 24" fill="currentColor" width="18" height="18"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                Video ansehen
            </a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</article>

<?php
endwhile;

get_footer();
