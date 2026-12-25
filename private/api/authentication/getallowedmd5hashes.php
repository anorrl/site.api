<?php
	set_content_type(ARLTYPEJSON);

	use anorrl\Deployer;

	$key = $_GET['apiKey'] ?? "null";
	if(strcmp($key, CONFIG->arbiter->apikey) != 0)
		exit_http(403);

	$hash = Deployer::getLatestPlayerHash(true);

	if(!$hash)
		$hash = "";

	echo strtolower(json_encode([
		"data" => [
			$hash,
			"4172E290493519ABFA6C98A4704E8EFF"
		]
	]));
?>