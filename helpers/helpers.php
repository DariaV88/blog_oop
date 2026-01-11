<?php

function app(): \PHPFramework\Application
{
    return \PHPFramework\Application::$app;
}

function request(): \PHPFramework\Request
{
    return app()->request;
}

function response(): \PHPFramework\Response
{
    return app()->response;
}

function session(): \PHPFramework\Session
{
    return app()->session;
}

function db(): \PHPFramework\Database
{
    return app()->db;
}

function view($view = '', $data = [], $layout = ''): string|\PHPFramework\View
{

    if($view) {
        return app()->view->render($view, $data, $layout);
    }

    return app()->view;
}

function abort($error = '', $code = 404) 
{
    response()->setResponseCode($code);
    return view("errors/{$code}", ['error' => $error], false);
    die;
}

function base_url($path = ''): string
{
    return PATH . $path;
}

function get_alerts(): void
{
    if(!empty($_SESSION['flash'])) {
        var_dump($_SESSION['flash']);
        foreach($_SESSION['flash'] as $key => $val) {
            echo view()->renderPartial("incs/alert_{$key}", ["flash_{$key}" => session()->getFlash($key)]);
        }
    }
}

function get_errors($fieldname): string
{
    $output = '';
    $errors = session()->get('form_errors');
    if (isset($errors[$fieldname])) {
        $output .= '<div class="invalid-feedback d-block"><ul class="list-unstyled">';
        foreach ($errors[$fieldname] as $error) {
            $output .= "<li>$error</li>";
        }
        $output .= '</ul></div>';
    }
    return $output;
}

function old($fieldname): string
{
    return isset(session()->get('form_data')[$fieldname]) ? h(session()->get('form_data')[$fieldname]) : '';
}

function h($str): string
{
    return htmlspecialchars($str, ENT_QUOTES);
}

function get_csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . session()->get('csrf_token') . '">';
}

function get_csrf_meta(): string
{
    return '<meta name="csrf-token" content="' . session()->get('csrf_token') . '">';
}

function get_user()
{
    return \PHPFramework\Auth::user();
}

function check_auth(): bool
{
    return \PHPFramework\Auth::isAuth();
}

function logout()
{
    \PHPFramework\Auth::logout();
}

function check_admin()
{
    return get_user()['is_admin']; 
}

