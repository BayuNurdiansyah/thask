<?php

namespace App\Models;

use CodeIgniter\Model;

class TaskModel extends Model
{
    protected $table      = 'tasks';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = ['project_id', 'title', 'is_done', 'deadline', 'meeting_at'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'project_id' => 'required|integer',
        'title'      => 'required|min_length[2]|max_length[200]',
    ];

    public function getByProject($projectId)
    {
        return $this->where('project_id', $projectId)
                    ->orderBy('is_done', 'ASC')
                    ->orderBy('deadline', 'ASC')
                    ->findAll();
    }

    public function getFiltered(array $filters = [])
    {
        $builder = $this->db->table('tasks')
            ->select('tasks.*, projects.name as project_name, projects.id as project_id, clients.name as client_name')
            ->join('projects', 'projects.id = tasks.project_id', 'left')
            ->join('clients', 'clients.id = projects.client_id', 'left');

        if (!empty($filters['status'])) {
            if ($filters['status'] === 'done')    $builder->where('tasks.is_done', 1);
            if ($filters['status'] === 'pending') $builder->where('tasks.is_done', 0);
        }
        if (!empty($filters['client_id'])) {
            $builder->where('clients.id', (int)$filters['client_id']);
        }
        if (!empty($filters['project_id'])) {
            $builder->where('tasks.project_id', (int)$filters['project_id']);
        }
        if (!empty($filters['search'])) {
            $builder->like('tasks.title', $filters['search']);
        }

        return $builder->orderBy('tasks.is_done', 'ASC')
                       ->orderBy('tasks.deadline', 'ASC')
                       ->get()->getResultArray();
    }

    public function getUpcomingDeadlines($limit = 5)
    {
        return $this->db->table('tasks')
            ->select('tasks.*, projects.name as project_name, clients.name as client_name')
            ->join('projects', 'projects.id = tasks.project_id', 'left')
            ->join('clients', 'clients.id = projects.client_id', 'left')
            ->where('tasks.is_done', 0)
            ->where('tasks.deadline >=', date('Y-m-d'))
            ->orderBy('tasks.deadline', 'ASC')
            ->limit($limit)
            ->get()->getResultArray();
    }
}
