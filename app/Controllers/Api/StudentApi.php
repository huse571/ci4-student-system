<?php
namespace App\Controllers\Api;
use CodeIgniter\RESTful\ResourceController;
use App\Models\StudentModel;

class StudentApi extends ResourceController
{
    public function index()
    {
        $model = new StudentModel();
        return $this->respond($model->findAll());
    }
}