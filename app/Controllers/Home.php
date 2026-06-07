<?php namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        // Panggil file tampilan landing_page.php
        return view('landing_page');
    }
}