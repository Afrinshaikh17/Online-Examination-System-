<?php

namespace App\Controllers;
use App\Models\UserModel;

class Auth extends BaseController
{
    // Login page
    public function login()
    {
        $data = [];
        // Role query string (?role=admin/teacher/student)
        $data['role'] = $this->request->getGet('role'); 
        return view('auth/login', $data);
    }

    // Login form submit
    public function loginPost()
    {
        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $role     = $this->request->getPost('role'); // hidden input

        $userModel = new UserModel();
        $user = $userModel->where('email', $email)
                          ->where('role', $role)
                          ->first();

        // ❌ User not found
        if (!$user) {
            return redirect()->back()->with('error', 'Invalid Email / Password for this role');
        }

        // ✅ PLAIN PASSWORD CHECK (FIX HERE)
        if ($password != $user['password']) {
            return redirect()->back()->with('error', 'Invalid Email / Password for this role');
        }

        // ✅ LOGIN SUCCESS
        session()->set([
            'user_id'    => $user['id'],
            'name'       => $user['name'],
            'role'       => $user['role'],
            'isLoggedIn' => true
        ]);

        // Role based redirect
        return redirect()->to('/'.$user['role'].'/dashboard');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('login'));
    }

}