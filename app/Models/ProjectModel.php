<?php

namespace App\Models;

use CodeIgniter\Model;

class ProjectModel extends Model
{
    protected $table      = 'projects';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = ['client_id', 'name', 'description', 'status', 'deadline'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'client_id' => 'required|integer',
        'name'      => 'required|min_length[2]|max_length[150]',
        'status'    => 'required|in_list[active,done,on_hold]',
    ];

    public function withClientAndStats()
    {
        return $this->db->table('projects')
            ->select('projects.*, clients.name as client_name,
                      COUNT(tasks.id) as total_tasks,
                      SUM(tasks.is_done) as done_tasks')
            ->join('clients', 'clients.id = projects.client_id', 'left')
            ->join('tasks', 'tasks.project_id = projects.id', 'left')
            ->groupBy('projects.id')
            ->orderBy('projects.created_at', 'DESC')
            ->get()->getResultArray();
    }

    public function findWithClient($id)
    {
        return $this->db->table('projects')
            ->select('projects.*, clients.name as client_name')
            ->join('clients', 'clients.id = projects.client_id', 'left')
            ->where('projects.id', $id)
            ->get()->getRowArray();
    }

    public function getByClient($clientId)
    {
        return $this->db->table('projects')
            ->select('projects.*, COUNT(tasks.id) as total_tasks, SUM(tasks.is_done) as done_tasks')
            ->join('tasks', 'tasks.project_id = projects.id', 'left')
            ->where('projects.client_id', $clientId)
            ->groupBy('projects.id')
            ->orderBy('projects.created_at', 'DESC')
            ->get()->getResultArray();
    }
}
