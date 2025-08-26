<?php
require_once __DIR__.'/models.php';
require_once getCoreFile('models.php');

$mdStudent->create();
$mdAccounts->process([
    'KACTION' => 'create',
    'username' => 'student1',
    'password' => hashPassword('student1'),
    'fullname' => 'Student One',
]);
$st1 = [
    'KACTION' => 'create',
    'uid' => $mdAccounts->lastId(),
    'mobile' => '1234567890'
];
print_r($st1);
$mdStudent->process($st1);
