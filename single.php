<?php get_header();?>
<div class="single-wrapper">
    <main class="single">
        <nav class="single-breadcrumbs">
            <ul class="single-breadcrumbs-lists">
                <li class="single-breadcrumbs-list"><a href="<?php echo home_url();?>">トップ</a></li>
                <li class="single-breadcrumbs-list"><a href=""><?php the_title( );?></a></li>
            </ul>
        </nav>
        <div class="single-wrapping">
            <div class="single-date"><?php echo get_the_modified_date('Y/m/d');?></div>
            <?php if(get_field('pr_adding')): ?>
            <p class="single-pr">PR</p>
            <?php endif; ?>
        </div>
        <h1 class="single-h1"><?php the_title();?></h1>
        <div class="single-thumbnail">
            <?php
            if (has_post_thumbnail()) {
                the_post_thumbnail('', ['alt' => get_the_title()]);
            }
            ?>
        </div>
        <div class="single-content"><?php the_content();?></div>
    </main>
    <?php get_sidebar();?>
</div>





<?php get_footer();?>