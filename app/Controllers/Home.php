<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
         $this->response->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
         $this->response->setHeader('Pragma', 'no-cache');

        return view('homepage');
    }
}
