<?php
	set_content_type(ARLTYPEJSON);

	use anorrl\Deployer;

	$hash = Deployer::getLatestPlayerHash(true);

	if(!$hash)
		$hash = "";

	echo strtolower(json_encode([
		"data" => [
			$hash,
			"F3422DEA4B50B79A33A10EB507E5184E"
		]
	]));
?>