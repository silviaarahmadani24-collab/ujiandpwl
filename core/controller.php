<?php
class Controller
{
    public $session;
    public $load;

    public function __construct()
    {
        $this->session = new session();

        $this->load = new class {

            public function view($viewName, $data = [])
            {
                if (!empty($data)) {
                    extract($data);
                }

                include './view/' . $viewName . '.php';
            }

            public function model($modelName)
            {
                $file = './model/' . $modelName . '.php';

                if (!file_exists($file)) {
                    die("File Model tidak ditemukan: " . $file);
                }

                require_once $file;

                $className = basename($modelName);

                if (!class_exists($className)) {
                    die("Class Model tidak ditemukan: " . $className);
                }

                return new $className();
            }
        };
    }

    public function post($key = null)
    {
        if ($key === null) {
            return $_POST;
        }

        return $_POST[$key] ?? null;
    }

    public function get($key = null)
    {
        if ($key === null) {
            return $_GET;
        }

        return $_GET[$key] ?? null;
    }
}