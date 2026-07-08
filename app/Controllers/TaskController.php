<?php

namespace App\Controllers;

use App\Models\TaskModel;

class TaskController extends BaseController
{
    public function index()
    {
        $model = new TaskModel();
        $userId = session()->get('id');
        $data['tasks'] = $model->where('user_id', $userId)->findAll();

        return view('tasks/dashboard', $data);
    }

    public function create()
    {
        return view('tasks/create');
    }

    public function store()
    {
        $rules = [
            'title' => 'required|max_length[255]',
        ];

        if ($this->validate($rules)) {
            $model = new TaskModel();
            $data = [
                'user_id'     => session()->get('id'),
                'title'       => $this->request->getVar('title'),
                'description' => $this->request->getVar('description'),
            ];
            $model->save($data);
            return redirect()->to('/tasks');
        } else {
            $data['validation'] = $this->validator;
            return view('tasks/create', $data);
        }
    }

    public function edit($id = null)
    {
        $model = new TaskModel();
        $userId = session()->get('id');
        $task = $model->where('id', $id)->where('user_id', $userId)->first();

        if (!$task) {
            return redirect()->to('/tasks');
        }

        $data['task'] = $task;
        return view('tasks/edit', $data);
    }

    public function update($id = null)
    {
        $model = new TaskModel();
        $userId = session()->get('id');
        
        // Ensure the task belongs to the user
        $task = $model->where('id', $id)->where('user_id', $userId)->first();
        if (!$task) {
            return redirect()->to('/tasks');
        }

        $rules = [
            'title'  => 'required|max_length[255]',
        ];

        if ($this->validate($rules)) {
            $data = [
                'id'          => $id,
                'title'       => $this->request->getVar('title'),
                'description' => $this->request->getVar('description'),
            ];
            $model->save($data);
            return redirect()->to('/tasks');
        } else {
            $data['validation'] = $this->validator;
            $data['task'] = $task;
            return view('tasks/edit', $data);
        }
    }

    public function delete($id = null)
    {
        $model = new TaskModel();
        $userId = session()->get('id');
        
        // Ensure the task belongs to the user
        $task = $model->where('id', $id)->where('user_id', $userId)->first();
        if ($task) {
            $model->delete($id);
        }

        return redirect()->to('/tasks');
    }
}
