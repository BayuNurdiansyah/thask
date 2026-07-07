<?php

namespace App\Controllers;

use App\Models\TaskModel;
use App\Models\ProjectModel;
use App\Models\ClientModel;
use CodeIgniter\Controller;

class TaskController extends Controller
{
    protected TaskModel $model;

    public function __construct()
    {
        $this->model = new TaskModel();
    }

    public function index()
    {
        $filters = [
            'status'     => $this->request->getGet('status')     ?? '',
            'client_id'  => $this->request->getGet('client_id')  ?? '',
            'project_id' => $this->request->getGet('project_id') ?? '',
            'search'     => $this->request->getGet('search')     ?? '',
        ];

        $tasks    = $this->model->getFiltered($filters);
        $clients  = (new ClientModel())->orderBy('name', 'ASC')->findAll();
        $projects = (new ProjectModel())->orderBy('name', 'ASC')->findAll();

        return view('tasks/index', [
            'title'    => 'Semua Task',
            'tasks'    => $tasks,
            'clients'  => $clients,
            'projects' => $projects,
            'filters'  => $filters,
        ]);
    }

    public function store()
    {
        $projectId = $this->request->getPost('project_id');
        $data = [
            'project_id' => $projectId,
            'title'      => $this->request->getPost('title'),
            'deadline'   => $this->request->getPost('deadline') ?: null,
            'meeting_at' => $this->request->getPost('meeting_at') ?: null,
            'is_done'    => 0,
        ];

        $this->model->insert($data);
        return redirect()->to('/projects/' . $projectId)->with('success', 'Task berhasil ditambahkan.');
    }

    public function toggle($id)
    {
        $task = $this->model->find($id);
        if ($task) {
            $this->model->update($id, ['is_done' => $task['is_done'] ? 0 : 1]);
        }
        return redirect()->to('/projects/' . ($task['project_id'] ?? ''))->with('success', 'Status task diperbarui.');
    }

    public function edit($id)
    {
        $task = $this->model->find($id);
        if (!$task) return redirect()->back()->with('error', 'Task tidak ditemukan.');
        return view('tasks/edit', ['task' => $task]);
    }

    public function update($id)
    {
        $task = $this->model->find($id);
        $data = [
            'title'      => $this->request->getPost('title'),
            'deadline'   => $this->request->getPost('deadline') ?: null,
            'meeting_at' => $this->request->getPost('meeting_at') ?: null,
        ];
        $this->model->update($id, $data);
        return redirect()->to('/projects/' . $task['project_id'])->with('success', 'Task berhasil diperbarui.');
    }

    public function delete($id)
    {
        $task = $this->model->find($id);
        $projectId = $task['project_id'] ?? null;
        $this->model->delete($id);
        return redirect()->to('/projects/' . $projectId)->with('success', 'Task berhasil dihapus.');
    }
}
