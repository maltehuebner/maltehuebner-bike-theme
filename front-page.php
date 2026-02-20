<?php
/**
 * Front page template — Race overview
 *
 * @package MalteRaces
 */

get_header();

$season_year = (int) date('Y');
$stats = malte_races_get_season_stats($season_year);

// Fall back to previous year if current season has no races yet
if ($stats['race_count'] === 0 && $season_year > 2020) {
    $season_year--;
    $stats = malte_races_get_season_stats($season_year);
}

$races = malte_races_get_races(12);
?>

<section class="season-stats">
    <div class="season-stats-badge">
        <span class="live-dot"></span>
        Saison <?php echo esc_html($season_year); ?>
    </div>
    <div class="season-stats-grid">
        <div class="season-stat">
            <div class="season-stat-value"><?php echo esc_html($stats['race_count']); ?></div>
            <div class="season-stat-label">Rennen</div>
        </div>
        <div class="season-stat">
            <div class="season-stat-value"><?php echo esc_html(number_format($stats['total_distance'], 0, ',', '.')); ?></div>
            <div class="season-stat-label">Kilometer</div>
        </div>
        <div class="season-stat">
            <div class="season-stat-value"><?php echo esc_html(number_format($stats['total_elevation'], 0, ',', '.')); ?></div>
            <div class="season-stat-label">Hm</div>
        </div>
        <div class="season-stat">
            <div class="season-stat-value"><?php echo esc_html(malte_races_format_total_hours($stats['total_time'])); ?></div>
            <div class="season-stat-label">Stunden</div>
        </div>
    </div>
</section>

<section class="section" id="races">
    <div class="section-header">
        <h2 class="section-title">Letzte Rennen</h2>
        <span class="section-subtitle">Importiert von Strava</span>
    </div>

    <?php if ($races->have_posts()) : ?>
        <div class="race-grid">
            <?php while ($races->have_posts()) : $races->the_post(); ?>
                <?php get_template_part('template-parts/race-card'); ?>
            <?php endwhile; ?>
        </div>
    <?php else : ?>
        <p class="no-races">Noch keine Rennen importiert. Verbinde dein Strava-Konto in den Einstellungen.</p>
    <?php endif; ?>
    <?php wp_reset_postdata(); ?>
</section>

<?php get_footer(); ?>
