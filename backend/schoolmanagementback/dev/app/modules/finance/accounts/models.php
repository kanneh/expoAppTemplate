<?php
use Kanneh\Datatable\Editor,
Kanneh\Datatable\Field,
Kanneh\Datatable\Upload,
Kanneh\Datatable\Options;

$mdvaccounts = Editor::inst(array(
	"db" => "mysql:host=127.0.0.1;dbname=gima",
    "username" => "gima",
    "password" => "gima",
),"vaccounts","id")
->fields(
    Field::inst('id','id'),
    Field::inst('title'),
    Field::inst('category'),
    Field::inst('type'),
    Field::inst('reporton'),
    Field::inst('plsection'),
    Field::inst('oncfds')
);