<?php
/**
 * Race card template part
 *
 * @package MalteRaces
 */

$post_id     = get_the_ID();
$polyline    = get_post_meta($post_id, '_race_polyline', true);
$distance    = (float) get_post_meta($post_id, '_race_distance', true);
$time        = (int) get_post_meta($post_id, '_race_moving_time', true);
$elevation   = (int) get_post_meta($post_id, '_race_elevation_gain', true);
$race_date   = get_post_meta($post_id, '_race_date', true);
$race_type   = get_post_meta($post_id, '_race_type', true) ?: 'road';
$speed       = $time > 0 ? ($distance / ($time / 3600)) : 0;
$strava_id   = get_post_meta($post_id, '_race_strava_id', true);
$youtube_url = get_post_meta($post_id, '_race_youtube_url', true);

$formatted_date = $race_date ? date_i18n('d.m.Y', strtotime($race_date)) : '';
?>
<article class="race-card" data-race-id="<?php echo esc_attr($post_id); ?>">
    <a href="<?php the_permalink(); ?>" class="race-card-link">
        <div class="race-card-map"
             id="map-<?php echo esc_attr($post_id); ?>"
             data-polyline="<?php echo esc_attr($polyline); ?>"
             data-race-type="<?php echo esc_attr($race_type); ?>">
        </div>
        <div class="race-card-body">
            <div class="race-card-top">
                <div class="race-card-name"><?php the_title(); ?></div>
                <div class="race-card-date"><?php echo esc_html($formatted_date); ?></div>
            </div>
            <div class="race-card-stats">
                <div class="race-stat">
                    <div class="race-stat-value"><?php echo esc_html(number_format($distance, 1, ',', '.')); ?></div>
                    <div class="race-stat-label">km</div>
                </div>
                <div class="race-stat">
                    <div class="race-stat-value"><?php echo esc_html(malte_races_format_time($time)); ?></div>
                    <div class="race-stat-label">Zeit</div>
                </div>
                <div class="race-stat">
                    <div class="race-stat-value"><?php echo esc_html(number_format($speed, 1, ',', '.')); ?></div>
                    <div class="race-stat-label">km/h</div>
                </div>
                <div class="race-stat">
                    <div class="race-stat-value"><?php echo esc_html(number_format($elevation, 0, ',', '.')); ?></div>
                    <div class="race-stat-label">Hm</div>
                </div>
            </div>
        </div>
    </a>
    <?php if ($strava_id || $youtube_url) : ?>
    <div class="race-card-links">
        <?php if ($strava_id) : ?>
        <a href="https://www.strava.com/activities/<?php echo esc_attr($strava_id); ?>"
           class="race-card-icon race-card-icon--strava" target="_blank" rel="noopener" title="Strava">
            <svg viewBox="0 0 24 24" fill="currentColor" width="16" height="16"><path d="M15.387 17.944l-2.089-4.116h-3.065L15.387 24l5.15-10.172h-3.066m-7.008-5.599l2.836 5.598h4.172L10.463 0l-7 13.828h4.169"/></svg>
        </a>
        <?php endif; ?>
        <?php if ($youtube_url) : ?>
        <a href="<?php echo esc_url($youtube_url); ?>"
           class="race-card-icon race-card-icon--youtube" target="_blank" rel="noopener" title="YouTube">
            <svg viewBox="0 0 24 24" fill="currentColor" width="16" height="16"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
        </a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</article>
