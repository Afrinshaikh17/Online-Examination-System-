<?php
namespace App\Models;
use CodeIgniter\Model;

class QuestionModel extends Model {
    protected $table = 'questions';
    protected $allowedFields = ['exam_id','question','option_a','option_b','option_c','option_d','answer'];
}
?>