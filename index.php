<?php
/**
 * Fallback template
 *
 * @package MalteRaces
 */

get_header();
?>

<section class="section" style="padding-top: 8rem;">
    <?php if (have_posts()) : ?>
        <?php while (have_posts()) : the_post(); ?>
            <article>
                <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                <?php the_excerpt(); ?>
            </article>
        <?php endwhile; ?>
    <?php else : ?>
        <p class="no-races">Keine Beiträge gefunden.</p>
    <?php endif; ?>
</section>

<?php get_footer(); ?>
