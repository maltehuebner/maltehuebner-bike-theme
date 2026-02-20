<?php
/**
 * Front page template — Race overview
 *
 * @package MalteRaces
 */

get_header();

$current_year = (int) date('Y');
$stats = malte_races_get_season_stats($current_year);
$races = malte_races_get_races(12);
?>

<section class="hero">
    <div class="hero-badge">
        <span class="live-dot"></span>
        Saison <?php echo esc_html($current_year); ?>
    </div>
    <h1>Malte <span class="accent">races</span></h1>
    <p class="hero-subtitle">Radrennen, Strecken und Ergebnisse — automatisch importiert von Strava.</p>
    <div class="hero-stats">
        <div class="hero-stat">
            <div class="hero-stat-value"><?php echo esc_html($stats['race_count']); ?></div>
            <div class="hero-stat-label">Rennen</div>
        </div>
        <div class="hero-stat">
            <div class="hero-stat-value"><?php echo esc_html(number_format($stats['total_distance'], 0, ',', '.')); ?></div>
            <div class="hero-stat-label">Kilometer</div>
        </div>
        <div class="hero-stat">
            <div class="hero-stat-value"><?php echo esc_html(number_format($stats['total_elevation'], 0, ',', '.')); ?></div>
            <div class="hero-stat-label">Hm</div>
        </div>
        <div class="hero-stat">
            <div class="hero-stat-value"><?php echo esc_html(malte_races_format_total_hours($stats['total_time'])); ?></div>
            <div class="hero-stat-label">Stunden</div>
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
