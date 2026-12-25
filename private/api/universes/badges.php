<?php
	use anorrl\Universe;
	
	set_content_type(ARLTYPEJSON);

	$universe = Universe::FromID(intval($universeId));
	$user = SESSION->user;

	if($universe && $user && $universe->isOwner($user)) {
		$badges = [];

		foreach($universe->getBadges(true) as $badge) {
			$thumbsurl = $badge->getThumbsUrl();
			if(!str_starts_with($thumbsurl, "http"))
				$thumbsurl = (CONFIG->prefer_https ? "https:" : "http:").$thumbsurl;
			$badges[] = [
				"BadgeId" => $badge->id,
				"Name" => $badge->name,
				"Secret" => $badge->secret,
				"Thumbnail" => [
					"Url" => $thumbsurl
				]
			];
		}

		// thanks cubp
		die(json_encode([
			"GameBadges" => $badges,
			"FinalPage" => true,
		]));
	}
?>
