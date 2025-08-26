<?php
require_once __DIR__ ."/../../../app/appuser.php";


// Handle protected resource request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $headers = getallheaders();
    $headers['XClient'] = $headers['XClient']??$headers['HTTP_XClient']??$headers['xclient'];
    if (isset($headers['XClient'])) {
        $authHeader = $headers['XClient'];
        $uspart = explode(':', $authHeader);
        $appRep = new AppUsersRepository($coredb);
        $user = $appRep->getByUsernameAndPassword($uspart[0], hashPassword($uspart[1]));
        if ($user) {
            require getModuleFile('schoolregister', 'config.php');
            require getModuleFile('schoolregister', 'models.php');
            require getCoreFile('models.php');

            // Read the raw JSON data from the request body
            $json_data = file_get_contents('php://input');

            // Decode the JSON data into a PHP associative array
            $request_data = json_decode($json_data, true);

            // Check if decoding was successful
            // if ($request_data === null && json_last_error() !== JSON_ERROR_NONE) {
            //     // Handle JSON decoding error
            //     http_response_code(400); // Bad Request
            //     $error_message = 'Invalid JSON data received: ' . json_last_error_msg();
            //     echo json_encode(['error' => $error_message]);
            //     exit();
            // }

            // print_r($request_data);

            if(isset($_GET['action'])){
                switch ($_GET['action']) {
                    case 'checkusername':
                        if(empty($_POST)){
                            $_POST = $request_data;
                        }
                        if($user->has('viewstudents')){
                            unset($_POST['KACTION']);
                            if(isset($_POST['username'])){
                                $mdAccounts->where("username = ?", [$_POST['username']]);
                                // print_r($_POST);
                            }
                            echo json_encode($mdAccounts->process($_POST)->_out['data']);
                        }else{
                            http_response_code(403);
                            echo json_encode(['error' => 'Unauthorized action']);
                        }
                        break;
                    case 'viewstudents':
                        // echo json_encode($_POST);

                        if(empty($_POST)){
                            $_POST = $request_data;
                            // echo "No POST data, using request data: ";
                            // print_r($request_data);
                        }
                        if($user->has('viewstudents')){
                            unset($_POST['KACTION']);
                            if(isset($_GET['id'])){
                                $mdVStudent->where('st.id = ?', [$_GET['id']]);
                            }
                            if(isset($_POST['username'])){
                                $mdVStudent->where("u.username = ?", [$_POST['username']]);
                            }
                            if(isset($_POST['fullname'])){
                                $mdVStudent->where("st.fullname LIKE ?", ['%'.$_POST['fullname'].'%']);
                            }
                            if(isset($_POST['email'])){
                                $mdVStudent->where("st.email LIKE ?", ['%'.$_POST['email'].'%']);
                            }
                            if(isset($_POST['mobile'])){
                                $mdVStudent->where("st.mobile LIKE ?", ['%'.$_POST['mobile'].'%']);
                            }
                            if(isset($_POST['incollege'])){
                                $mdVStudent->where("st.incollege = ?", [$_POST['incollege']]);
                            }
                            if(isset($_POST['publishresult'])){
                                $mdVStudent->where("st.publishresult = ?", [$_POST['publishresult']]);
                            }
                            if(isset($_POST['status'])){
                                $mdVStudent->where("u.status = ?", [$_POST['status']]);
                            }
                            if(isset($_POST['updatedat'])){
                                $mdVStudent->WHERE("st.updated_at >= ?", [$_POST['updatedat']]);
                            }
                            if(isset($_POST['createdat'])){
                                $mdVStudent->where("st.created_at >= ?", [$_POST['createdat']]);
                            }
                            // echo json_encode($_POST);
                            // echo json_encode($mdVStudent->process($_POST));
                            // echo json_encode($mdVStudent->process($_POST)->_out);
                            echo json_encode($mdVStudent->process($_POST)->_out['data']);
                        }else{
                            http_response_code(403);
                            echo json_encode(['error' => 'Unauthorized action']);
                        }
                        break;
                    case 'syncapi':
                        if(empty($_POST)){
                            $_POST = $request_data;
                        }

                        $data = $_POST['data'] ?? [];
                        $response = [];
                        $errors=[];
                        $markedfordelete = $_POST['markedfordelete'] ?? [];

                        if(!empty($data)){
                            if($user->has('addstudent') || $user->has('registerstudent')){
                                $mdAccounts->query("begin");
                                $mdStudent->query("begin");
                                for ($i=0; $i < count($data); $i++) { 
                                    $student = $data[$i];
                                    $stu = [
                                        'KACTION' => 'create',
                                        'fullname' => $student['fullname'] ?? '',
                                        'username' => $student['username'] ?? '',
                                        'password' => hashPassword($student['password'] ?? ''),
                                        'email' => $student['email'] ?? ''
                                    ];
                                    $st = [
                                        'KACTION' => 'create',
                                        'mobile' => $student['mobile'] ?? '',
                                        'incollege' => $student['incollege'] ?? 0,
                                        'publishresult' => $student['publishresult'] ?? 0
                                    ];
                                    $isEdit = 0;
                                    if((isset($student['id']) && $student['id'] && isset($student['uid']) && $student['uid']) || $student['synctype'] == 'edit'){
                                        $isEdit = 1;
                                        $stu['KACTION'] = 'update';
                                        $stu['id'] = $student['uid'];
                                        $stu['updated_at'] = date("Y-m-d H:i:s");
                                        $st['KACTION'] = 'update';
                                        $st['id'] = $student['id'];
                                        $st['updated_at'] = date("Y-m-d H:i:s");
                                    }
                                    $mdAccounts->process($stu);
                                    if(!$mdAccounts->_out['error']){
                                        if(!$isEdit){
                                            $st['uid'] = $mdAccounts->lastId();
                                        }
                                        $mdStudent->process($st);
                                        if($mdStudent->_out['error']){
                                            $errors[] = $mdStudent->_out['error'];
                                            break;
                                        }else{
                                            if(!$isEdit){
                                                $data[$i]['id'] = $mdStudent->lastId();
                                            }else{
                                                $response[] = [$stu,$st];
                                            }
                                        }
                                    }else{
                                        $errors[] = $mdAccounts->_out['error'];
                                        break;
                                    }
                                }
                                if(empty($errors)){
                                    $mdAccounts->query("commit");
                                    $mdStudent->query("commit");
                                    // echo json_encode(['success' => true, 'message' => 'All students added successfully']);
                                }
                                else{
                                    $mdAccounts->query("rollback");
                                    $mdStudent->query("rollback");
                                    // echo json_encode(['success'=>false,'error' => 'Failed to add some students. Errors: '.implode(', ', $errors)]);
                                }
                            }else{
                                $error[] = 'You donot have permission to add students.';
                            }
                        }

                        if(!empty($markedfordelete)){
                            if($user->has('addstudent') || $user->has('registerstudent')){
                                $mdAccounts->query("begin");
                                $mdStudent->query("begin");
                                for ($i=0; $i < count($markedfordelete); $i++) { 
                                    $student = $markedfordelete[$i];
                                    $stu = [
                                        'KACTION' => 'update',
                                        'status' => 'Inactive',
                                        'id'=>$student['uid'],
                                        'updated_at'=>date("Y-m-d H:i:s")
                                    ];
                                    $st = [
                                        'KACTION' => 'update',
                                        'id'=>$student['id'],
                                        'synctype'=>'delete',
                                        'updated_at'=>date("Y-m-d H:i:s")
                                    ];
                                    if(!$_POST['deleted']){
                                        $_POST['deleted'] = [];
                                    }

                                    $_POST['deleted'][] = [$stu,$st];
                                    $mdAccounts->process($stu);
                                    if(!$mdAccounts->_out['error']){
                                        $mdStudent->process($st);
                                        if($mdStudent->_out['error']){
                                            $errors[] = $mdStudent->_out['error'];
                                            break;
                                        }
                                    }else{
                                        $errors[] = $mdAccounts->_out['error'];
                                        break;
                                    }
                                }
                                if(empty($errors)){
                                    $mdAccounts->query("commit");
                                    $mdStudent->query("commit");
                                    // echo json_encode(['success' => true, 'message' => 'All students added successfully']);
                                }
                                else{
                                    $mdAccounts->query("rollback");
                                    $mdStudent->query("rollback");
                                    // echo json_encode(['success'=>false,'error' => 'Failed to add some students. Errors: '.implode(', ', $errors)]);
                                }
                            }else{
                                $error[] = 'You donot have permission to add students.';
                            }
                        }
                        if(!empty($errors)){
                            http_response_code(422);
                            echo json_encode(['success'=>false,'error' => 'Failed to add some students. Errors: '.implode(', ', $errors)]);
                            return;
                        }
                        if(isset($_POST['updatedat'])){
                            $mdVStudent->where("st.updated_at > ?", [$_POST['updatedat']]);
                        }

                        $mdv = $mdVStudent;

                        echo json_encode(
                            [
                                'success' => true,
                                'message' => 'Students record synced successfully',
                                'yourdata' => $data,
                                // 'data' => $mdVStudent->where("(st.synctype != ? OR st.synctype IS NULL)",['delete'])->process([])->_out['data'],
                                'data' => $mdVStudent->process([])->_out['data'],
                                // 'sql' => $mdVStudent->_out['sql'],
                                // "edited"=>$response,
                                // 'post'=>$_POST
                            ]
                        );
                        
                        break;
                    case 'addstudent':
                        if(empty($_POST)){
                            $_POST = $request_data;
                        }
                        if($user->has('addstudent') || $user->has('registerstudent')){
                            $stu = [
                                'KACTION' => 'create',
                                'fullname' => $_POST['fullname'] ?? '',
                                'username' => $_POST['username'] ?? '',
                                'password' => hashPassword($_POST['password'] ?? ''),
                                'email' => $_POST['email'] ?? ''
                            ];
                            $st = [
                                'KACTION' => 'create',
                                'mobile' => $_POST['mobile'] ?? '',
                                'incollege' => $_POST['incollege'] ?? 0,
                                'publishresult' => $_POST['publishresult'] ?? 0
                            ];
                            $mdAccounts->process($stu);
                            if(!$mdAccounts->_out['error']){
                                $st['uid'] = $mdAccounts->lastId();
                                $mdStudent->process($st);
                                if(!$mdStudent->_out['error']){
                                    echo json_encode(['success' => true, 'message' => 'Student added successfully']);
                                }else{
                                    $mdAccounts->where('id = ?', [$mdAccounts->lastId()])->process([
                                        'KACTION' => 'delete',
                                        'id' => $mdAccounts->lastId()
                                    ]);
                                    echo json_encode(['success'=>false,'error' => 'Failed to add student details. ERROR: '.$mdStudent->_out['error']]);
                                }
                            }else{
                                echo json_encode(['success'=>false,'error' => 'Failed to add student account. ERROR: '.$mdAccounts->_out['error']]);
                            }
                        }else{
                            http_response_code(403);
                            echo json_encode(['error' => 'Unauthorized action']);
                        }
                        break;
                    
                    default:
                        http_response_code(422);
                        echo json_encode(['error' => 'Action not implemented']);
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
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Method not allowed']);