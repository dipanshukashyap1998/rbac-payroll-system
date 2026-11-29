<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\EmployeeSalary;
use App\Models\Payroll;
use App\Models\SalaryComponent;

class SalaryViewService
{
    public function __construct(
        private readonly TaxCalculationService $taxService,
        private readonly LeavePolicyService $leavePolicyService,
    ) {}

    public function buildBreakdown(?Employee $employee, EmployeeSalary $assignment, ?Payroll $payroll = null): ?array
    {
        if (! $employee || ! $assignment->salaryStructure) {
            return null;
        }

        $structure = $assignment->salaryStructure;
        $earnings = $structure->components->where('component_type', 'earning')->where('is_active', true)->values();
        $deductions = $structure->components->where('component_type', 'deduction')->where('is_active', true)->values();
        $base = (float) $structure->base_salary;
        $hra = (float) $structure->hra;
        $allowances = (float) $structure->allowances;
        $configuredDeductions = (float) $structure->deductions;

        $earningRows = $earnings->map(fn (SalaryComponent $component) => [
            'name' => $component->component_name,
            'type' => $component->component_type,
            'amount' => $this->resolveAmount($component, $base),
        ])->values();
        $deductionRows = $deductions->map(fn (SalaryComponent $component) => [
            'name' => $component->component_name,
            'type' => $component->component_type,
            'amount' => $this->resolveAmount($component, $base),
        ])->values();

        $earningTotal = (float) $earningRows->sum('amount');
        $deductionTotal = (float) $deductionRows->sum('amount');
        $gross = round($base + $hra + $allowances + $earningTotal, 2);
        $da = $this->findAmount($earningRows, ['DA', 'DEARNESS ALLOWANCE']);
        $ta = $this->findAmount($earningRows, ['TA', 'TRAVEL ALLOWANCE', 'TRANSPORT ALLOWANCE']);
        $pfBase = round($base + $da, 2);
        $esicBase = round(max(0, $gross - $hra), 2);
        $annualGross = round($gross * 12, 2);
        $state = $employee->company?->state ?? 'General';
        $incomeTax = $this->taxService->calculateIncomeTaxBreakdown($annualGross, 50000);
        $professionalTax = (float) $this->taxService->calculateProfessionalTax($annualGross, $state);
        $pf = (float) $this->taxService->calculatePFDeduction($pfBase);
        $esic = $this->taxService->calculateEsicDeduction($esicBase);
        $monthlyTax = round($incomeTax['tax'] / 12, 2);
        $other = round($configuredDeductions + $deductionTotal, 2);
        $payroll ??= new Payroll(['month' => (int) now()->month, 'year' => (int) now()->year]);
        $leave = $this->leavePolicyService->calculateLeaveDeduction($employee, $payroll, $gross);
        $total = round($monthlyTax + $professionalTax + $pf + (float) $esic['employee_share'] + $other + $leave['leave_deduction_amount'], 2);
        $net = round($gross - $total, 2);

        return [
            'base_salary' => $base, 'hra' => $hra, 'allowances' => $allowances,
            'gross_salary' => $gross, 'annual_gross_salary' => $annualGross,
            'earning_components' => $earningRows, 'deduction_components' => $deductionRows,
            'da_amount' => $da, 'ta_amount' => $ta, 'pf_wage_base' => $pfBase, 'pf_deduction' => $pf,
            'esic_wage_base' => $esicBase, 'esic_deduction' => (float) $esic['employee_share'],
            'esic_employer_share' => (float) $esic['employer_share'], 'esic_applicable' => (bool) $esic['applicable'],
            'professional_tax' => $professionalTax, 'income_tax_monthly' => $monthlyTax,
            'income_tax_annual' => round($incomeTax['tax'], 2), 'income_tax_slabs' => $incomeTax['slabs'],
            'leave_deduction_days' => $leave['leave_deduction_days'], 'leave_deduction' => $leave['leave_deduction_amount'],
            'leave_breakdown' => $leave, 'other_deductions' => $other, 'total_deductions' => $total,
            'net_salary' => $net, 'annual_net_salary' => round($net * 12, 2),
            'take_home_percent' => $gross > 0 ? round(($net / $gross) * 100, 2) : 0,
            'standard_deduction' => 50000, 'state' => $state,
        ];
    }

    private function resolveAmount(SalaryComponent $component, float $base): float
    {
        return $component->fixed_amount !== null
            ? (float) $component->fixed_amount
            : round(($base * (float) $component->percentage) / 100, 2);
    }

    private function findAmount($rows, array $names): float
    {
        $row = $rows->first(fn (array $row) => in_array(strtoupper(trim((string) $row['name'])), $names, true));

        return (float) ($row['amount'] ?? 0);
    }
}
