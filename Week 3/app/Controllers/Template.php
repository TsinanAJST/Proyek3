<?php
namespace App\Controllers;

class Template extends BaseController
{
    public function index()
    {
        // ambil query ?page=... dengan cara CI4
        $page = $this->request->getGet('page') ?? 'home';

        // kirim $page ke view
        return view('Layout/template_02', ['page' => $page]);
    }
}
