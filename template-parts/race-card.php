<?php
/**
 * Race card template part
 *
 * @package MalteRaces
 */

$post_id   = get_the_ID();
$polyline  = get_post_meta($post_id, '_race_polyline', true);
$distance  = (float) get_post_meta($post_id, '_race_distance', true);
$time      = (int) get_post_meta($post_id, '_race_moving_time', true);
$elevation = (int) get_post_meta($post_id, '_race_elevation_gain', true);
$race_date = get_post_meta($post_id, '_race_date', true);
$race_type = get_post_meta($post_id, '_race_type', true) ?: 'road';
$speed     = $time > 0 ? ($distance / ($time / 3600)) : 0;

$type_info = malte_races_get_type_info($race_type);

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
            <div class="race-card-type <?php echo esc_attr($type_info['class']); ?>">
                <?php echo esc_html($type_info['label']); ?>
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
</article>
