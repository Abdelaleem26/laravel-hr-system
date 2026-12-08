<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePayrollRequest;
use App\Http\Resources\PayrollResource;
use App\Models\Payroll;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

use Illuminate\Http\Request;

class PayrollController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Payroll::class);

        $query = Payroll::with('employee.user')
            ->when($request->filled('salary_month'), function ($q) use ($request) {
                $q->where('salary_month', $request->salary_month.'-01');
            })
            ->when($request->filled('employee_id'), fn ($q) => $q->where('employee_id', $request->employee_id))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status));

        return PayrollResource::collection(
            $query->orderByDesc('salary_month')->paginate($request->integer('per_page', 15))
        );
    }

    public function store(StorePayrollRequest $request): JsonResponse
    {
        $data = $request->validated();

        $exists = Payroll::where('employee_id', $data['employee_id'])
            ->where('salary_month', $data['salary_month'])
            ->exists();

        if ($exists) {
            return response()->json(['message' => 'يوجد كشف راتب لهذا الموظف في هذا الشهر.'], 422);
        }

        // التأمينات بتتحسب من الراتب الأساسي على نسبة الموظف (الافتراضي 11%)،
        // ولو الطلب جايب قيمة جاهزة بناخدها زي ما هي.
        $employee = \App\Models\Employee::findOrFail($data['employee_id']);
        $insurance = (float) ($data['insurance_deduction'] ?? Payroll::insuranceFor((float) $data['base_salary'], $employee->insuranceRate()));

        $net = Payroll::calculateNet(
            (float) $data['base_salary'],
            (float) ($data['allowances'] ?? 0),
            (float) ($data['deductions'] ?? 0),
            (float) ($data['overtime_pay'] ?? 0),
            (float) ($data['bonus'] ?? 0),
            (float) ($data['insurance_deduction'] ?? $insurance),
        );

        $payroll = Payroll::create(array_merge($data, [
            'insurance_deduction' => $insurance,
            'net_salary' => $net,
        ]));

        return response()->json([
            'message' => 'تم إنشاء كشف الراتب بنجاح.',
            'payroll' => new PayrollResource($payroll->load('employee.user')),
        ], 201);
    }

    // توليد كشوف شهر كامل — التأمينات بتتخصم من الصافي على نسبة كل موظف
    public function generateMonth(Request $request): JsonResponse
    {
        $data = $request->validate([
            'salary_month' => ['required', 'date_format:Y-m'],
        ]);

        $month = $data['salary_month'].'-01';
        $created = 0;

        foreach (\App\Models\Employee::active()->get() as $employee) {
            $exists = Payroll::where('employee_id', $employee->id)->where('salary_month', $month)->exists();
            if ($exists) {
                continue;
            }

            $insurance = Payroll::insuranceFor((float) $employee->salary, $employee->insuranceRate());

            Payroll::create([
                'employee_id' => $employee->id,
                'salary_month' => $month,
                'base_salary' => $employee->salary,
                'insurance_deduction' => $insurance,
                'net_salary' => Payroll::calculateNet((float) $employee->salary, 0, 0, 0, 0, $insurance),
            ]);
            $created++;
        }

        return response()->json([
            'message' => "تم توليد {$created} كشف راتب لشهر {$data['salary_month']}.",
            'created_count' => $created,
        ], 201);
    }

    public function show(Payroll $payroll): JsonResponse
    {
        $this->authorize('view', $payroll);

        return response()->json([
            'payroll' => new PayrollResource($payroll->load('employee.user')),
        ]);
    }

    public function update(Request $request, Payroll $payroll): JsonResponse
    {
        $this->authorize('update', $payroll);

        $data = $request->validate([
            'allowances' => ['sometimes', 'numeric', 'min:0'],
            'deductions' => ['sometimes', 'numeric', 'min:0'],
            'insurance_deduction' => ['sometimes', 'numeric', 'min:0'],
            'overtime_pay' => ['sometimes', 'numeric', 'min:0'],
            'bonus' => ['sometimes', 'numeric', 'min:0'],
            'status' => ['sometimes', 'in:draft,approved,paid'],
            'notes' => ['nullable', 'string'],
        ]);

        // لو اتغير الأساسي أو النسبة، التأمينات بتتحسب من جديد على نسبة الموظف
        $insurance = (float) ($data['insurance_deduction'] ?? Payroll::insuranceFor(
            (float) $payroll->base_salary,
            $payroll->employee->insuranceRate()
        ));

        $payroll->update($data);
        $payroll->update([
            'insurance_deduction' => $insurance,
            'net_salary' => Payroll::calculateNet(
                (float) $payroll->base_salary,
                (float) $payroll->allowances,
                (float) $payroll->deductions,
                (float) $payroll->overtime_pay,
                (float) $payroll->bonus,
                $insurance,
            ),
        ]);

        return response()->json([
            'message' => 'تم تحديث كشف الراتب بنجاح.',
            'payroll' => new PayrollResource($payroll->fresh()->load('employee.user')),
        ]);
    }

    public function markPaid(Payroll $payroll): JsonResponse
    {
        $this->authorize('update', $payroll);
        $payroll->markAsPaid();

        return response()->json([
            'message' => 'تم تأكيد صرف الراتب.',
            'payroll' => new PayrollResource($payroll->fresh()->load('employee.user')),
        ]);
    }

    public function myPayrolls(Request $request): AnonymousResourceCollection
    {
        $employee = $request->user()->employee;

        if (! $employee) {
            return response()->json(['message' => 'لا يوجد ملف موظف مرتبط بحسابك.'], 404);
        }

        return PayrollResource::collection(
            $employee->payrolls()->orderByDesc('salary_month')->paginate($request->integer('per_page', 12))
        );
    }
}
