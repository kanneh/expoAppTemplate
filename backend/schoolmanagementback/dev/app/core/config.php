<?php
return array(
	'base'=>"/",
	'statics'=>"/static/",
	"db" => "mysql:host={$_ENV['DB_HOST']};port={$_ENV['DB_PORT']};dbname={$_ENV['DB_NAME']}",
    "username" => $_ENV['DB_USER'],
    "password" => $_ENV['DB_PASSWORD'],
	"landing" => true
);