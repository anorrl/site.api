<?php
	use anorrl\Deployer;
	set_content_type(ARLTYPEJSON);

	$key = $_GET['apiKey'] ?? "null";
	if(strcmp($key, CONFIG->arbiter->apikey) != 0)
		exit_http(403);

	echo json_encode(["data" => Deployer::getSecurityVersions()]);
?>