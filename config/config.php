<?php

define("ROOT", dirname(__DIR__));

const WWW = ROOT . '/public';
const CONFIG = ROOT . '/config';
const HELPERS = ROOT . '/helpers';
const APP = ROOT . '/app';
const CORE = ROOT . '/core';
const VIEWS = APP . '/Views';

const LAYOUT = 'default';
const PATH = 'https://mvc.loc';
const ERROR_LOGS = ROOT . '/tmp/error.log';

const UPLOADS = WWW . '/uploads';

const DB_SETTINGS = [
    'driver' => 'mysql',
    'host' => 'localhost',
    'database' => 'mvc',
    'username' => 'root',
    'password' => '123',
    'charset' => 'utf8mb4',
    'port' => 3306,
    'options' => [
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ],
];

const DEBUG = 1;

const PAGINATION_SETTINGS = [
    'perPage' => 3,
    'midSize' => 2,
    'maxPages' => 7,
    'tpl' => 'pagination/base',
];



