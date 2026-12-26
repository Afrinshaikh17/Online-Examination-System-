<?php
namespace App\Models;

use CodeIgniter\Model;

class ResultModel extends Model
{
    protected $table      = 'results';
    protected $primaryKey = 'id';
    protected $allowedFields = ['student_id', 'exam_id', 'score', 'created_at'];

    // Disable automatic timestamp management
    protected $useTimestamps = false;
}
