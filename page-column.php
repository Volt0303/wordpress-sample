<?php
/*
Template Name: Column Archive
*/
get_header(); ?>

<div class="p-column-archive">
    <div class="p-column-archive__container">
        <h1 class="p-column-archive__title">記事一覧</h1>

        <div class="p-column-archive__content">
            <?php
            $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
            $args = array(
                'post_type'      => 'post',
                'posts_per_page' => 16,
                'orderby'        => 'date',
                'order'          => 'DESC',
                'paged'          => $paged
            );
            $query = new WP_Query($args);
            
            if ($query->have_posts()) : ?>
            <ul class="p-column-archive__posts">
                <?php while ($query->have_posts()) : $query->the_post(); ?>
                <li class="p-column-archive__post">
                    <a href="<?php the_permalink(); ?>" class="p-column-archive__post-link">
                        <div class="p-column-archive__post-img">
                            <?php if (has_post_thumbnail()) : ?>
                            <img src="<?php the_post_thumbnail_url('medium'); ?>" alt="<?php the_title_attribute(); ?>">
                            <?php else : ?>
                            <div class="p-column-archive__post-img-placeholder">
                                <span>No Image</span>
                            </div>
                            <?php endif; ?>
                        </div>
                        <h2 class="p-column-archive__post-title"><?php the_title(); ?></h2>
                    </a>
                </li>
                <?php endwhile; ?>
            </ul>

            <div class="p-column-archive__pagination">
                <?php
                    echo paginate_links(array(
                        'total' => $query->max_num_pages,
                        'current' => $paged,
                        'prev_text' => '«',
                        'next_text' => '»',
                        'type' => 'list',
                    ));
                    ?>
            </div>

            <?php else : ?>
            <p class="p-column-archive__no-posts">投稿が見つかりませんでした。</p>
            <?php endif; 
            wp_reset_postdata(); ?>
        </div>
    </div>
</div>

<?php get_footer(); ?>