<?php
namespace App\Controllers;

use App\Models\MahasiswaModel;

class Mahasiswa extends BaseController
{
    public function index()
    {
        $m = new MahasiswaModel();
        $data['rows'] = $m->findAll();
        return view('mahasiswa/index', $data);
    }

    public function show($id)
    {
        $row = (new MahasiswaModel())->find($id);
        if (! $row) {
            return redirect()->to('/mahasiswa');
        }
        return view('mahasiswa/show', compact('row'));
    }

    public function create()
    {
        return view('mahasiswa/form', ['mode' => 'create']);
    }

    public function store()
    {
        $m = new MahasiswaModel();
        $m->insert($this->request->getPost(['NIM','Nama','Umur']));
        return redirect()->to('/mahasiswa')->with('msg', 'Data ditambahkan');
    }

    public function edit($id)
    {
        $row = (new MahasiswaModel())->find($id);
        return view('mahasiswa/form', ['mode' => 'edit', 'row' => $row]);
    }

    public function update($id)
    {
        $m = new MahasiswaModel();
        $m->update($id, $this->request->getPost(['NIM','Nama','Umur']));
        return redirect()->to('/mahasiswa')->with('msg', 'Data diupdate');
    }

    public function delete($id)
    {
        (new MahasiswaModel())->delete($id);
        return redirect()->to('/mahasiswa')->with('msg', 'Data dihapus');
    }

    public function search()
    {
        $q = $this->request->getGet('q') ?? '';
        $m = new MahasiswaModel();
        $rows = $q
            ? $m->like('NIM', $q)->orLike('Nama', $q)->findAll()
            : $m->findAll();
        return view('mahasiswa/index', ['rows' => $rows, 'q' => $q]);
    }
    public function dashboard()
    {
        if ((int) session()->get('role_id') === 1) {
            return redirect()->to('/admin')->with('error', 'Akses ditolak untuk Admin');
        }
        return view('mahasiswa/dashboard');
    }

}
