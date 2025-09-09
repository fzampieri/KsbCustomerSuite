<?php

// TODO figure out composer autoloading and replace with `require __DIR__ . "/../../../vendor/autoload.php";
require __DIR__ . "/../../../vendor/adhocore/jwt/src/JWTException.php";
require __DIR__ . "/../../../vendor/adhocore/jwt/src/ValidatesJWT.php";
require __DIR__ . "/../../../vendor/adhocore/jwt/src/JWT.php";
require_once __DIR__ . "/../../../utils/KsbComponentUtils.php";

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

// Get the JWT issuer using the utility function
$container = JFactory::getContainer();
$utils = $container->get(KsbComponentUtils::class);

$payload = [
    "email" =>  $email,
    "isKsb" => $isKsbEmail || $isSuperUser, // TODO use KSB Joomla group
    "iss" => $utils->getJwtIssuer(),
];

$token   = $jwt->encode($payload);
$payload = $jwt->decode($token);

//print_r($token);
//print_r($payload);
?>
<div id="main-div">
    <iframe id="pp-iframe" src="<?=$this->iframeUrl?>?token=<?=$token?>" style="width: 95vw; max-width: unset; margin-left: 50%; transform: translateX(-50%); min-height: 500px" scrolling="no" frameBorder="0"></iframe>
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
        const pageType = "<?=$this->pageType?>";
        // If the page is ksbx-admin, use ksbxclaim.php, otherwise use claim.php
        (function() {
            var claimPage = pageType == "ksbx-admin" ? 'ksbxclaim.php' : 'claim.php';
            document.getElementById("pp-iframe").src = "<?=$this->ppSiteUrl?>/" + claimPage + "?id=" + window.location.hash.replace("#", "") + "&token=<?=$token?>";
        })();
    }

    document.addEventListener("DOMContentLoaded", function() {
      const iframeUrl = "<?=$this->iframeUrl?>";
      fetch(iframeUrl, { method: "HEAD", mode: "cors" })
        .then(response => {
          // If the request succeeds and doesn't throw a CORS error, we assume it's reachable.
          // You could also check response.ok if needed.
        })
        .catch(error => {
          // On network error or CORS failure
          const mainDiv = document.getElementById("main-div");
          if (mainDiv) {
            const msg = document.createElement("div");
            // msg.textContent = "Claims service could not be reached";
            if (iframeUrl.includes("pricing-devel")) {
              msg.textContent += "(VPN connection is required for test environment)";
            }
            msg.style.color = "gray";
            mainDiv.prepend(msg);
          }
        });
    });
</script>

</script>