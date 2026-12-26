<?php

namespace App\Controllers;
use App\Models\UserModel;
use App\Models\ResultModel;
use App\Models\StudentModel;


class Admin extends BaseController
{
    public function dashboard()
    {
        return view('admin/dashboard');
    }

    // Add Teacher Form
    public function addTeacher()
    {
        return view('admin/add_teacher');
    }

    // Save Teacher (PLAIN PASSWORD)
    public function saveTeacher()
    {
        $userModel = new UserModel();

        $userModel->insert([
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'), // ✅ FIX HERE (PLAIN)
            'role'     => 'teacher'
        ]);

        return redirect()->to('/admin/view-teachers');
    }
public function manageTeachers()
{
    $userModel = new \App\Models\UserModel();
    $data['teachers'] = $userModel->where('role','teacher')->findAll();
    return view('admin/manage_teachers', $data);
}
    

    // View Students
    public function viewStudents()
    {
        $userModel = new UserModel();
        $data['students'] = $userModel->where('role','student')->findAll();
        return view('admin/view_students', $data);
    }

    // View Results
    public function viewResults()
    {
        $resultModel = new ResultModel();
        $data['results'] = $resultModel->findAll();
        return view('admin/view_results', $data);
    }

// EDIT TEACHER FORM
    public function editTeacher($id)
    {
        $userModel = new UserModel();
        $data['teacher'] = $userModel->find($id);
        return view('admin/edit_teacher', $data);
    }
// UPDATE TEACHER
public function updateTeacher($id)
{
    $userModel = new \App\Models\UserModel();

    $data = [
        'name'  => $this->request->getPost('name'),
        'email' => $this->request->getPost('email'),
    ];

    // Agar password filled hai to update karein
    if($this->request->getPost('password')){
        $data['password'] = $this->request->getPost('password'); // plain password
    }

    $userModel->update($id, $data);

    return redirect()->to('admin/view-teachers')->with('success','Teacher Updated');
}
// DELETE TEACHER
    public function deleteTeacher($id)
    {
        $userModel = new UserModel();
        $userModel->delete($id);

        return redirect()->to('admin/manage-teachers')->with('success','Teacher Deleted');
    }

    // VIEW TEACHERS (READ ONLY)
    public function viewTeachers()
    {
        $userModel = new UserModel();
        $data['teachers'] = $userModel->where('role','teacher')->findAll();
        return view('admin/view_teachers', $data);
    }
    // APP/Controllers/Admin/Admin.php

public function students_reports()
    {
        $studentModel = new StudentModel();
        $data['students'] = $studentModel->findAll();
        return view('admin/students_reports', $data);
    }
   public function examReports()
{
    $db = \Config\Database::connect();

    $exams = $db->table('exams')
        ->select('
            exams.id,
            exams.title,
            exams.total_marks,
            exams.duration,
            exams.created_at,
            users.name AS teacher_name
        ')
        ->join('users', 'users.id = exams.teacher_id') // ✅ IMPORTANT FIX
        ->get()
        ->getResultArray();

    return view('admin/exam_reports', [
        'exams' => $exams
    ]);
}
public function result_reports()
{
    $db = \Config\Database::connect();

    $results = $db->table('results r')
        ->select('
            r.score,
            s.name AS student_name,
            e.title AS exam_title,
            e.total_marks,
            u.name AS teacher_name
        ')
        ->join('students s', 's.id = r.student_id')
        ->join('exams e', 'e.id = r.exam_id')
        ->join('users u', 'u.id = e.teacher_id') // ✅ CORRECT
        ->get()
        ->getResultArray();

    return view('admin/result_reports', [
        'results' => $results
    ]);
}

}


