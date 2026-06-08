<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\Balance\Insurance;
use App\Models\Balance;
use App\Models\InsuranceCompany;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class InsuranceController extends Controller
{
    /**
     * Get and grouped insurance_companies from the Balance table
     * Returned a formatted array, so it can be used in facility filter component
     * @return JsonResponse
     */
    public function __invoke(): JsonResponse
    {
        $insurance = InsuranceCompany::where('company_id', Auth::user()->company_id)
            ->has('balances')->orderBy('name', 'asc')
            ->get();
        return response()->json(Insurance::collection($insurance));
    }
}
