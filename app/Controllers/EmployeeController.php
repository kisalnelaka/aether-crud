<?php

declare(strict_types=1);

namespace App\Controllers;

use Aether\Attributes\Controller;
use Aether\Attributes\Get;
use Aether\Attributes\Post;
use Aether\Http\Request;
use Aether\Http\Response;
use Aether\View\View;
use Aether\Database\QueryBuilder;
use Aether\Database\ConnectionPool;

#[Controller]
final class EmployeeController
{
    private QueryBuilder $db;

    public function __construct(ConnectionPool $pool)
    {
        $this->db = new QueryBuilder($pool);
    }

    #[Get(path: '/')]
    public function index(): Response
    {
        $employees = $this->db->table('employees')->orderBy('created_at', 'DESC')->get();
        $count = count($employees);
        $totalSalary = array_sum(array_column($employees, 'salary'));

        return View::response('employees.index', [
            'title' => 'Dashboard - Employee Management',
            'employees' => $employees,
            'stats' => [
                'count' => $count,
                'avg_salary' => $count > 0 ? $totalSalary / $count : 0,
                'total_salary' => $totalSalary
            ]
        ], layout: 'layouts.app');
    }

    #[Get(path: '/employees/create')]
    public function create(): Response
    {
        return View::response('employees.create', [
            'title' => 'Add Employee'
        ], layout: 'layouts.app');
    }

    #[Post(path: '/employees')]
    public function store(Request $request): Response
    {
        $data = [
            'name' => $request->getPost('name'),
            'email' => $request->getPost('email'),
            'position' => $request->getPost('position'),
            'department' => $request->getPost('department'),
            'salary' => (float)$request->getPost('salary')
        ];

        $this->db->table('employees')->insert($data)->execute();

        return Response::redirect('/?message=Employee+added+successfully');
    }

    #[Get(path: '/employees/edit/{id}')]
    public function edit(Request $request): Response
    {
        $id = (int)$request->getRouteParam('id');
        $employee = $this->db->table('employees')->where('id', $id)->first();

        if (!$employee) {
            return Response::redirect('/?message=Employee+not+found');
        }

        return View::response('employees.edit', [
            'title' => 'Edit Employee',
            'employee' => $employee
        ], layout: 'layouts.app');
    }

    #[Post(path: '/employees/update/{id}')]
    public function update(Request $request): Response
    {
        $id = (int)$request->getRouteParam('id');
        $data = [
            'name' => $request->getPost('name'),
            'email' => $request->getPost('email'),
            'position' => $request->getPost('position'),
            'department' => $request->getPost('department'),
            'salary' => (float)$request->getPost('salary')
        ];

        $this->db->table('employees')->where('id', $id)->update($data)->execute();

        return Response::redirect('/?message=Employee+updated+successfully');
    }

    #[Post(path: '/employees/delete/{id}')]
    public function delete(Request $request): Response
    {
        $id = (int)$request->getRouteParam('id');
        $this->db->table('employees')->where('id', $id)->delete()->execute();

        return Response::redirect('/?message=Employee+deleted+successfully');
    }
}
