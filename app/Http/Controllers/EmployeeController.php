<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmployeeStoreRequest;
use App\Models\Employee;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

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

    public function store(EmployeeStoreRequest $request): RedirectResponse
    {
        Employee::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'department' => $request->department,
            'salary' => $request->salary,
        ]);

        return redirect()->route('employees.index');
    }

    public function edit(int $id): View
    {
        $employee = Employee::findOrFail($id);

        return view('employees.edit', ['employee' => $employee]);
    }

    public function update(EmployeeStoreRequest $request, int $id): RedirectResponse
    {
        $employee = Employee::findOrFail($id);

        $employee->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'department' => $request->department,
            'salary' => $request->salary,
        ]);

        return redirect()->route('employees.index');
    }

    public function delete(int $id): RedirectResponse
    {
        $employee = Employee::findOrFail($id);

        $employee->delete();

        return redirect()->route('employees.index');
    }
}
