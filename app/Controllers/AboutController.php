<?php

namespace App\Controllers;

class AboutController extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'About | TuneLog',
        ];

        return view('about/index', $data);
    }
}