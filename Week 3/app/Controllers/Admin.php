<?php
namespace App\Controllers;

class Admin extends BaseController
{
    public function index()
    {
        // hanya admin (role_id = 1) yang boleh
        if ((int) session()->get('role_id') !== 1) {
            return redirect()->to('/mahasiswa')->with('error', 'Akses ditolak');
        }

        return view('admin/index'); // dashboard admin
    }
}
