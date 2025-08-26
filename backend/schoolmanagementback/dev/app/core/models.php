<?php
use Kanneh\Datatable\Editor,
Kanneh\Datatable\Field,
Kanneh\Datatable\Upload,
Kanneh\Datatable\Options;

$mdAccounts = Editor::inst($coreconfig,"appusers","id")
->fields(
    Field::inst('id','id'),
    Field::inst('username','username'),
    Field::inst('password','password'),
    Field::inst('fullname','fullname'),
    Field::inst('roles','roles'),
    Field::inst('email','email'),
    Field::inst('created_at','created_at'),
    Field::inst('updated_at','updated_at'),
    Field::inst('status','status')
);

$mdApiAccounts = Editor::inst($coreconfig,"apiusers","id")
->fields(
    Field::inst('id','id'),
    Field::inst('username','username'),
    Field::inst('password','password'),
    Field::inst('apikey','apikey'),
    Field::inst('access','access'),
    Field::inst('modify','modify'),
    Field::inst('own','own'),
    Field::inst('created_at','created_at'),
    Field::inst('updated_at','updated_at'),
    Field::inst('status','status')
);