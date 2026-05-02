<?php

namespace App\Http\Requests;

use App\Models\BudgetCycle;
use App\Services\BudgetCalculationService;
use Illuminate\Foundation\Http\FormRequest;

class StoreAllocationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasPermissionTo('allocate_funds');
    }

    public function rules(): array
    {
        return [
            'to_sector_id' => ['required', 'exists:sectors,id'],
            'amount' => ['required', 'numeric', 'min:1'],
            'comment' => ['nullable', 'max:500'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $cycle = BudgetCycle::where('is_active', true)->first();

            if (!$cycle) {
                $validator->errors()->add('amount', 'No active budget cycle found.');
                return;
            }

            if (!$cycle->is_active) {
                $validator->errors()->add('amount', 'Cannot allocate to an inactive budget cycle.');
                return;
            }

            $budgetService = app(BudgetCalculationService::class);
            $fromSector = $this->user()->responsibleSector;

            $validation = $budgetService->validateAllocationAmount(
                (string) $this->input('amount'),
                $fromSector,
                $cycle
            );

            if (!$validation['valid']) {
                $validator->errors()->add('amount', $validation['message']);
            }
        });
    }
}
