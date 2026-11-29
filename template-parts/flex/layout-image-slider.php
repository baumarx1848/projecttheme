<?php
/**
 * Interaktiver Image Slider (Bootstrap Carousel)
 * Felder: images (gallery IDs), autoplay (bool), interval (ms)
 */
$ids      = get_sub_field('images') ?: [];
$destination = get_sub_field('destination') ?: []; /* ill have to admit, needed copilot for the destination part of the carousel */
$destination_url = is_array($destination) ? ($destination['url'] ?? '') : ''; /* but, apparently, this allows the acf to give php whatever link i select in wordpress as the collective destination of the articles. and opens said link in a new tab */
$destination_target = is_array($destination) ? ($destination['target'] ?? '_self') : '_self';
$autoplay = (bool) get_sub_field('autoplay');
$interval = max(5000, (int) (get_sub_field('interval') ?: 7000));

if (!empty($ids)) :
  $carousel_id = 'carousel-' . wp_unique_id();
?>
<div class="slider-scene"> <!-- div to contain the qiki mascot and the carousel -->
<div id="<?php echo esc_attr($carousel_id); ?>"
     class="carousel slide projecttheme-image-slider"
     <?php if ($autoplay) : ?>
       data-bs-ride="carousel"
       data-bs-interval="<?php echo esc_attr($interval); ?>"
     <?php endif; ?>>

  <div class="carousel-indicators">
    <?php foreach (array_chunk($ids, 5) as $i => $slide_ids): ?>
      <button type="button"
              data-bs-target="#<?php echo esc_attr($carousel_id); ?>"
              data-bs-slide-to="<?php echo esc_attr($i); ?>"
              <?php if ($i === 0) echo 'class="active" aria-current="true"'; ?>
              aria-label="<?php echo esc_attr(sprintf(__('Slide %d','projecttheme'), $i+1)); ?>"></button>
    <?php endforeach; ?>
  </div>

  <div class="carousel-inner rounded">
    <?php foreach (array_chunk($ids, 5) as $i => $slide_ids): ?>
      <div class="carousel-item <?php echo $i === 0 ? 'active' : ''; ?>">
        <div class="row g-0 h-200">
          <?php foreach ($slide_ids as $img_id): ?>
            <div class="col">
              <?php if ($destination_url): ?>
  <a class="d-block"
     href="<?php echo esc_url($destination_url); ?>" 
     target="<?php echo esc_attr($destination_target); ?>"
     <?php if ($destination_target === '_blank'): ?>rel="noopener noreferrer"<?php endif; ?>>
<?php endif; ?>
              <?php echo wp_get_attachment_image(
                  
                $img_id,
                'medium',
                false,
                [
                  'class'    => 'w-300 h-200 object-fit-cover rounded',
                  'loading'  => $i === 0 ? 'eager' : 'lazy',
                  'decoding' => 'async',
                ]
              ); ?>

              
<?php if ($destination_url): ?>
  </a>
<?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#<?php echo esc_attr($carousel_id); ?>" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span><span class="visually-hidden"><?php _e('Previous'); ?></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#<?php echo esc_attr($carousel_id); ?>" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span><span class="visually-hidden"><?php _e('Next'); ?></span>
  </button>
</div>
<!-- <img class="qiki"
     src="php echo esc_url(get_theme_file_uri('assets/images/qiki_eagerly_showing_off.png')); ?>"
     alt="">
</div> div for qiki to be placed atop of the image slider so that she moves with it. !-->
<?php endif; ?>


