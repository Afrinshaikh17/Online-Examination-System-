<?php

use CodeIgniter\Router\RouteCollection;
/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/', 'Home::about');
$routes->get('about', 'Home::about');
$routes->get('/', 'Home::index');

$routes->get('login', 'Auth::login');        // show login form
$routes->post('login-post', 'Auth::loginPost'); // process login




// Example dashboard routes
$routes->get('/admin/dashboard', 'Admin::dashboard');
$routes->get('/teacher/dashboard', 'Teacher::dashboard');
$routes->get('/student/dashboard', 'Student::dashboard');

$routes->group('admin', function($routes){
    $routes->get('dashboard', 'Admin::dashboard');
    $routes->get('add-teacher', 'Admin::addTeacher');
    $routes->post('save-teacher', 'Admin::saveTeacher');
    $routes->get('view-teachers', 'Admin::viewTeachers');
    $routes->get('view-students', 'Admin::viewStudents');
    $routes->get('view-results', 'Admin::viewResults');
});
// TEACHER MANAGEMENT
$routes->get('admin/add-teacher', 'Admin::addTeacher');
$routes->post('admin/save-teacher', 'Admin::saveTeacher');

$routes->get('admin/manage-teachers', 'Admin::manageTeachers');

$routes->get('admin/edit-teacher/(:num)', 'Admin::editTeacher/$1');
$routes->post('admin/update-teacher/(:num)', 'Admin::updateTeacher/$1');

$routes->get('admin/delete-teacher/(:num)', 'Admin::deleteTeacher/$1');

$routes->get('admin/view-teachers', 'Admin::viewTeachers');
$routes->get('admin/students_reports', 'Admin::students_reports');
$routes->get('admin/exam_reports', 'Admin::examReports');

$routes->get('admin/result_reports', 'Admin::result_reports');





//teacher module
$routes->get('teacher/dashboard', 'Teacher::dashboard');
$routes->get('teacher/add-exam', 'Teacher::addExam');
$routes->post('teacher/save-exam', 'Teacher::saveExam');
$routes->get('teacher/view-exams', 'Teacher::viewExams');
$routes->get('teacher/add-question/(:num)', 'Teacher::addQuestion/$1');
$routes->post('teacher/save-question', 'Teacher::saveQuestion');
$routes->get('teacher/view-results/(:num)', 'Teacher::viewResults/$1');
$routes->post('teacher/view-results', 'Teacher::viewResults');
$routes->get('teacher/delete-exam/(:num)', 'Teacher::deleteExam/$1');
 $routes->get('teacher/edit-exam/(:num)', 'Teacher::editExam/$1');
$routes->post('/teacher/update-exam/(:num)', 'Teacher::updateExam/$1');
$routes->get('teacher/view-results-all', 'Teacher::viewAllResults'); 

    $routes->get('teacher/view-results/(:num)', 'Teacher::viewResults/$1'); 
    //student
    $routes->get('student/register', 'Student::register');
$routes->post('student/register-post', 'Student::registerPost');
// STUDENT ROUTES
$routes->get('student/login', 'Student::login');
$routes->post('student/login-post', 'Student::loginPost');

$routes->get('student/dashboard', 'Student::dashboard');
$routes->get('student/logout', 'Student::logout');
$routes->get('student/available-exams', 'Student::availableExams');

$routes->get('student/available-exams', 'Student::availableExams');
$routes->get('student/start-exam/(:num)', 'Student::startExam/$1');
$routes->post('student/submit-exam', 'Student::submitExam');
$routes->get('student/my-results', 'Student::myResults');
$routes->get('student/my-results', 'Student::myResults');
$routes->get('student/start-exam/(:num)', 'Student::startExam/$1');
$routes->post('student/submit-exam/(:num)', 'Student::submitExam/$1');
$routes->post('teacher/save-questions', 'Teacher::saveQuestions');

$routes->get('teacher/add-question/(:num)', 'Teacher::addQuestion/$1');
$routes->post('teacher/save-question', 'Teacher::saveQuestion');
$routes->get('logout', 'Auth::logout');
