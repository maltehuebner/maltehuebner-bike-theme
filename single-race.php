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
    $elevation = (int) get_post_meta($post_id, '_race_elevation_gain', true);
    $race_date = get_post_meta($post_id, '_race_date', true);
    $race_type = get_post_meta($post_id, '_race_type', true) ?: 'road';
    $speed     = $time > 0 ? ($distance / ($time / 3600)) : 0;

    $max_speed      = (float) get_post_meta($post_id, '_race_max_speed', true);
    $avg_watts      = (int) get_post_meta($post_id, '_race_average_watts', true);
    $avg_heartrate  = (int) get_post_meta($post_id, '_race_average_heartrate', true);
    $max_heartrate  = (int) get_post_meta($post_id, '_race_max_heartrate', true);
    $strava_id      = get_post_meta($post_id, '_race_strava_id', true);

    $type_info      = malte_races_get_type_info($race_type);
    $formatted_date = $race_date ? date_i18n('d. F Y', strtotime($race_date)) : '';
?>

<article class="single-race">
    <div class="single-race-map"
         id="map-single"
         data-polyline="<?php echo esc_attr($polyline); ?>"
         data-race-type="<?php echo esc_attr($race_type); ?>">
    </div>

    <div class="single-race-content">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="back-link">&larr; Alle Rennen</a>

        <header class="single-race-header">
            <div class="race-card-type <?php echo esc_attr($type_info['class']); ?>">
                <?php echo esc_html($type_info['label']); ?>
            </div>
            <h1><?php the_title(); ?></h1>
            <time class="single-race-date"><?php echo esc_html($formatted_date); ?></time>
        </header>

        <div class="single-race-stats">
            <div class="race-stat">
                <div class="race-stat-value"><?php echo esc_html(number_format($distance, 1, ',', '.')); ?></div>
                <div class="race-stat-label">Distanz (km)</div>
            </div>
            <div class="race-stat">
                <div class="race-stat-value"><?php echo esc_html(malte_races_format_time($time)); ?></div>
                <div class="race-stat-label">Fahrzeit</div>
            </div>
            <div class="race-stat">
                <div class="race-stat-value"><?php echo esc_html(number_format($speed, 1, ',', '.')); ?></div>
                <div class="race-stat-label">Schnitt (km/h)</div>
            </div>
            <div class="race-stat">
                <div class="race-stat-value"><?php echo esc_html(number_format($elevation, 0, ',', '.')); ?></div>
                <div class="race-stat-label">Höhenmeter</div>
            </div>
            <?php if ($max_speed > 0) : ?>
            <div class="race-stat">
                <div class="race-stat-value"><?php echo esc_html(number_format($max_speed, 1, ',', '.')); ?></div>
                <div class="race-stat-label">Max km/h</div>
            </div>
            <?php endif; ?>
            <?php if ($avg_watts > 0) : ?>
            <div class="race-stat">
                <div class="race-stat-value"><?php echo esc_html($avg_watts); ?></div>
                <div class="race-stat-label">Watt (Ø)</div>
            </div>
            <?php endif; ?>
            <?php if ($avg_heartrate > 0) : ?>
            <div class="race-stat">
                <div class="race-stat-value"><?php echo esc_html($avg_heartrate); ?></div>
                <div class="race-stat-label">HF (Ø)</div>
            </div>
            <?php endif; ?>
            <?php if ($max_heartrate > 0) : ?>
            <div class="race-stat">
                <div class="race-stat-value"><?php echo esc_html($max_heartrate); ?></div>
                <div class="race-stat-label">HF (Max)</div>
            </div>
            <?php endif; ?>
        </div>

        <?php if (get_the_content()) : ?>
        <div class="single-race-description">
            <?php the_content(); ?>
        </div>
        <?php endif; ?>

        <?php if ($strava_id) : ?>
        <a href="https://www.strava.com/activities/<?php echo esc_attr($strava_id); ?>"
           class="strava-link" target="_blank" rel="noopener">
            <svg viewBox="0 0 24 24" fill="currentColor" width="16" height="16"><path d="M15.387 17.944l-2.089-4.116h-3.065L15.387 24l5.15-10.172h-3.066m-7.008-5.599l2.836 5.598h4.172L10.463 0l-7 13.828h4.169"/></svg>
            Auf Strava ansehen
        </a>
        <?php endif; ?>
    </div>
</article>

<?php
endwhile;

get_footer();
