<?php

namespace App\Controllers;
use App\Models\UserModel;

class Login extends BaseController
{
    // login page
    public function index()
    {
        return view('login');
        session()->set([
    'id'    => $user['id'],   // ⭐ MUST
    'name'  => $user['name'],
    'email' => $user['email'],
    'role'  => $user['role']
]);

    }

    // navbar se role set hota hai
    public function role($role)
    {
        session()->set('role', $role);
        return redirect()->to(base_url('login'));
    }
    // login check
   public function check()
{
    $model = new UserModel();

    $email    = $this->request->getPost('email');
    $password = $this->request->getPost('password');

    $user = $model->where('email', $email)->first();

    if ($user && $user['password'] == $password) {

        session()->set([
            'name'  => $user['name'],
            'email' => $user['email'],
            'role'  => $user['role']
        ]);

        if ($user['role'] === 'admin')
            return redirect()->to(base_url('admin_dashboard'));
        elseif ($user['role'] === 'teacher')
            

            return redirect()->to(base_url('teacher-dashboard'));
        // else
        //     return redirect()->to(base_url('student-dashboard'));
    }

    return redirect()->to(base_url('login'));
}

}
