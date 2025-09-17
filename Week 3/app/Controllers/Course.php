<?php
namespace App\Controllers;

use App\Models\CourseModel;

class Course extends BaseController
{
    protected $courseModel;

    public function __construct()
    {
        $this->courseModel = new CourseModel();
        $this->session = session();
    }

    // tampilkan semua course (boleh dilihat siapa saja)
    public function index()
    {
        $data['courses'] = $this->courseModel->orderBy('id','ASC')->findAll();
        return view('courses/index', $data);
    }

    // detail course
    public function show($id)
    {
        $course = $this->courseModel->find($id);
        if (! $course) return redirect()->to('/courses')->with('error','Course tidak ditemukan');
        return view('courses/show', ['course' => $course]);
    }

    // form create (admin only)
    public function create()
    {
        if ((int) session()->get('role_id') !== 1) {
            return redirect()->to('/courses')->with('error', 'Akses ditolak');
        }
        return view('courses/form', ['mode' => 'create']);
    }

    public function store()
    {
        if ((int) session()->get('role_id') !== 1) {
            return redirect()->to('/courses')->with('error', 'Akses ditolak');
        }

        $data = $this->request->getPost(['code','title','credits']);
        $this->courseModel->insert($data);
        return redirect()->to('/courses')->with('msg','Course berhasil ditambahkan');
    }



    // form edit (admin only)
    public function edit($id)
    {
        if ((int)$this->session->get('role_id') !== 1) {
            return redirect()->to('/courses')->with('error','Akses ditolak');
        }

        $course = $this->courseModel->find($id);
        if (! $course) return redirect()->to('/courses')->with('error','Course tidak ditemukan');

        return view('courses/form', ['mode' => 'edit', 'course' => $course]);
    }

    // proses update (admin only)
    public function update($id)
    {
        if ((int)$this->session->get('role_id') !== 1) {
            return redirect()->to('/courses')->with('error','Akses ditolak');
        }

        $data = $this->request->getPost(['code','title','credits','description']);
        $this->courseModel->update($id, $data);
        return redirect()->to('/courses')->with('msg','Course berhasil diupdate');
    }

    // delete (admin only)
    public function delete($id)
    {
        if ((int)$this->session->get('role_id') !== 1) {
            return redirect()->to('/courses')->with('error','Akses ditolak');
        }

        $this->courseModel->delete($id);
        return redirect()->to('/courses')->with('msg','Course berhasil dihapus');
    }
}
