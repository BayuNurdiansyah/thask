<?php

namespace App\Controllers;

use App\Models\ClientModel;
use App\Models\ProjectModel;
use App\Models\TaskModel;
use App\Models\NoteModel;
use CodeIgniter\Controller;

class ProjectController extends Controller
{
    protected ProjectModel $model;

    public function __construct()
    {
        $this->model = new ProjectModel();
    }

    public function index()
    {
        return view('projects/index', [
            'projects' => $this->model->withClientAndStats(),
        ]);
    }

    public function create()
    {
        $clientModel = new ClientModel();
        return view('projects/create', [
            'clients'          => $clientModel->orderBy('name', 'ASC')->findAll(),
            'selectedClientId' => $this->request->getGet('client_id') ?? '',
        ]);
    }

    public function store()
    {
        $data = [
            'client_id'   => $this->request->getPost('client_id'),
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'status'      => $this->request->getPost('status'),
            'deadline'    => $this->request->getPost('deadline') ?: null,
        ];

        if (!$this->model->insert($data)) {
            $clientModel = new ClientModel();
            return redirect()->back()->with('errors', $this->model->errors())->withInput();
        }

        return redirect()->to('/projects')->with('success', 'Proyek berhasil dibuat.');
    }

    public function show($id)
    {
        $project = $this->model->findWithClient($id);
        if (!$project) return redirect()->to('/projects')->with('error', 'Proyek tidak ditemukan.');

        $taskModel = new TaskModel();
        $noteModel = new NoteModel();

        $tasks = $taskModel->getByProject($id);
        $notes = $noteModel->getByProject($id);

        $totalTasks = count($tasks);
        $doneTasks  = count(array_filter($tasks, fn($t) => $t['is_done']));
        $progress   = $totalTasks > 0 ? round(($doneTasks / $totalTasks) * 100) : 0;

        return view('projects/show', [
            'project'  => $project,
            'tasks'    => $tasks,
            'notes'    => $notes,
            'progress' => $progress,
            'totalTasks' => $totalTasks,
            'doneTasks'  => $doneTasks,
        ]);
    }

    public function edit($id)
    {
        $project = $this->model->find($id);
        if (!$project) return redirect()->to('/projects')->with('error', 'Proyek tidak ditemukan.');

        $clientModel = new ClientModel();
        return view('projects/edit', [
            'project' => $project,
            'clients' => $clientModel->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function update($id)
    {
        $data = [
            'client_id'   => $this->request->getPost('client_id'),
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'status'      => $this->request->getPost('status'),
            'deadline'    => $this->request->getPost('deadline') ?: null,
        ];

        if (!$this->model->update($id, $data)) {
            return redirect()->back()->with('errors', $this->model->errors())->withInput();
        }

        return redirect()->to('/projects/' . $id)->with('success', 'Proyek berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->model->delete($id);
        return redirect()->to('/projects')->with('success', 'Proyek berhasil dihapus.');
    }
}
