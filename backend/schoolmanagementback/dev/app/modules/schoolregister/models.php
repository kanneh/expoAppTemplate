<?php
use Kanneh\Datatable\Editor,
Kanneh\Datatable\Field,
Kanneh\Datatable\Upload,
Kanneh\Datatable\Options;

$mdVStudent = Editor::inst(array(
	"db" => $DRIVER,
    "username" => $DBUSER,
    "password" => $DBPASSWORD,
),"students st","st.id")
->fields(
    Field::inst('st.id','id'),
    Field::inst('u.id','uid'),
    Field::inst('st.mobile','mobile'),
    Field::inst('st.incollege','incollege'),
    Field::inst('st.publishresult','publishresult'),
    Field::inst('u.username','username'),
    Field::inst('u.fullname','fullname'),
    Field::inst('u.email','email'),
    Field::inst('st.created_at','createdat'),
    Field::inst('st.updated_at','updatedat'),
    Field::inst('st.synctype','synctype'),
)
->join('LEFT', 'appusers u', 'u.id', '=', 'st.uid');

$mdStudent = Editor::inst(array(
	"db" => $DRIVER,
    "username" => $DBUSER,
    "password" => $DBPASSWORD,
),"students","id")
->fields(
    Field::inst('id','id')
    ->dbAttr('INT NOT NULL AUTO_INCREMENT PRIMARY KEY'),
    Field::inst('uid','uid')
    ->dbAttr('INT NOT NULL'),
    Field::inst('mobile','mobile')
    ->dbAttr('VARCHAR(20) NULL DEFAULT NULL'),
    Field::inst('incollege','incollege')
    ->dbAttr('TINYINT(1) NULL DEFAULT NULL'),
    Field::inst('publishresult','publishresult')
    ->dbAttr('TINYINT(1) NULL DEFAULT NULL'),
    Field::inst('created_at','created_at')
    ->dbAttr('TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP'),
    Field::inst('updated_at','updated_at')
    ->dbAttr('TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
    Field::inst('synctype','synctype')
    ->dbAttr('VARCHAR(20)')
);