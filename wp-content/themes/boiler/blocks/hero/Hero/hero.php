<?php
/**
 * Block Name: Hero
 *
 * 
 */


 
// render the example image pop-up in the gutenburg admin
if (get_field('is_example')) : ?>


  <!-- This will dynamically use an image in the folder called 'block.preview.jpg' for the pop-up display -->
  <img src="<?= get_template_directory_uri() . str_replace(get_theme_file_path(), '', __DIR__) ?>/block.preview.jpg" alt="Block Preview">


<?php 
// render the block in the browser
else : 

// Fields
$headline = get_field('hero_headline');
$image = get_field('hero_background_image');

//CTAs
$buttons = get_field('hero_buttons');

?>

  <section class="hero">
    <div class="container">
      
      <div class="image">
        <span></span>
      <?php if ($image) : ?>
        <?php dfree_image($image, 'dfree_hero'); ?>
      <?php endif; ?>
      </div>

      <div class="content">
        <?php if ($headline) : ?>
          <h1><?= $headline ?></h1>
        <?php endif; ?>

        <?php if (have_rows('hero_buttons')) : ?>
          <div class="ctas">
            <?php while (have_rows('hero_buttons')) : the_row();
              $button = dfree_link(get_sub_field('button'));
              $variant = get_sub_field('button_type') ?: 'secondary';
              $icon = get_sub_field('icon');

              // one button; _hero.scss swaps it to the -dark look below $bp-md
              if ($button['url']) :
                component('button', [
                  'url' => $button['url'],
                  'title' => $button['title'],
                  'target' => $button['target'],
                  'variant' => $variant,
                  'icon' => $icon
                ]);
              endif;
            endwhile; ?>
          </div>
        <?php endif; ?>
      </div>

    </div>

  </section>

<?php endif; ?>