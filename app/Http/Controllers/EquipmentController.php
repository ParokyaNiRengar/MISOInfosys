<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Equipment;
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Equipment::with('employee');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('barcode', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('serial_number', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhereHas('employee', function ($eq) use ($search) {
                        $eq->where('name', 'like', "%{$search}%")
                            ->orWhere('employee_code', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->input('status') === 'working') {
            $query->where('is_broken', false);
        } elseif ($request->input('status') === 'broken') {
            $query->where('is_broken', true);
        }

        if ($request->filled('department')) {
            $dept = $request->input('department');
            $query->whereHas('employee', function ($eq) use ($dept) {
                $eq->where('department', $dept);
            });
        }

        $equipment = $query->latest()->paginate(15)->appends($request->query());
        $employees = Employee::orderBy('name')->get();
        $departments = Employee::select('department')->distinct()->orderBy('department')->pluck('department');

        return view('equipment.index', compact('equipment', 'employees', 'departments'));
    }

    public function publicTag(string $barcode)
    {
        $equipment = Equipment::with('employee')
            ->where('barcode', $barcode)
            ->firstOrFail();

        return view('equipment.tag', compact('equipment'));
    }

    public function qrStickers(Request $request)
    {
        $query = Equipment::with('employee');

        if ($request->filled('ids')) {
            $ids = array_filter(array_map('intval', explode(',', (string) $request->input('ids'))));
            if (!empty($ids)) {
                $query->whereIn('id', $ids);
            }
        } else {
            if ($request->filled('search')) {
                $search = $request->input('search');
                $query->where(function ($q) use ($search) {
                    $q->where('barcode', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('serial_number', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%")
                        ->orWhereHas('employee', function ($eq) use ($search) {
                            $eq->where('name', 'like', "%{$search}%")
                                ->orWhere('employee_code', 'like', "%{$search}%");
                        });
                });
            }

            if ($request->input('status') === 'working') {
                $query->where('is_broken', false);
            } elseif ($request->input('status') === 'broken') {
                $query->where('is_broken', true);
            }

            if ($request->filled('department')) {
                $dept = $request->input('department');
                $query->whereHas('employee', function ($eq) use ($dept) {
                    $eq->where('department', $dept);
                });
            }
        }

        $equipment = $query->orderBy('name')->get();

        return view('equipment.qr_stickers', compact('equipment'));
    }

    public function scan()
    {
        $employees = Employee::orderBy('name')->get();
        $recentScans = Equipment::with('employee')->latest('updated_at')->take(6)->get();

        return view('equipment.scan', compact('employees', 'recentScans'));
    }

    public function lookupByBarcode(Request $request)
    {
        $raw = trim((string) $request->query('barcode', ''));

        if ($raw === '') {
            return response()->json(['found' => false, 'message' => 'Barcode is required.'], 422);
        }

        $barcode = $raw;
        if (filter_var($raw, FILTER_VALIDATE_URL)) {
            $path = trim((string) parse_url($raw, PHP_URL_PATH), '/');
            $segments = explode('/', $path);
            if (!empty($segments)) {
                $barcode = urldecode(end($segments));
            }
        }

        $equipment = Equipment::with('employee')->where('barcode', $barcode)->first();

        if (!$equipment && $barcode !== $raw) {
            $equipment = Equipment::with('employee')->where('barcode', $raw)->first();
        }

        if (!$equipment) {
            return response()->json([
                'found' => false,
                'barcode' => $barcode,
            ]);
        }

        return response()->json([
            'found' => true,
            'equipment' => $equipment,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'barcode' => 'nullable|string|max:255|unique:equipment,barcode',
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'serial_number' => 'nullable|string|max:255',
            'employee_id' => 'nullable|exists:employees,id',
            'is_broken' => 'nullable|boolean',
            'notes' => 'nullable|string',
            'acquired_at' => 'nullable|date',
        ]);

        if (empty($validated['barcode'])) {
            do {
                $code = 'MUN-' . date('Y') . '-' . str_pad((string) mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
            } while (Equipment::where('barcode', $code)->exists());
            $validated['barcode'] = $code;
        }

        $validated['is_broken'] = $request->boolean('is_broken');

        Equipment::create($validated);

        return redirect()->back()->with('success', 'Equipment "' . $validated['name'] . '" registered with QR Code ' . $validated['barcode'] . '.');
    }

    public function update(Request $request, Equipment $equipment)
    {
        $validated = $request->validate([
            'barcode' => 'required|string|max:255|unique:equipment,barcode,' . $equipment->id,
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'serial_number' => 'nullable|string|max:255',
            'employee_id' => 'nullable|exists:employees,id',
            'is_broken' => 'nullable|boolean',
            'notes' => 'nullable|string',
            'acquired_at' => 'nullable|date',
        ]);

        $validated['is_broken'] = $request->boolean('is_broken');

        $equipment->update($validated);

        return redirect()->back()->with('success', 'Equipment "' . $equipment->name . '" updated successfully.');
    }

    public function toggleStatus(Request $request, Equipment $equipment)
    {
        $isBroken = $request->has('is_broken')
            ? $request->boolean('is_broken')
            : !$equipment->is_broken;

        $equipment->update(['is_broken' => $isBroken]);

        return response()->json([
            'success' => true,
            'id' => $equipment->id,
            'is_broken' => $equipment->is_broken,
            'status_label' => $equipment->is_broken ? 'Broken' : 'Working',
        ]);
    }

    public function destroy(Equipment $equipment)
    {
        $name = $equipment->name;
        $equipment->delete();

        return redirect()->back()->with('success', 'Equipment "' . $name . '" deleted.');
    }
}

