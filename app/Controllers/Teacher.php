<?php
namespace App\Controllers;
use App\Models\ExamModel;
use App\Models\QuestionModel;
use App\Models\ResultModel;

class Teacher extends BaseController {

    // Teacher Dashboard
    public function dashboard() {
    $examModel = new ExamModel();
    $teacher_id = session('user_id');

    $data['totalExams'] = $examModel->where('teacher_id', $teacher_id)->countAllResults();

    $examIds = $examModel->where('teacher_id', $teacher_id)->findColumn('id');

    if(!empty($examIds)){
        $data['totalResults'] = (new ResultModel())
            ->whereIn('exam_id', $examIds)
            ->countAllResults();
    } else {
        $data['totalResults'] = 0;
    }

    $data['totalStudents'] = 0; // optional

    return view('teacher/dashboard', $data);
}


    // Add Exam Form
    public function addExam() {
        return view('teacher/add_exam');
    }

    // Save Exam
    public function saveExam() {
        $examModel = new ExamModel();
        $examModel->insert([
            'title' => $this->request->getPost('title'),
            'subject' => $this->request->getPost('subject'),
            'teacher_id' => session('user_id'),
            'total_marks' => $this->request->getPost('total_marks'),
            'duration' => $this->request->getPost('duration'),
            'created_at' => date('Y-m-d H:i:s')
        ]);

        return redirect()->to('teacher/view-exams');
    }

    // View Own Exams
    public function viewExams() {
    $examModel = new ExamModel();
    $data['exams'] = $examModel->where('teacher_id', session('user_id'))->findAll();
    return view('teacher/view_exams', $data);
}


    // Add MCQ Questions Form
    // Add MCQ Questions Form
// APP/Controllers/Teacher.php

public function addQuestion($exam_id = null)
{
    $db = \Config\Database::connect();

    if (!$exam_id) {
        return redirect()->to('teacher/exams')->with('error', 'Exam ID missing');
    }

    // Exam fetch
    $exam = $db->table('exams')->where('id', $exam_id)->get()->getRowArray();
    if (!$exam) {
        return redirect()->to('teacher/exams')->with('error', 'Exam not found!');
    }

    // Existing questions for this exam
    $questions = $db->table('questions')->where('exam_id', $exam_id)->get()->getResultArray();

    // Pass variables to view
    return view('teacher/add_question', [
        'exam' => $exam,          // ❌ must pass this
        'questions' => $questions
    ]);
}


// Save MCQ Question
public function saveQuestion()
{
    $db = \Config\Database::connect();
    $data = $this->request->getPost();

    // Validate required fields
    $validation = \Config\Services::validation();
    $validation->setRules([
        'exam_id'   => 'required',
        'question'  => 'required',
        'option_a'  => 'required',
        'option_b'  => 'required',
        'option_c'  => 'required',
        'option_d'  => 'required',
        'answer'    => 'required|in_list[A,B,C,D]'
    ]);

    if (!$validation->withRequest($this->request)->run()) {
        return redirect()->back()->withInput()->with('errors', $validation->getErrors());
    }

    // Prepare insert array
    $insertData = [
        'exam_id'   => $data['exam_id'],
        'question'  => $data['question'],
        'option_a'  => $data['option_a'],
        'option_b'  => $data['option_b'],
        'option_c'  => $data['option_c'],
        'option_d'  => $data['option_d'],
        'answer'    => strtoupper($data['answer'])
    ];

    // Insert into database
    $db->table('questions')->insert($insertData);

    // Redirect back to add question page for same exam
    return redirect()->to('teacher/add-question/'.$data['exam_id'])->with('success', 'Question added successfully!');
}



    // View Results of own exams
    // View all results of teacher's exams
public function viewAllResults()
{
    $examModel   = new ExamModel();
    $resultModel = new ResultModel();
    $teacher_id  = session('user_id');

    $examIds = $examModel
        ->where('teacher_id', $teacher_id)
        ->findColumn('id');

    if (!empty($examIds)) {
        $data['results'] = $resultModel
            ->select('
                results.score,
                results.created_at,
                students.name AS student_name,
                exams.title AS exam_title
            ')
            ->join('students', 'students.id = results.student_id')
            ->join('exams', 'exams.id = results.exam_id')
            ->whereIn('results.exam_id', $examIds)
            ->findAll();
    } else {
        $data['results'] = [];
    }

    return view('teacher/view_results', $data);
}



    // Edit Exam
    public function editExam($id) {
        $examModel = new ExamModel();
        $data['exam'] = $examModel->find($id);
        return view('teacher/edit_exam', $data);
    }

    // Update Exam
    public function updateExam($id) {
        $examModel = new ExamModel();
        $examModel->update($id, [
            'title' => $this->request->getPost('title'),
            'subject' => $this->request->getPost('subject'),
            'total_marks' => $this->request->getPost('total_marks'),
            'duration' => $this->request->getPost('duration')
        ]);

        return redirect()->to('/teacher/view-exams');
    }

    // Delete Exam
public function deleteExam($exam_id)
{
    $examModel = new ExamModel();

    // Check if exam belongs to this teacher
    $exam = $examModel->where('id', $exam_id)
                      ->where('teacher_id', session('user_id'))
                      ->first();

    if ($exam) {
        $examModel->delete($exam_id);
        session()->setFlashdata('success', 'Exam deleted successfully.');
    } else {
        session()->setFlashdata('error', 'Exam not found or you cannot delete it.');
    }

    return redirect()->to('/teacher/view-exams');
}
public function examReports()
{
    $db = \Config\Database::connect();
    $builder = $db->table('exams');
    $builder->select('exams.*, users.name as teacher_name'); // Teacher ka name join
    $builder->join('users', 'users.id = exams.created_by'); // join teacher
    $exams = $builder->get()->getResultArray();

    return view('teacher/exam_reports', ['exams' => $exams]);
}

}
?>
