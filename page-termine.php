<?php
/**
 * Page template for "Termine" (slug: termine)
 *
 * @package MalteRaces
 */

get_header();

$upcoming = malte_races_get_upcoming();
?>

<section class="section" id="upcoming">
    <div class="section-header">
        <h2 class="section-title">Termine</h2>
    </div>

    <?php if ($upcoming->have_posts()) : ?>
    <ul class="upcoming-list">
        <?php while ($upcoming->have_posts()) : $upcoming->the_post();
            $race_date = get_post_meta(get_the_ID(), '_race_date', true);
            $formatted = $race_date ? date_i18n('j. F Y', strtotime($race_date)) : '';
        ?>
        <li class="upcoming-item">
            <span class="upcoming-name"><?php the_title(); ?></span>
            <span class="upcoming-date"><?php echo esc_html($formatted); ?></span>
        </li>
        <?php endwhile; ?>
    </ul>
    <?php wp_reset_postdata(); ?>
    <?php else : ?>
    <p class="no-races">Aktuell keine Termine geplant.</p>
    <?php endif; ?>
</section>

<?php get_footer(); ?>
