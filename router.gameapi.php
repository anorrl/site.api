<?php

	// game apis
	route('GET',      '/thumbs/', '/private/thumbs/index.php');
	
	//route('GET',      '//asset/', '/private/api/assetdeliverer.php');
	route('GET',      '/asset/', '/private/api/assetdeliverer.php');
	route('GET',      '/Asset/', '/private/api/assetdeliverer.php');
	
	route('GET',      '/Users/[i:userId]', '/private/api/users/data.php');
	route('GET',      '/users/[i:userId]/canmanage/[i:placeId]', '/private/api/users/canmanage.php');
	route('GET',      '//users/[i:userId]/canmanage/[i:placeId]', '/private/api/users/canmanage.php');
	route('GET',      '/users/get-by-username', '/private/api/users/get-by-username.php');
	route('GET',      '/users/emotes', '/private/api/users/get-emotes.php');
	route('GET',      '/users/get-icon', '/private/api/users/get-icon.php');
	route('GET',      '/users/[i:id]/friends', '/private/api/users/get-friends.php', false);

	route('GET|POST', '/Data/Upload.ashx', '/private/api/ide/upload.php');
	

	route('GET|POST', '/ide/toolbox/items', '/private/api/toolbox/items.php');
	route('GET|POST', '/IDE/Toolbox/Search', '/private/api/toolbox/search.php');
	route('GET|POST', '/IDE/Toolbox/GetTotalNumberOfResults', '/private/api/toolbox/gettotalnumber.php');

	route('GET|POST', '/Sets/SetHandler.ashx', '/private/api/sets/setshandler.php');

	route('GET',      '/Game/Tools/ThumbnailAsset.ashx', '/private/thumbs/rawasset.php');
	route('GET',      '/Thumbs/Avatar.ashx', '/private/thumbs/player.php');
	route('GET',      '/thumbs/avatar.ashx', '/private/thumbs/player.php');
	route('GET',      '/Thumbs/RawAsset.ashx', '/private/thumbs/rawasset.php');
	route('GET',      '/Thumbs/Asset.ashx', '/private/thumbs/rawasset.php');
	route('GET',      '/thumbnail/avatar-headshot', '/private/thumbs/headshot.php');

	route('GET',      '/Game/LuaWebService/HandleSocialRequest.ashx', '/private/api/social/socialrequests.php');
	route('GET|POST', '/game/PlaceLauncher.ashx', '/private/api/gamescripts/placelauncher.php');
	route('GET|POST', '/Game/PlaceLauncher.ashx', '/private/api/gamescripts/placelauncher.php');

	// signed luas
	route('GET',      '/Game/PlaceSpecificScript.slua', '/private/api/gamescripts/placespecificscript.php');
	route('GET',      '/Game/LoadPlaceInfo.slua', '/private/api/gamescripts/loadplaceinfo.php');
	route('GET',      '/game/gameserver.slua', '/private/api/gamescripts/gameserver.php');
	route('GET',      '/game/visit.slua', '/private/api/gamescripts/visit.php');
	route('GET',      '/game/edit.slua', '/private/api/gamescripts/edit.php');

	route('GET',      '/Game/PlaceSpecificScript.ashx', '/private/api/gamescripts/placespecificscript.php');
	route('GET',      '/Game/LoadPlaceInfo.ashx', '/private/api/gamescripts/loadplaceinfo.php');
	route('GET',      '/game/join.ashx', '/private/api/gamescripts/join.php');

	route('GET',      '/GetAllowedMD5Hashes/', '/private/api/authentication/getallowedmd5hashes.php');
	route('GET',      '/GetAllowedSecurityKeys/', '/private/api/authentication/getallowedsecuritykeys.json');
	route('GET',      '/GetAllowedSecurityVersions/', '/private/api/authentication/getallowedsecurityversions.json');

	route('GET',      '/Setting/QuietGet/AndroidAppSettings/', '/private/api/settings/ClientSettings.json');
	route('GET',      '/Setting/QuietGet/ClientAppSettings/', '/private/api/settings/ClientSettings.json');
	route('GET',      '/Setting/QuietGet/ClientSharedSettings/', '/private/api/settings/ClientSettings.json');
	route('GET',      '/Setting/QuietGet/StudioAppSettings/', '/private/api/settings/ClientSettings.json');
	route('GET',      '/Setting/QuietGet/ClientSettings/', '/private/api/settings/ClientSettings.json');

	route('GET',      '/Setting/QuietGet/ACCService'.CONFIG->arbiter->key.'/', '/private/api/settings/ACCService.json');
	route('GET',      '/Setting/QuietGet/ACCSettings'.CONFIG->arbiter->key.'/', '/private/api/settings/ACCService.json');
	route('GET',      '/Setting/QuietGet/WindowsBootstrapperSettings/', '/private/api/settings/Bootstrapper.json');
	route('GET',      '/Setting/QuietGet/WindowsStudioBootstrapperSettings/', '/private/api/settings/Bootstrapper.json');

	route('GET|POST', '/v1.0/MultiIncrement/', '/private/templates/responses/nothing.txt');
	route('GET|POST', '/Error/Dmp.ashx', '/private/templates/responses/nothing.txt');
	route('GET|POST', '/v1.1/Counters/Increment/', '/private/templates/responses/nothing.txt');
	route('GET|POST', '/v1.1/counters/increment/', '/private/templates/responses/nothing.txt');
	route('GET|POST', '/game/report-stats', '/private/templates/responses/nothing.txt');
	route('GET|POST', '/game/validate-machine', '/private/templates/responses/success.json');
	route('GET|POST', '/mac-address/validate-machine', '/private/templates/responses/success.json');
	
	route("POST",     "/login/v1", "/private/api/authentication/login.php");
	route('GET',      '/Login/Negotiate.ashx', '/private/api/authentication/negotiate.php');
	route('GET',      '/Login/RequestAuth.ashx', '/private/api/authentication/requestauth.php');
	route('GET',      '/login/RequestAuth.ashx', '/private/api/authentication/requestauth.php');
	route('GET',      '/game/GetCurrentUser.ashx', '/private/api/authentication/getcurrentuser.php');
	route('GET',      '/Game/GetCurrentUser.ashx', '/private/api/authentication/getcurrentuser.php');

	route('GET',      '/game/logout.aspx', '/private/api/authentication/logout.php');
	
	// kinda useless tbh
	route('GET',      '/game/players/[*:id]', '/private/api/users/players.php');
	route('GET',      '/game/players/[*:id]/', '/private/api/users/players.php');
	route('GET',      '//game/players/[*:id]/', '/private/api/users/players.php');
	
	route('GET|POST', '/persistence/getV2', '/private/api/persistence/getv2.php');
	route('POST',     '/persistence/getSortedValues', '/private/api/persistence/getsortedvalues.php');
	route('POST',     '/persistence/increment', '/private/api/persistence/increment.php');
	route('POST',     '/persistence/set', '/private/api/persistence/set.php');
	route('GET|POST', '/Persistence/SetBlob.ashx', '/private/api/datastores/setblob.php');
	route('GET|POST', '/Persistence/GetBlob.ashx', '/private/api/datastores/getblob.php');

	route('GET',      '/userblock/getblockedusers', '/private/api/social/getblockedusers.php');
	route('GET',      '/user/following-exists', '/private/api/social/following-exists.php');
	route('GET',      '/user/get-friendship-count', '/private/api/social/get-friendship-count.php');
	route('GET|POST', '/user/follow', '/private/api/social/follow.php');
	route('GET|POST', '/user/unfollow', '/private/api/social/unfollow.php');
	route('GET|POST', '/user/request-friendship', '/private/api/social/request-friendship.php');
	route('GET|POST', '/user/decline-friend-request', '/private/api/social/decline-friend-request.php');
	route('GET|POST', '/Game/AreFriends', '/private/api/social/arefriends.php');

	route('POST',     '/Game/Badge/AwardBadge.ashx', '/private/api/badges/award.php');
	route('GET|POST', '/Game/Badge/HasBadge.ashx', '/private/api/badges/has.php');
	route('GET|POST', '/Game/Badge/IsBadgeDisabled.ashx', '/private/api/badges/isdisabled.php');

	route('GET',      '/universes/get-universe-containing-place', '/private/api/universes/get-universe-containing-place.php');
	route('GET',      '/places/[i:placeId]/settings', '/private/api/places/settings.php');
	route('GET',      '/universes/get-info', '/private/api/universes/get-info.php');
	route('GET',      '/universes/validate-place-join', '/private/api/universes/validate-place-join.php');
	route('GET',      '/universes/[i:universeId]/get-places', '/private/api/universes/get-universe-places.php');
	route('POST',     '/universes/[i:universeId]/removeplace',     '/private/api/universes/removeplace.php');
	route('POST',     '/universes/[i:universeId]/setrootplace',    '/private/api/universes/setrootplace.php');
	route('POST',     '/universes/[i:universeId]/removebadge',    '/private/api/universes/removebadge.php');
	route('POST',     '/universes/[i:universeId]/togglebadge',    '/private/api/universes/togglebadge.php');

	route('GET',      '/developerproducts/list', '/private/api/universes/developerproducts.php');
	route('GET',      '/universes/[i:universeId]/badges', '/private/api/universes/badges.php');
	
	route('GET',      '/ide/places/defaultsettings', '/private/api/places/defaultsettings.php');
	route('POST',     '/ide/places/create',          '/private/api/places/new.php');
	route('POST',     '/ide/places/[i:placeId]/updatesettings', '/private/api/places/edit.php');

	// aliases
	route('GET',      '/universes/get-aliases',  '/private/api/universes/alias/get.php');
	route('POST',     '/universes/create-alias', '/private/api/universes/alias/create.php');
	route('POST',     '/universes/update-alias', '/private/api/universes/alias/update.php');
	route('POST',     '/universes/delete-alias', '/private/api/universes/alias/remove.php');
	
	// cloud editing
	route('GET',      '/universes/[i:universeId]/cloudeditenabled', '/private/api/universes/cloudedit/isenabled.php');
	route('POST',     '/universes/[i:universeId]/enablecloudedit',  '/private/api/universes/cloudedit/enable.php');
	route('POST',     '/universes/[i:universeId]/disablecloudedit', '/private/api/universes/cloudedit/disable.php');

	route('GET',      '/universes/[i:universeId]/listcloudeditors', '/private/api/universes/cloudedit/editors/list.php');
	route('POST',     '/universes/[i:universeId]/addcloudeditor',   '/private/api/universes/cloudedit/editors/add.php');
	route('POST',     '/universes/[i:universeId]/removecloudeditor','/private/api/universes/cloudedit/editors/remove.php');
	
	route('POST',     '/data/upload/json', '/private/api/universes/upload.php');

	route('GET',      '/Asset/BodyColors.ashx', '/private/api/character/bodycolors.php');
	route('GET',      '/Asset/CharacterFetch.ashx', '/private/api/character/characterfetch.php');

	route('GET|POST', '/game/MachineConfiguration.ashx', '/private/api/authentication/machineconfiguration.txt');
	route('GET|POST', '/Game/MachineConfiguration.ashx', '/private/api/authentication/machineconfiguration.txt');

	route('GET',      '/Game/Tools/InsertAsset.ashx', '/private/api/insertasset.php');

	route('GET',      '/UploadMedia/PostImage.aspx', '/private/api/uploadmedia/postimage.php');
	route('GET',      '/UploadMedia/UploadVideo.aspx', '/private/api/uploadmedia/uploadvideo.php');

	route('GET|POST', '/moderation/v2/filtertext', '/private/api/moderation/filtertext.php');
	route('GET|POST', '//moderation/filtertext/', '/private/api/moderation/filtertext.php');
	route('GET|POST', '/moderation/filtertext/', '/private/api/moderation/filtertext.php');

	route('GET',      '/marketplace/productinfo', '/private/api/marketplace/productinfo.php');
	route('GET',      '/Marketplace/ProductInfo', '/private/api/marketplace/productinfo.php');
	route('GET',      '/marketplace/productDetails', '/private/api/marketplace/productinfo.php');
	route('GET',      '/marketplace/purchase', '/private/api/marketplace/purchase.php');
	route('GET',      '/ownership/hasasset', '/private/api/marketplace/hasasset.php');
	route('GET',      '/ownership/hasAsset', '/private/api/marketplace/hasasset.php');
	route('GET',      '/gametransactions/getpendingtransactions/', '/private/api/marketplace/getpendingtransactions.php');
	route('GET',      '/gametransactions/getpendingtransactions', '/private/api/marketplace/getpendingtransactions.php');
	route('GET',      '/currency/balance', '/private/api/marketplace/balance.php');

	route('GET',      '/signup/is-username-valid', '/private/api/mobile/is-username-valid.php');
	route('GET',      '/signup/is-password-valid', '/private/api/mobile/is-password-valid.php');
	route('GET',      '/UserCheck/getrecommendedusername', '/private/api/mobile/getrecommendedusername.php');

	route('GET|POST', '/mobileapi/login', '/private/api/mobile/login.php');
	route('GET|POST', '/mobileapi/securesignup', '/private/api/mobile/securesignup.php');

	route('GET',      '/UserCheck/getrecommendedusername', '/private/api/mobile/getrecommendedusername.php');

	route('GET',      '/asset', '/private/api/assetdeliverer.php');
?>
