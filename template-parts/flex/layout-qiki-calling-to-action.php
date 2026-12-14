<?php
$left_image_id   = get_sub_field('left_aligned_image');
$center_image_id = get_sub_field('center_aligned_image');
$right_image_id  = get_sub_field('right_aligned_image');
$cta              = get_sub_field('button_painting');

$cta_url    = is_array($cta) && !empty($cta['url']) ? $cta['url'] : '';
$cta_title  = is_array($cta) && !empty($cta['title']) ? $cta['title'] : '';
$cta_target = is_array($cta) && !empty($cta['target']) ? $cta['target'] : '_self';
$cta_rel    = $cta_target === '_blank' ? 'noopener noreferrer' : '';
?>
<div class="qiki-cta-scene">
  <?php if ($left_image_id) : ?>
    <?php echo wp_get_attachment_image($left_image_id, 'large', false, [
      'class'    => 'qiki-cta-scene__image qiki-cta-scene__image--left',
      'alt'      => '',
      'loading'  => 'lazy',
      'decoding' => 'async',
    ]); ?>
  <?php endif; ?>

  <?php if ($right_image_id) : ?>
    <?php echo wp_get_attachment_image($right_image_id, 'large', false, [
      'class'    => 'qiki-cta-scene__image qiki-cta-scene__image--right',
      'alt'      => '',
      'loading'  => 'lazy',
      'decoding' => 'async',
    ]); ?>
  <?php endif; ?>

  <div class="qiki-cta-scene__center-group">
    <?php if ($center_image_id) : ?>
      <?php echo wp_get_attachment_image($center_image_id, 'large', false, [
        'class'    => 'qiki-cta-scene__image qiki-cta-scene__image--center',
        'alt'      => '',
        'loading'  => 'lazy',
        'decoding' => 'async',
      ]); ?>
    <?php endif; ?>

    <?php if ($cta_url) : ?>
      <a class="qiki-cta-scene__cta"
         href="<?php echo esc_url($cta_url); ?>"
         target="<?php echo esc_attr($cta_target); ?>"
         <?php if ($cta_rel) : ?>rel="<?php echo esc_attr($cta_rel); ?>"<?php endif; ?>>
        <img
          class="qiki-cta-scene__cta-image"
          src="<?php echo esc_url(get_theme_file_uri('assets/images/Volunteering_Button.png')); ?>"
          alt="<?php echo esc_attr(__('Volunteer application', 'projecttheme')); ?>"
          loading="lazy"
          decoding="async">
      </a>
    <?php endif; ?>
  </div>
</div>
