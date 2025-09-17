<?php
namespace App\Controllers;

use App\Models\EnrollmentModel;
use App\Models\CourseModel;

class Enrollment extends BaseController
{
    protected $enrollmentModel;
    protected $courseModel;

    public function __construct()
    {
        $this->enrollmentModel = new EnrollmentModel();
        $this->courseModel     = new CourseModel();
    }

    public function index()
    {
        $userId = session()->get('user_id'); // konsisten

        $rows = $this->enrollmentModel
            ->where('user_id', $userId)
            ->findAll();

        $enrollments = [];
        foreach ($rows as $r) {
            $course = $this->courseModel->find($r['course_id']);
            if ($course) {
                $enrollments[] = [
                    'id'      => $r['id'],
                    'code'    => $course['code'],
                    'title'   => $course['title'],
                    'credits' => $course['credits'],
                ];
            }
        }

        return view('enrollments/index', ['rows' => $enrollments]);
    }

    public function enroll($courseId)
    {
        $userId = session()->get('user_id');

        // cek sudah daftar atau belum
        $exist = $this->enrollmentModel
            ->where('user_id', $userId)
            ->where('course_id', $courseId)
            ->first();

        if ($exist) {
            return redirect()->to('/courses')->with('error', 'Kamu sudah enroll di course ini');
        }

        $this->enrollmentModel->insert([
            'user_id'   => $userId,
            'course_id' => $courseId
        ]);

        return redirect()->to('/enrollments')->with('msg', 'Berhasil enroll course');
    }

    public function delete($id)
    {
        $userId = session()->get('user_id');
        $this->enrollmentModel->where('id', $id)->where('user_id', $userId)->delete();

        return redirect()->to('/enrollments')->with('msg', 'Enrollment dibatalkan');
    }
}
