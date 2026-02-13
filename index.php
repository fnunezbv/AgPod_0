<?php

date_default_timezone_set(timezoneId: 'America/Argentina/Buenos_Aires');

$count = 0;
$value = $_COOKIE["PHPSESSID"];
foreach ($_COOKIE as $key => $value) {
    if ($key == "PHPSESSID") {
        $count++;
    }
}
if ($count > 0) {
    //Destory all cookies here
    foreach ($_COOKIE as $key => $value) {
        setcookie(name: $key, value: "", expires_or_options: time() - 3600, path: "/");
        echo "PHPSESSID Item is a  " . $_COOKIE["PHPSESSID"];
    }
}

//phpinfo(); // Show PHP configuration info

header(header: "Location: MainMnu.php");