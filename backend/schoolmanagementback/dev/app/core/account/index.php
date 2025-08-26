<?php
$_GET['me'] = isset($_GET['me'])?$_GET['me']:"";
$content = "";

switch ($_GET['me']) {
    case 'profile':
        $content=__DIR__."/myprofile.php";
        break;
    case 'api':
        $content=__DIR__."/apiaccounts.php";
        break;
    
    default:
        $content = __DIR__."/accounts.php";
        break;
}
// print_r($content);
require __DIR__."/../dashboard/authenticatedlayout.php";