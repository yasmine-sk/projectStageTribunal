<?php

namespace App\Http\Controllers;

use App\Models\CertificateType;
use App\Models\Employee;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->input('search', ''));
        $status = $request->input('status');

        $employees = Employee::query();

        if ($search) {
            $employees->where(function ($query) use ($search) {
                $query->where('nom_complet', 'LIKE', "%{$search}%")
                      ->orWhere('matricule', 'LIKE', "%{$search}%")
                      ->orWhere('cin', 'LIKE', "%{$search}%")
                      ->orWhere('service', 'LIKE', "%{$search}%")
                      ->orWhere('grade', 'LIKE', "%{$search}%");
            });
        }

        if ($status) {
            $employees->where('statut_administratif', $status);
        }

        $employees = $employees->latest()->paginate(15)->withQueryString();

        $statuses = ['مثبت', 'متدرب', 'عقد', 'متقاعد'];

        return view('employees.index', compact('employees', 'search', 'status', 'statuses'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom_complet' => 'required|string|max:255',
            'matricule' => 'required|string|unique:employees,matricule',
            'cin' => 'required|string|unique:employees,cin',
            'date_naissance' => 'required|date',
            'date_embauche' => 'required|date',
            'fonction' => 'required|string|max:255',
            'service' => 'required|string|max:255',
            'grade' => 'required|string|max:255',
            'telephone' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'statut_administratif' => 'required|in:مثبت,متدرب,عقد,متقاعد',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        $credentials = [
            'email' => $validated['email'],
            'password' => $validated['password'],
        ];

        unset($validated['email'], $validated['password']);

        if ($request->hasFile('photo')) {
            $uploadPath = public_path('images/employees');

            if (! is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            $photo = $request->file('photo');
            $photoName = 'employee-' . now()->format('YmdHis') . '-' . uniqid() . '.' . $photo->getClientOriginalExtension();

            $photo->move($uploadPath, $photoName);
            $validated['photo'] = $photoName;
        }

        DB::transaction(function () use ($validated, $credentials) {
            $employee = Employee::create($validated);

            User::create([
                'name' => $employee->nom_complet,
                'email' => $credentials['email'],
                'password' => Hash::make($credentials['password']),
                'role' => 'employee',
                'employee_id' => $employee->id,
            ]);
        });

        return redirect()->route('admin.employees.index')->with('success', 'تم إضافة الموظف بنجاح');
    }

    public function edit(Employee $employee)
    {
        return view('employees.edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'nom_complet' => 'required|string|max:255',
            'matricule' => 'required|string|unique:employees,matricule,' . $employee->id,
            'cin' => 'required|string|unique:employees,cin,' . $employee->id,
            'date_naissance' => 'required|date',
            'date_embauche' => 'required|date',
            'fonction' => 'required|string|max:255',
            'service' => 'required|string|max:255',
            'grade' => 'required|string|max:255',
            'telephone' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'statut_administratif' => 'required|in:مثبت,متدرب,عقد,متقاعد',
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($employee->user?->id),
            ],
            'password' => 'nullable|string|min:6',
        ]);

        $credentials = [
            'email' => $validated['email'],
            'password' => $validated['password'] ?? null,
        ];

        unset($validated['email'], $validated['password']);

        if ($request->hasFile('photo')) {
            $uploadPath = public_path('images/employees');

            if (! is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            $photo = $request->file('photo');
            $photoName = 'employee-' . now()->format('YmdHis') . '-' . uniqid() . '.' . $photo->getClientOriginalExtension();

            $photo->move($uploadPath, $photoName);
            $validated['photo'] = $photoName;
        }

        DB::transaction(function () use ($employee, $validated, $credentials) {
            $employee->update($validated);

            $userData = [
                'name' => $employee->nom_complet,
                'email' => $credentials['email'],
                'role' => 'employee',
            ];

            if ($credentials['password']) {
                $userData['password'] = Hash::make($credentials['password']);
            }

            $employee->user()
                ->updateOrCreate(['employee_id' => $employee->id], $userData);
        });

        return redirect()->route('admin.employees.index')->with('success', 'تم تحديث الموظف بنجاح');
    }

    public function destroy(Employee $employee)
    {
        DB::transaction(function () use ($employee) {
            $employee->user?->delete();
            $employee->delete();
        });

        return redirect()->route('admin.dashboard')->with('success', 'تم حذف الموظف بنجاح');
    }

    public function show(Employee $employee)
    {
        $certificates = $employee->generatedCertificates()->with('certificateType')->latest()->get();
        $certificateTypes = CertificateType::all();
        $yearsOfService = (int) Carbon::parse($employee->date_embauche)->diffInYears(Carbon::now());

        return view('employees.show', compact('employee', 'certificates', 'certificateTypes', 'yearsOfService'));
    }
}
