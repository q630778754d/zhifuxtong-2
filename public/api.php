<?php
$row_url = 'http://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'];
$path_parts = pathinfo($row_url);
if (!isset($path_parts['filename']) || !$path_parts['filename']) exit('出错的了');
if (isset($_POST['pid'])) {
	$post = http_build_query($_POST, null, '&amp;');
	$post = htmlspecialchars_decode($post);
	$_SERVER['QUERY_STRING'] = $post;
}
$href_url = 'http://'.$_SERVER['HTTP_HOST'].'/api/Pay/api'.(empty($_SERVER['QUERY_STRING'])?'':'?'.$_SERVER['QUERY_STRING']);
$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, $href_url);
curl_setopt($curl, CURLOPT_USERAGENT, 'Mozilla/4.0 (compatible; MSIE 7.0; Windows NT 5.1; .NET CLR 2.0.50727; .NET CLR 3.0.04506.30; GreenBrowser)');
curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($curl, CURLOPT_HEADER, false);
curl_setopt($curl, CURLOPT_CONNECTTIMEOUT , 10);
curl_setopt($curl, CURLOPT_TIMEOUT, 10);
$data = curl_exec($curl);
curl_close($curl);
exit($data);
