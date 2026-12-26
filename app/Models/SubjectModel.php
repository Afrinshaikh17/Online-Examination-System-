<?php
namespace App\Models;

use CodeIgniter\Model;

class SubjectModel extends Model
{
    protected $table = 'subjects';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'course_id',
        'subject_name',
        'course_name',
        'subject_code',
        'semester'
    ];
}
