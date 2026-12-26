<?php

namespace App\Controllers;

use App\Models\StudentModel;
use App\Models\ExamModel;
use App\Models\ResultModel;
use App\Models\QuestionModel;

class Student extends BaseController
{
    public function register()
    {
        return view('student/register');
    }

    public function registerPost()
    {
        $password = $this->request->getPost('password');
        $confirm  = $this->request->getPost('confirm_password');

        if ($password !== $confirm) {
            return redirect()->back()->with('error', 'Password not matched');
        }

        $model = new StudentModel();

        $model->insert([
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'password' => $password, // plain (mini project)
            'dob'      => $this->request->getPost('dob'),
            'gender'   => $this->request->getPost('gender'),
            'mobile'   => $this->request->getPost('mobile'),
            'address'  => $this->request->getPost('address'),
        ]);

        return redirect()->to(base_url('student/login'))
                         ->with('success', 'Registration Successful');
    }

    // LOGIN PAGE
    public function login()
    {
        return view('student/login');
    }

    // LOGIN POST
    public function loginPost()
    {
        $model = new StudentModel();

        $student = $model->where('email', $this->request->getPost('email'))
                         ->where('password', $this->request->getPost('password'))
                         ->first();

        if(!$student){
            return redirect()->back()->with('error','Invalid Login');
        }

        session()->set([
            'student_id' => $student['id'],
            'student_name' => $student['name'],
            'student_logged_in' => true
        ]);

        return redirect()->to('student/dashboard');
    }

    // DASHBOARD
    public function dashboard()
    {
        return view('student/dashboard');
    }

    // LOGOUT
    public function logout()
    {
        session()->destroy();
        return redirect()->to('student/login');
    }

public function startExam($exam_id)
{
    $examModel = new \App\Models\ExamModel();
    $questionModel = new \App\Models\QuestionModel();

    // Get exam info
    $data['exam'] = $examModel->find($exam_id);

    // Get all questions for this exam
    $data['questions'] = $questionModel->where('exam_id', $exam_id)->findAll();

    return view('student/start_exam', $data);
}


// SUBMIT EXAM
public function submitExam($exam_id)
{
    // 🔐 Check login
    $student_id = session()->get('student_id'); // students table id
    $student_id = session('student_id');
    if (!$student_id) {
        return redirect()->to('student/login');
    }

    $answers = $this->request->getPost('answers');
    $questionModel = new QuestionModel();
    $examModel = new ExamModel();

    $questions = $questionModel->where('exam_id', $exam_id)->findAll();
    $exam = $examModel->find($exam_id);

    $totalMarks = $exam['total_marks'];
    $totalQuestions = count($questions);
    $perQuestionMarks = $totalMarks / $totalQuestions;

    $score = 0;

    foreach ($questions as $q) {
        if (
            isset($answers[$q['id']]) &&
            strtoupper(trim($answers[$q['id']])) === strtoupper(trim($q['answer']))
        ) {
            $score += $perQuestionMarks;
        }
    }

    $resultModel = new ResultModel();
    $resultModel->insert([
        'student_id' => $student_id,
        'exam_id'    => $exam_id,
        'score'      => $score,
        'created_at' => date('Y-m-d H:i:s')
    ]);

    return redirect()->to('student/my-results');

    // 5️⃣ Save result
    $resultModel->insert([
        'student_id' => $student_id,
        'exam_id'    => $exam_id,
        'score'      => $score,
        'created_at' => date('Y-m-d H:i:s')
    ]);

    return redirect()->to('student/my-results');

}

// MY RESULTS
public function myResults()
{
    $resultModel = new ResultModel();

    $data['results'] = $resultModel
        ->select('results.*, exams.title')
        ->join('exams', 'exams.id = results.exam_id')
        ->where('student_id', session('student_id'))
        ->findAll();

    return view('student/my_results', $data);
}
// AVAILABLE EXAMS
public function availableExams()
{
    $examModel = new \App\Models\ExamModel();

    // All exams (future me subject wise filter bhi kar sakte ho)
    $data['exams'] = $examModel->findAll();

    return view('student/available_exams', $data);
}
}