<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class FormController extends Controller
{
    public function index()
    {
        return view('form');
    }

    public function submit()
    {
        $data['username'] = $this->request->getPost('username');
          $data['username'] = $this->request->getPost('username');
        return view('form', $data);
    }
}