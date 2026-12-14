<?php
/**
 * Rendert die ACF Flexible-Content-Felder aus `page_modules`
 * Erwartet pro Layout ein Partial unter: /template-parts/flex/layout-*.php
 */

if (!function_exists('have_rows') || !have_rows('page_modules')) {
  return;
}

$page_modules = get_field('page_modules') ?: [];
$gallery_composition_starts = [];
$gallery_composition_ends = [];
$gallery_composition_layouts = [
  'image_slider',
  'text_1col',
  'image_slider',
  'qiki_eagerly_showing_off',
];

for ($i = 0; $i <= count($page_modules) - count($gallery_composition_layouts); $i++) {
  $matches_gallery_composition = true;
  foreach ($gallery_composition_layouts as $offset => $layout) {
    if (($page_modules[$i + $offset]['acf_fc_layout'] ?? '') !== $layout) {
      $matches_gallery_composition = false;
      break;
    }
  }

  if ($matches_gallery_composition) {
    $gallery_composition_starts[$i + 1] = true;
    $gallery_composition_ends[$i + count($gallery_composition_layouts)] = true;
  }
}

while (have_rows('page_modules')) : the_row();
  $row_index = get_row_index();

  if (isset($gallery_composition_starts[$row_index])) {
    echo '<div class="qiki-gallery-composition">';
  }

  // Section-Optionen 
  $opts = [
    'name'       => get_row_layout(),
    'container' => get_sub_field('container')
  ?: (get_row_layout() === 'article_header' ? 'none' : 'container-lg'),
    'padding_y'  => get_sub_field('padding_y') ?: 'py-5',
    'bg'         => get_sub_field('background') ?: 'none',
    'id'         => get_sub_field('id-anchor') ?: '',
    'show_on'    => get_sub_field('show-on') ?: 'everywhere',
  ];

  // Öffne Section-Hülle nur, wenn Helper existieren – sonst simple Wrapper
  if (function_exists('section_open')) {
    section_open($opts);
  } else {
    $name = $opts['name'];
    $id   = $opts['id'] ? ' id="'.esc_attr($opts['id']).'"' : '';
    $cont = $opts['container'];
    $py   = $opts['padding_y'];
    echo '<section'.$id.' class="'.$name.' '.$py.'">';
    if ($cont !== 'none') echo '<div class="'.$cont.'">';
  }

  switch (get_row_layout()) {
    case 'intro':
      get_template_part('template-parts/flex/layout', 'intro'); break;

    case 'text_1col':
      get_template_part('template-parts/flex/layout', 'text-1col'); break;

    case 'text_2col':
      get_template_part('template-parts/flex/layout', 'text-2col'); break;

    case 'text_3col':
      get_template_part('template-parts/flex/layout', 'text-3col'); break;

    case 'text_4col':
      get_template_part('template-parts/flex/layout', 'text-4col'); break;

    case 'text_left_image_right':
      get_template_part('template-parts/flex/layout', 'text-left-image-right'); break;

    case 'image_left_text_right':
      get_template_part('template-parts/flex/layout', 'image-left-text-right'); break;

    case 'image_slider':
      get_template_part('template-parts/flex/layout', 'image-slider'); break;

    case 'bildboxen':
      get_template_part('template-parts/flex/layout', 'bildboxen'); break;

    case 'galerie':
      get_template_part('template-parts/flex/layout', 'galerie'); break;

    case 'tabs':
      get_template_part('template-parts/flex/layout', 'tabs'); break;

    case 'akkordeon':
      get_template_part('template-parts/flex/layout', 'akkordeon'); break;

    case 'breaker':
      get_template_part('template-parts/flex/layout', 'breaker'); break;

    case 'code_editor':
      get_template_part('template-parts/flex/layout', 'code-editor'); break;

    case 'google_map':
      get_template_part('template-parts/flex/layout', 'google-map'); break;

          case 'project_highlight':
      get_template_part('template-parts/flex/layout', 'project-highlight'); break;

        case 'qiki_putting_up_image':
      get_template_part('template-parts/flex/layout', 'qiki-putting-up-image'); break;

      case 'qiki_eagerly_showing_off':
      get_template_part('template-parts/flex/layout', 'qiki-eagerly-showing-off'); break;

      case 'qiki_calling_to_action':
      get_template_part('template-parts/flex/layout', 'qiki-calling-to-action'); break;

      case 'article_header':
      get_template_part('template-parts/flex/layout', 'article-header'); break;

      case 'galerie_02':
      get_template_part('template-parts/flex/layout', 'galerie-02'); break;
  }

  if (function_exists('section_close')) {
    section_close($opts);
  } else {
    if ($opts['container'] !== 'none') echo '</div>';
    echo '</section>';
  }

  if (isset($gallery_composition_ends[$row_index])) {
    echo '</div>';
  }

endwhile;