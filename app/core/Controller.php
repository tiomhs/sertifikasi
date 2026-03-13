<?php 

class Controller {
    public function view(string $view, array $data = []): void
    {
        require_once "../app/Views/" . $view . ".php";
    }

    public function model(string $model): object
    {
        require_once "../app/Models/" . $model . ".php";
        return new $model;
    }
}