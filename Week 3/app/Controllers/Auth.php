<?php
namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        // tampilkan form login
        return view('auth/login');
    }

    public function attempt()
    {
        $userModel = new UserModel();
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $userModel->where('username', $username)->first();

        if ($user && $password === $user['password']) {
            // simpan data ke session
            session()->set([
                'is_logged_in' => true,
                'user_id'      => $user['id'],
                'username'     => $user['username'],
                'role_id'      => $user['role_id'],
            ]);

            // redirect berdasarkan role
        if ($user['role_id'] == 1) {
            return redirect()->to(site_url('admin'));
        } else {
            return redirect()->to(site_url('mahasiswa/dashboard'));
        }



        }
        

        // kalau gagal
        return redirect()->to('/login')->with('error', 'Username atau password salah');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
