<?php
/**
 * 404 template
 *
 * @package MalteRaces
 */

get_header();
?>

<section class="section" style="padding-top: 8rem; text-align: center;">
    <h1 class="section-title">Seite nicht gefunden</h1>
    <p class="no-races" style="margin-top: 1rem;">Die angeforderte Seite existiert nicht.</p>
    <a href="<?php echo esc_url(home_url('/')); ?>" class="load-more-btn" style="display: inline-block; margin-top: 2rem;">Zur Startseite</a>
</section>

<?php get_footer(); ?>
