<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\TaskModel;

class Tasks extends BaseController
{
    public function index()
    {
         $model = new TaskModel();
        $data['tasks'] = $model->findAll();
        return view('tasks/index', $data);
    }

    public function create()
    {
        return view('tasks/create');
    }

    public function store()
    {
        $model = new TaskModel();

        $model->save([
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'status' => 'pending'
        ]);

        return redirect()->to('/');
    }

    public function delete($id)
    {
        $model = new TaskModel();
        $model->delete($id);

        return redirect()->to('/');
    }
}
