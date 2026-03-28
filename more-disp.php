<?php

require_once("../../../wp-load.php");
require_once("../../../wp-config.php");
$now_post_num = $_POST['now_post_num'];
$get_post_num = $_POST['get_post_num'];
$next_now_post_num = $now_post_num + $get_post_num;
$next_get_post_num = $get_post_num + $get_post_num;

$sql = "SELECT $wpdb->posts.ID FROM $wpdb->posts WHERE $wpdb->posts.post_type = 'post' AND $wpdb->posts.post_status = 'publish' ORDER BY $wpdb->posts.post_date DESC LIMIT %d, %d";
$pre = $wpdb->prepare($sql,$now_post_num,$get_post_num);
$results = $wpdb->get_results($pre);

$next_pre = $wpdb->prepare($sql,$next_now_post_num,$next_get_post_num);
$next_results = $wpdb->get_results($next_pre);

$noDataFlg = 0;
if ( count($results) < $get_post_num || !count($next_results) ) {
	$noDataFlg = 1;
}

$html = "";

foreach ($results as $result) {
	$custom_fields = get_post_custom($result->ID);
	$categories = get_the_terms($result->ID, "category");

	$html .= '<div class="hamachonews">';
	$html .= '<a href="http://hamacho.jp/'.$categories[0]->slug.'/p='.$result->ID.'.html" class="bwWrapper"><img src="'.$custom_fields['display_image'][0].'" alt="'.$custom_fields['display_title'][0].'"></a>';
	$html .= '<div  class="txtarea"><a href="http://hamacho.jp/'.$categories[0]->slug.'/p='.$result->ID.'.html">';
	$html .= '<ul class="clearfix">';
	$html .= '<li>'.$custom_fields['display_number'][0].'</li>';
	$html .= '<li>'.get_the_time('Y/m/d', $result->ID).'</li>';
	$html .= '</ul>';
	$html .= '<h3>'.$custom_fields['display_title'][0].'</h3>';
	// $html .= '<h3><a href="http://hamacho.jp/'.$categories[0]->slug.'/p='.$result->ID.'.html">'.$custom_fields['display_title'][0].'</a></h3>';
	// $html .= '<a href="http://hamacho.jp/'.$categories[0]->slug.'/p='.$result->ID.'.html">'.$custom_fields['display_text'][0].'</a>';
	$html .= '</a></div>';
	$html .= '</div>';
}

$returnObj = array();
$returnObj = array(
	'noDataFlg' => $noDataFlg,
	'html' => $html,
);
$returnObj = json_encode($returnObj);

echo $returnObj;

?>
