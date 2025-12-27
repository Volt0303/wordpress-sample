<?php get_header();?>

<?php
 if(is_page() && strpos($_SERVER['REQUEST_URI'], '/company') !== false):
  get_template_part('/page/company');
  elseif(is_page() && strpos($_SERVER['REQUEST_URI'], '/flow') !== false):
  get_template_part('/page/flow');
  else:?>
<div class="page">
  <h1><?php the_title();?></h1>
  <?php the_content();?>
</div>
<?php endif;?>


<?php get_footer();?>