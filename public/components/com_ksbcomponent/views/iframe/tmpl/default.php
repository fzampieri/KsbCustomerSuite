<?php

// TODO figure out composer autoloading and replace with `require __DIR__ . "/../../../vendor/autoload.php";
require __DIR__ . "/../../../vendor/adhocore/jwt/src/JWTException.php";
require __DIR__ . "/../../../vendor/adhocore/jwt/src/ValidatesJWT.php";
require __DIR__ . "/../../../vendor/adhocore/jwt/src/JWT.php";
use Ahc\Jwt\JWT;

$PP_JWT_SECRET = "ZizyJpcsA6kwFFfYFlCwG8BmVHzADuFc";
$jwt = new JWT($PP_JWT_SECRET, 'HS512', 1 * 60 * 60); // maxAge is in seconds

$user = JFactory::getUser();

$isSuperUser = false;
$email = "";
$isKsbEmail = false;

if ($user) {
    $isSuperUser = $user->authorise('core.admin');
    $email = $user->username; //by convention, KSB usernames are always emails
    $isKsbEmail = preg_match("/.+@ksb\.com/", $email);
}

$payload = [
    "email" =>  $email,
    "isKsb" => $isKsbEmail || $isSuperUser, // TODO use KSB Joomla group
];

$token   = $jwt->encode($payload);
$payload = $jwt->decode($token);

$url = JFactory::getApplication()->input->get('url', 'https://example.com', 'STRING');

//print_r($token);
//print_r($payload);
?>
<div id="main-div">
    <iframe id="pp-iframe" src="<?=$url?>?token=<?=$token?>" style="width: 100%; max-width: unset; min-height: 500px" scrolling="no" frameBorder="0"></iframe>
</div>

<script>
    if (navigator.userAgent.indexOf('Safari') !== -1 && navigator.userAgent.indexOf('Chrome') === -1) {
        // not supported b/c 3rd party cookies not allowed, which the PP iframe uses for auth
        document.getElementById("main-div").innerHTML = "Safari is not supported. Please use a different browser";
    }
    window.addEventListener("message", (event) => {
        if (event.data.height) {
            const height = event.data.height;
            document.getElementById("pp-iframe").style.height = (height + 200) + "px";
        }
        if (event.data.fragment) {
            window.location.hash = event.data.fragment;
        }
    }, false);

    if (window.location.hash) {
        document.getElementById("pp-iframe").src = "<?=$this->ppSiteUrl?>/claim.php?id=" + window.location.hash.replace("#", "");
    }
</script>