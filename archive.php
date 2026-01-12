<?php
get_header();

the_archive_title( '<h1 class="archive-title">', '</h1>' );

if ( have_posts() ) :
    while ( have_posts() ) : the_post();
        get_template_part( 'template-parts/content', get_post_type() );
    endwhile;
    the_posts_pagination();
else :
    get_template_part( 'template-parts/content', 'none' );
endif;

get_sidebar();
get_footer();
