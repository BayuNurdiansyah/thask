<?php

namespace App\Models;

use CodeIgniter\Model;

class ClientModel extends Model
{
    protected $table      = 'clients';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = ['name', 'email', 'phone', 'company'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'name' => 'required|min_length[2]|max_length[100]',
    ];

    protected $validationMessages = [
        'name' => ['required' => 'Nama klien wajib diisi.'],
    ];

    public function withProjectCount()
    {
        return $this->db->table('clients')
            ->select('clients.*, COUNT(projects.id) as project_count')
            ->join('projects', 'projects.client_id = clients.id', 'left')
            ->groupBy('clients.id')
            ->orderBy('clients.name', 'ASC')
            ->get()->getResultArray();
    }
}
