<?php

$client_id = "954153900416-sjr6h0rml3uqf76mte9ko0clvfsmdg5b.apps.googleusercontent.com";
$redirect_uri = "http://localhost/PHP/totaList/google-callback.php";

$scope = "email profile";

$url = "https://accounts.google.com/o/oauth2/v2/auth?" . http_build_query([
    'client_id' => $client_id,
    'redirect_uri' => $redirect_uri,
    'response_type' => 'code',
    'scope' => $scope,
    'access_type' => 'online',
    'prompt' => 'select_account'
]);

header("Location: $url");
exit();