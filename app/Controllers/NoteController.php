<?php

namespace App\Controllers;

use App\Models\NoteModel;
use CodeIgniter\Controller;

class NoteController extends Controller
{
    protected NoteModel $model;

    public function __construct()
    {
        $this->model = new NoteModel();
    }

    public function store()
    {
        $projectId = $this->request->getPost('project_id');
        $this->model->insert([
            'project_id' => $projectId,
            'content'    => $this->request->getPost('content'),
        ]);
        return redirect()->to('/projects/' . $projectId)->with('success', 'Catatan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $note = $this->model->find($id);
        if (!$note) return redirect()->back()->with('error', 'Catatan tidak ditemukan.');
        return view('notes/edit', ['note' => $note]);
    }

    public function update($id)
    {
        $note = $this->model->find($id);
        $this->model->update($id, ['content' => $this->request->getPost('content')]);
        return redirect()->to('/projects/' . $note['project_id'])->with('success', 'Catatan berhasil diperbarui.');
    }

    public function delete($id)
    {
        $note      = $this->model->find($id);
        $projectId = $note['project_id'] ?? null;
        $this->model->delete($id);
        return redirect()->to('/projects/' . $projectId)->with('success', 'Catatan berhasil dihapus.');
    }
}
