<?php

$cookie_name = "user_login";

if (isset($_REQUEST["remember"]) and isset($_REQUEST["usrname"])) {
    if ($_REQUEST["remember"] == "on") {
        $cookie_Value = $_REQUEST["usrname"];
        setcookie($cookie_name, $cookie_Value, time() + (86400 * 30), "/");
    }
}
