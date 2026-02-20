<?php
/**
 * Front page template — Race overview
 *
 * @package MalteRaces
 */

get_header();

$stats    = malte_races_get_total_stats();
$races    = malte_races_get_races(3);
$has_more = $races->found_posts > 3;
?>

<section class="total-stats">
    <div class="total-stat">
        <span class="flip-value" data-target="<?php echo esc_attr($stats['race_count']); ?>"></span>
        <span class="total-stat-label">Rennen</span>
    </div>
    <div class="total-stat">
        <span class="flip-value" data-target="<?php echo esc_attr(number_format($stats['total_distance'], 0, ',', '.')); ?>"></span>
        <span class="total-stat-label">km</span>
    </div>
    <div class="total-stat">
        <span class="flip-value" data-target="<?php echo esc_attr(number_format($stats['total_elevation'], 0, ',', '.')); ?>"></span>
        <span class="total-stat-label">Hm</span>
    </div>
    <div class="total-stat">
        <span class="flip-value" data-target="<?php echo esc_attr(malte_races_format_total_hours($stats['total_time'])); ?>"></span>
        <span class="total-stat-label">Stunden</span>
    </div>
</section>

<section class="section" id="races">
    <div class="section-header">
        <h2 class="section-title">Letzte Rennen</h2>
    </div>

    <?php if ($races->have_posts()) : ?>
        <div class="race-grid" id="race-grid">
            <?php while ($races->have_posts()) : $races->the_post(); ?>
                <?php get_template_part('template-parts/race-card'); ?>
            <?php endwhile; ?>
        </div>

        <?php if ($has_more) : ?>
        <div class="load-more-wrap">
            <button class="load-more-btn" id="load-more" data-offset="3">Mehr anzeigen</button>
        </div>
        <?php endif; ?>
    <?php else : ?>
        <p class="no-races">Noch keine Rennen importiert. Verbinde dein Strava-Konto in den Einstellungen.</p>
    <?php endif; ?>
    <?php wp_reset_postdata(); ?>
</section>

<?php get_footer(); ?>
