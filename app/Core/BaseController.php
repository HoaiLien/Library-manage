<?php

namespace Core;

class BaseController
{
    protected ?Model $database = null;
    protected string $model;

    public function __construct()
    {
        if (!isset($this->model)) {
            $parts = explode('\\', static::class);
            $controllerName = preg_replace('/Controller$/', '', end($parts));
            $this->model = $controllerName ?: 'User';
        }

        $modelClass = 'Models\\' . $this->model;
        if (class_exists($modelClass)) {
            $this->database = new $modelClass();
        }
    }
}
