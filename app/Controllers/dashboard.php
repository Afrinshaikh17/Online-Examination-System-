<?php

namespace App\Controllers;
class Dashboard extends BaseController
{
    public function admin()
    {
        if (session('role') != 'admin') {
            return redirect()->to(base_url('login'));
        }

        // ❌ echo hatao
        // ✅ view load karo
        return view('admin_dashboard');
    }

    public function teacher()
    {
        if (session('role') != 'teacher') {
            return redirect()->to(base_url('login'));
        }

        return view('teacher-dashboard');
    }

    // public function student()
    // {
    //     if (session('role') != 'student') {
    //         return redirect()->to(base_url('login'));
    //     }

    //     return view('student_dashboard');
    // }
}
