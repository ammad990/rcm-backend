<?php

namespace App\Http\Requests\Task\Statuses;

use App\Models\CompanyTaskStatuses;
use Illuminate\Foundation\Http\FormRequest;

class CompanyTaskStatusesStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        $statuses = $this->all();

        foreach ($statuses as $status) {
            $instance = CompanyTaskStatuses::find($status['id']);
            if (!$instance || !auth()->user()->can('update', $instance)) {
                return false;
            }
        }

        return auth()->check();
    }

    public function rules(): array
    {
        return [
            '*.id' => 'required|integer|exists:task_status_company,id',
            '*.enabled' => 'required|boolean',
            '*.list_order' => 'required|integer|min:0',
        ];
    }
}
