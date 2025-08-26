<?php
session_unset();
session_destroy();
$ev_mod = 'core';
$ev_act = 'logout';
$ev_obj = null;
$ev_msg = 'User logged out';
dispatchEvent('user_logout',[
    'module'=>$ev_mod,
    'action'=>$ev_act,
    'object'=>$ev_obj,
    'message'=>$ev_msg
]);
header("Location: ".getCoreUrl("account/login.php"));