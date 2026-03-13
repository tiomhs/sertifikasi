<?php 

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Flasher;


class Logout extends Controller{
    public function index(){
        session_reset();
        session_destroy();
        redirect("/login/index");
    }
}
