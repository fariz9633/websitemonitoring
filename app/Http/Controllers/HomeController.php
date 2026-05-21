<?php

namespace App\Http\Controllers;

use App\Models\Client;

class HomeController extends Controller
{
    public function index()
    {
        $clients = Client::orderBy('email')->get(['id', 'email']);

        return view('home', compact('clients'));
    }
}
