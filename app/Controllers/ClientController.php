<?php

namespace App\Controllers;

use App\Models\ClientModel;
use App\Models\ProjectModel;
use CodeIgniter\Controller;

class ClientController extends Controller
{
    protected ClientModel $model;

    public function __construct()
    {
        $this->model = new ClientModel();
    }

    public function index()
    {
        return view('clients/index', [
            'clients' => $this->model->withProjectCount(),
        ]);
    }

    public function create()
    {
        return view('clients/create');
    }

    public function store()
    {
        $data = [
            'name'    => $this->request->getPost('name'),
            'email'   => $this->request->getPost('email'),
            'phone'   => $this->request->getPost('phone'),
            'company' => $this->request->getPost('company'),
        ];

        if (!$this->model->insert($data)) {
            return redirect()->back()->with('errors', $this->model->errors())->withInput();
        }

        return redirect()->to('/clients')->with('success', 'Klien berhasil ditambahkan.');
    }

    public function show($id)
    {
        $client       = $this->model->find($id);
        if (!$client) return redirect()->to('/clients')->with('error', 'Klien tidak ditemukan.');

        $projectModel = new ProjectModel();
        $projects     = $projectModel->getByClient($id);

        return view('clients/show', [
            'client'   => $client,
            'projects' => $projects,
        ]);
    }

    public function edit($id)
    {
        $client = $this->model->find($id);
        if (!$client) return redirect()->to('/clients')->with('error', 'Klien tidak ditemukan.');

        return view('clients/edit', ['client' => $client]);
    }

    public function update($id)
    {
        $data = [
            'name'    => $this->request->getPost('name'),
            'email'   => $this->request->getPost('email'),
            'phone'   => $this->request->getPost('phone'),
            'company' => $this->request->getPost('company'),
        ];

        if (!$this->model->update($id, $data)) {
            return redirect()->back()->with('errors', $this->model->errors())->withInput();
        }

        return redirect()->to('/clients/' . $id)->with('success', 'Klien berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->model->delete($id);
        return redirect()->to('/clients')->with('success', 'Klien berhasil dihapus.');
    }
}
