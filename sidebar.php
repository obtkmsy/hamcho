<?php
global $this_category;
// IDからカテゴリー情報を取得
$this_category = get_category($cat);

// イベント投稿の場合は、「エリアガイド」カテゴリと同じ表示
if (get_post_type( get_the_ID() ) == 'event') {
    $this_category = get_category_by_slug( 'areaguide');
}

// 親カテゴリーがある場合取得
if ($this_category->parent) {
    $this_category = get_category($this_category->parent);
}
?>

<div class="sidebar">

 <?php
  global $this_category;
  $categories = get_categories(array(
  'child_of' => $this_category->term_id,
  'taxonomy' => array('category'),
  'hide_empty' => 0,
  ));
  if ($categories):
 ?>

 <h1><img src="<?= get_template_directory_uri(); ?>/image/common/ttl-category.svg" width="92" height="20" alt="Category"></h1>
  <ul>
   <?php foreach($categories as $value): ?>
   <li><a href="<?= esc_url(get_category_link($value->term_id)) ?>"><?= esc_html($value->name) ?> [<?= esc_html($value->count) ?>]</a></li>
   <?php endforeach; ?>

   <?php
   // イベントのカテゴリを取得
    $args = array(
                'taxonomy' => 'event-category',
                'orderby' => 'name',
                'order'   => 'ASC'
            );

    $cats = get_categories($args);

    foreach($cats as $cat) {
   ?>
      <li><a href="<?= get_category_link( $cat->term_id ); ?>">
           <?php echo $cat->name; ?>[<?= esc_html($cat->count); ?>]
      </a></li>
    <?php } ?>
  </ul>
 <?php endif; // $categories ?>
 <?php // カレンダー表示
    $fullCalendar = eo_get_event_fullcalendar(
        array (
            'headerright' => "prev,next",
            'titleformatmonth' => "Y年 F",
            'titleformatday' => "Y年 F j日",
            'columnformatday' => 'F j日',
            'columnformatmonth' => 'D',
            'tooltip' => false,
            // 'compact' => true,
            'responsive' => false,
        )
    );
    echo $fullCalendar;
  ?>

</div>
