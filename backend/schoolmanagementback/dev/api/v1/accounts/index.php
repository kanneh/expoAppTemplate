<?php
require_once __DIR__ ."/../../../app/appuser.php";
global $coredb;

// Handle protected resource request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $headers = getallheaders();
    $headers['XClient'] = $headers['XClient']??$headers['HTTP_XClient']??$headers['xclient'];
    if (isset($headers['XClient'])) {
        $authHeader = $headers['XClient'];
        $uspart = explode(':', $authHeader);
        // print_r($coredb);
        // exit;
        $appRep = new AppUsersRepository($coredb);
        $user = $appRep->getByUsernameAndPassword($uspart[0], hashPassword($uspart[1]));
        if ($user) {
            // require getModuleFile('stockmanager', 'config.php');
            // require getModuleFile('stockmanager', 'models.php');
            if(isset($_GET['action'])){
                switch ($_GET['action']) {
                    default:
                        http_response_code(200);
                        echo json_encode($user);
                        break;
                }
            }else{
                http_response_code(422);
                echo json_encode(['error' => 'action parameter required']);
            }
        }else{
            http_response_code(401);
            echo json_encode(['error'=> 'Username/Password invalid '.json_encode($coreconfig)]);
        }
        exit;
    }

    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized','headers' => $headers]);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Method not allowed']);