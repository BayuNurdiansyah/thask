<?php

namespace App\Controllers;

use App\Models\ClientModel;
use App\Models\ProjectModel;
use App\Models\TaskModel;
use CodeIgniter\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $clientModel  = new ClientModel();
        $projectModel = new ProjectModel();
        $taskModel    = new TaskModel();

        $totalClients  = $clientModel->countAll();
        $totalProjects = $projectModel->countAll();
        $totalTasks    = $taskModel->countAll();
        $doneTasks     = $taskModel->where('is_done', 1)->countAllResults();

        $recentProjects   = $projectModel->withClientAndStats();
        $upcomingDeadlines = $taskModel->getUpcomingDeadlines(6);

        return view('dashboard/index', [
            'totalClients'      => $totalClients,
            'totalProjects'     => $totalProjects,
            'totalTasks'        => $totalTasks,
            'doneTasks'         => $doneTasks,
            'recentProjects'    => array_slice($recentProjects, 0, 6),
            'upcomingDeadlines' => $upcomingDeadlines,
        ]);
    }
}
