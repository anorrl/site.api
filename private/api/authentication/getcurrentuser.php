<?php
	$old_format = true;
	if($old_format) {
		set_content_type(ARLTYPEPLAIN);
		
		exit(strval(ARLAUTH ? SESSION->user->id : -1));
	}else {
		set_content_type(ARLTYPEJSON);

		$response = [];

		if(ARLAUTH) {
			$response = [
				"UserId" => SESSION->user->id,
				"Name" => SESSION->user->name
			];
		}

		die(json_encode($response));
	}
?>