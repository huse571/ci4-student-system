<?php
namespace App\Controllers;
use App\Models\StudentModel;

class Student extends BaseController
{
    public function index()
    {
        $model = new StudentModel();
        $keyword = $this->request->getGet('search');

        if ($keyword) {
            $students = $model->like('name', $keyword)
                              ->orLike('email', $keyword)
                              ->paginate(5);
        } else {
            $students = $model->paginate(5);
        }

        return view('student/list', [
            'students' => $students,
            'pager'    => $model->pager
        ]);
    }

    public function create() 
    { 
        return view('student/form'); 
    }

    public function store()
    {
        $model = new StudentModel();
        $model->insert($this->request->getPost());
        return redirect()->to('/student');
    }

    public function edit($id)
    {
        $model = new StudentModel();
        return view('student/form', [
            'student' => $model->find($id)
        ]);
    }

    public function update($id)
    {
        $model = new StudentModel();
        $model->update($id, $this->request->getPost());
        return redirect()->to('/student');
    }

    public function delete($id)
    {
        $model = new StudentModel();
        $model->delete($id);
        return redirect()->to('/student');
    }
}