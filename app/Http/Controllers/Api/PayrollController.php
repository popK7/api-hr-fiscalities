<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CalculatePayrollRequest;
use App\Services\PayrollEngine\PayrollCalculator;
use Illuminate\Http\JsonResponse;

class PayrollController extends Controller
{
    public function __construct(
        protected PayrollCalculator $payrollCalculator
    ) {}

    /**
     * Calculate payroll for an employee
     * 
     * POST /api/payroll/calculate
     */
    public function calculate(CalculatePayrollRequest $request): JsonResponse
    {
        try {
            $payload = $request->validated();
            
            $result = $this->payrollCalculator->calculate($payload);

            return response()->json([
                'success' => true,
                'data' => $result,
                'message' => 'Payroll calculated successfully',
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Payroll calculation failed: ' . $e->getMessage(),
                'error' => config('app.debug') ? $e->getTraceAsString() : null,
            ], 500);
        }
    }
}

