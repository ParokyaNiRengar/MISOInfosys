<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $query = Employee::withCount([
            'equipment',
            'equipment as working_equipment_count' => function ($q) {
                $q->where('is_broken', false);
            },
            'equipment as broken_equipment_count' => function ($q) {
                $q->where('is_broken', true);
            },
        ]);

        if ($request->filled('department')) {
            $query->where('department', $request->input('department'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('employee_code', 'like', "%{$search}%")
                    ->orWhere('position', 'like', "%{$search}%");
            });
        }

        $employees = $query->orderBy('name')->get();
        $departments = Employee::select('department')->distinct()->orderBy('department')->pluck('department');

        return view('employees.index', compact('employees', 'departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_code' => 'required|string|max:50|unique:employees,employee_code',
            'name' => 'required|string|max:255',
            'department' => 'required|string|max:150',
            'position' => 'nullable|string|max:150',
            'email' => 'nullable|email|max:255',
        ]);

        Employee::create($validated);

        return redirect()->back()->with('success', 'Employee "' . $validated['name'] . '" added successfully.');
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'employee_code' => 'required|string|max:50|unique:employees,employee_code,' . $employee->id,
            'name' => 'required|string|max:255',
            'department' => 'required|string|max:150',
            'position' => 'nullable|string|max:150',
            'email' => 'nullable|email|max:255',
        ]);

        $employee->update($validated);

        return redirect()->back()->with('success', 'Employee "' . $employee->name . '" updated.');
    }

    public function destroy(Employee $employee)
    {
        $name = $employee->name;
        $employee->delete();

        return redirect()->back()->with('success', 'Employee "' . $name . '" removed.');
    }
}

