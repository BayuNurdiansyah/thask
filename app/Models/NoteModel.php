<?php

namespace App\Models;

use CodeIgniter\Model;

class NoteModel extends Model
{
    protected $table      = 'notes';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = ['project_id', 'content'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'project_id' => 'required|integer',
        'content'    => 'required|min_length[1]',
    ];

    public function getByProject($projectId)
    {
        return $this->where('project_id', $projectId)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }
}
