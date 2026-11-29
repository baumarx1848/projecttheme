<?php
/**
 * Galerie mit individuellen Seitenlinks.
 * Felder: gallery_items (image ID, destination URL), show_captions (bool)
 */
$items         = get_sub_field('gallery_items') ?: [];
$show_captions = (bool) get_sub_field('show_captions');
?>
<?php if (!empty($items)): ?>
<div class="row g-3">
  <?php foreach ($items as $index => $item):
    $img_id = isset($item['image']) ? (int) $item['image'] : 0;
    $destination = isset($item['destination']) ? $item['destination'] : '';

    if (!$img_id) {
      continue;
    }

    $caption = wp_get_attachment_caption($img_id);
    $figure_class = 'gallery-item-' . ($index + 1);
  ?>
  <div class="col-6 col-md-4 col-lg-3">
    <figure class="figure w-100 gallery-item <?php echo esc_attr($figure_class); ?>">
      <?php if ($destination): ?>
        <a href="<?php echo esc_url($destination); ?>">
      <?php endif; ?>
          <div class="ratio ratio-1x1 mb-2">
            <?php echo wp_get_attachment_image($img_id, 'medium', false, ['class' => 'w-100 h-100 object-fit-cover rounded', 'loading' => 'lazy', 'decoding' => 'async']); ?>
          </div>
      <?php if ($destination): ?>
        </a>
      <?php endif; ?>
      <?php if ($show_captions && $caption): ?>
        <figcaption class="figure-caption small"><?php echo esc_html($caption); ?></figcaption>
      <?php endif; ?>
    </figure>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>
