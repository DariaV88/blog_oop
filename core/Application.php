<?php

namespace PHPFramework;

class Application
{

    protected string $uri;

    public Request $request;
    public Response $response;
    public Router $router;
    public View $view;
    public Session $session;
    public Database $db;

    public static Application $app;

    public function __construct(){
        self::$app = $this;
        
        $this->uri = $_SERVER['REQUEST_URI'];

        $this->view = new View(LAYOUT);
                $this->response = new Response();
         $this->db = new Database();
         
        $this->request = new Request($this->uri);
        $this->router = new Router($this->request, $this->response);
        
        $this->session = new Session();
        $this->generateCsrfToken();
        Auth::setUser();


    }

    public function run(): void
    {
        echo $this->router->dispatch();
    }

        public function generateCsrfToken(): void
    {
        if (!session()->has('csrf_token')) {
            session()->set('csrf_token', md5(uniqid(mt_rand(), true)));
        }
    }

}