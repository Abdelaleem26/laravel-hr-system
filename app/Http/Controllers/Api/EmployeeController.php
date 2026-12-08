<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Http\Resources\EmployeeResource;
use App\Models\Employee;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class EmployeeController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Employee::class);

        $query = Employee::with(['user', 'department', 'position', 'manager.user'])
            ->when($request->filled('department_id'), fn ($q) => $q->where('department_id', $request->department_id))
            ->when($request->filled('position_id'), fn ($q) => $q->where('position_id', $request->position_id))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->whereHas('user', fn ($u) => $u->where('name', 'like', '%'.$request->search.'%')
                    ->orWhere('email', 'like', '%'.$request->search.'%'))
                    ->orWhere('employee_code', 'like', '%'.$request->search.'%');
            });

        // المدير يرى موظفي قسمه فقط
        if ($request->user()->hasRole('manager') && ! $request->user()->hasAnyRole(['admin', 'hr'])) {
            $query->where('department_id', $request->user()->employee?->department_id);
        }

        return EmployeeResource::collection(
            $query->orderByDesc('created_at')->paginate($request->integer('per_page', 15))
        );
    }

    public function store(StoreEmployeeRequest $request): JsonResponse
    {
        $data = $request->validated();

        // بننشئ اليوزر والموظف والدور في معاملة واحدة عشان لو حاجة فشلت يرجع كله
        $employee = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'phone' => $data['phone'] ?? null,
            ]);

            $role = Role::firstOrCreate(['name' => $data['role']], ['display_name' => $data['role']]);
            $user->roles()->attach($role);

            return Employee::create([
                'user_id' => $user->id,
                'employee_code' => 'EMP-'.strtoupper(Str::random(6)),
                'department_id' => $data['department_id'],
                'position_id' => $data['position_id'],
                'manager_id' => $data['manager_id'] ?? null,
                'hire_date' => $data['hire_date'],
                'salary' => $data['salary'],
                'insurance_rate' => $data['insurance_rate'] ?? 11.0,
                'employment_type' => $data['employment_type'],
                'status' => $data['status'] ?? 'probation',
                'birth_date' => $data['birth_date'] ?? null,
                'gender' => $data['gender'] ?? null,
                'address' => $data['address'] ?? null,
                'national_id' => $data['national_id'] ?? null,
                'bank_account' => $data['bank_account'] ?? null,
                'emergency_contact_name' => $data['emergency_contact_name'] ?? null,
                'emergency_contact_phone' => $data['emergency_contact_phone'] ?? null,
            ]);
        });

        return response()->json([
            'message' => 'تم إنشاء الموظف بنجاح.',
            'employee' => new EmployeeResource($employee->load(['user', 'department', 'position'])),
        ], 201);
    }

    public function show(Request $request, Employee $employee): JsonResponse
    {
        $this->authorize('view', $employee);

        return response()->json([
            'employee' => new EmployeeResource($employee->load([
                'user', 'department', 'position', 'manager.user',
                'leaveRequests.leaveType', 'payrolls', 'attendances',
            ])),
        ]);
    }

    public function update(UpdateEmployeeRequest $request, Employee $employee): JsonResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $employee) {
            if (isset($data['name']) || isset($data['email']) || isset($data['phone'])) {
                $employee->user->update(array_filter([
                    'name' => $data['name'] ?? null,
                    'email' => $data['email'] ?? null,
                    'phone' => $data['phone'] ?? null,
                ], fn ($v) => $v !== null));
            }

            $employee->update(collect($data)->except(['name', 'email', 'phone'])->toArray());
        });

        return response()->json([
            'message' => 'تم تحديث بيانات الموظف بنجاح.',
            'employee' => new EmployeeResource($employee->fresh()->load(['user', 'department', 'position'])),
        ]);
    }

    public function destroy(Employee $employee): JsonResponse
    {
        $this->authorize('delete', $employee);

        $employee->delete(); // soft delete

        return response()->json(['message' => 'تم حذف الموظف بنجاح (حذف مؤقت).']);
    }

    /** موظفو قسم معين — للمدير */
    public function myTeam(Request $request): AnonymousResourceCollection
    {
        $employee = $request->user()->employee;

        if (! $employee) {
            return response()->json(['message' => 'لا يوجد ملف موظف مرتبط بحسابك.'], 404);
        }

        $team = Employee::with(['user', 'position'])
            ->where('manager_id', $employee->id)
            ->orWhere(function ($q) use ($employee) {
                $q->where('department_id', $employee->department_id)
                    ->where('id', '!=', $employee->id);
            })
            ->paginate($request->integer('per_page', 15));

        return EmployeeResource::collection($team);
    }
}
