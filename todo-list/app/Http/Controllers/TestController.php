<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
    public function index()
    {
        return "Je suis le contrôleur TestController";
    }
    public function greet($name='yasmine')
    {
        return "Bonjour ${name}, bienvenue sur notre site!";
    }
}
