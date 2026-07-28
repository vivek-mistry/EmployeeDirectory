<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index(): View
    {
        $employees = Employee::all();

        return view('employees.index', ['employees' => $employees]);
    }

    public function create(): View
    {
        return view('employees.create');
    }

    public function store(Request $request): void
    {
        //
    }

    public function edit(int $id): void
    {
        //
    }

    public function update(Request $request, int $id): void
    {
        //
    }

    public function delete(int $id): void
    {
        //
    }
}
