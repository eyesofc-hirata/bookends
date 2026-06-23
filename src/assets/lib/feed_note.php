<?php
header('Content-Type: text/html; charset=utf-8');
if (!ini_get('date.timezone')) {
	date_default_timezone_set('Asia/Tokyo');
}
require_once 'Feed.php';
$rss = Feed::loadRss('https://note.mu/bookends/rss');

$count = 1;
foreach ($rss->item as $item) {
	$note_feed[] = array(
		'link' => $item->link,
		'title' => $item->title,
		'date' => date("Y/m/d", (int) $item->timestamp)
	);

	if($count++ == 5) {
		break;
	}
}
