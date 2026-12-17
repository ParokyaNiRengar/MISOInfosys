<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Equipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $department = $request->query('department');
        $departments = Employee::select('department')->distinct()->orderBy('department')->pluck('department');

        $equipmentQuery = Equipment::query();
        $employeeQuery = Employee::query();

        if ($department) {
            $equipmentQuery->whereHas('employee', function ($q) use ($department) {
                $q->where('department', $department);
            });
            $employeeQuery->where('department', $department);
        }

        $totalEquipment = (clone $equipmentQuery)->count();
        $workingCount = (clone $equipmentQuery)->where('is_broken', false)->count();
        $brokenCount = (clone $equipmentQuery)->where('is_broken', true)->count();
        $employeeCount = $employeeQuery->count();

        $recentEquipment = (clone $equipmentQuery)->with('employee')
            ->latest()
            ->take(8)
            ->get();

        $brokenEquipment = (clone $equipmentQuery)->with('employee')
            ->where('is_broken', true)
            ->latest()
            ->get();

        $categoryStats = (clone $equipmentQuery)->select(
            'category',
            DB::raw('COUNT(*) as total'),
            DB::raw('SUM(CASE WHEN is_broken = 0 THEN 1 ELSE 0 END) as working'),
            DB::raw('SUM(CASE WHEN is_broken = 1 THEN 1 ELSE 0 END) as broken')
        )
            ->groupBy('category')
            ->orderByDesc('total')
            ->get();

        $employees = Employee::orderBy('name')->get();

        return view('dashboard', compact(
            'totalEquipment',
            'workingCount',
            'brokenCount',
            'employeeCount',
            'recentEquipment',
            'brokenEquipment',
            'categoryStats',
            'employees',
            'departments',
            'department'
        ));
    }
}
