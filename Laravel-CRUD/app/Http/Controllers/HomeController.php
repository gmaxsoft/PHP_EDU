<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('home', [
            'message' => 'Witaj w Laravel-CRUD (odpowiednik projektu MVC na Laravel 13).',
        ]);
    }
}
