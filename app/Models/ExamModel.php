<?php
namespace App\Models;
use CodeIgniter\Model;

class ExamModel extends Model {
    protected $table = 'exams';
    protected $allowedFields = ['title','subject','teacher_id','total_marks','duration','created_at'];
}
?>