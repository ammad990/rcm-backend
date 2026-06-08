<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\Filter\Filters;
use App\Models\Filter;
use App\Models\User;    
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Helpers\ARPCache; 

class FilterController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return JsonResponse
     */
    public function index(Request $request)
    {
        $companyId = Auth::user()->company_id;

        $filter = Filter::where(function ($query) {
            $query->where(function ($query) {
                $query->where('user_id', Auth::id())->whereIn('availability', ['private', 'public']);
            })->orWhere('availability', 'public');
        })->where('company_id', $companyId)->with([
            'user' => function ($query) {
                $query->select('id', 'first_name', 'last_name', 'email');
            }
        ]);

        if ($request->query('type')) {
            $filter->where('type', $request->type);
        }
        return response()->json(Filters::collection($filter->orderBy('title', 'asc')->get()));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return JsonResponse|void
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'title' => 'required|string',
            'data' => 'required|json',
            'availability' => 'required|string|in:private,public,temporary'
        ]);
        // find if there is any default filter or not
        // if no filter then mark it as default otherwise left it as it is
        $filter = new Filter();
        $filter->fill($request->all());
        if ($filter->save()) {
            $user = auth()->user();
            Log::info("AR Aging - Filter Menu - Save {$request->availability} filter at {$user->company?->name} ({$user->company?->external_id}) by {$user->email}");
            return response()->json(new Filters($filter));
        }

    }

    /**
     * Display the specified resource.
     *
     * @param string $uuid
     * @return JsonResponse
     */
    public function show(string $uuid)
    {
        $companyId = Auth::user()->company_id;

        $filter = Filter::where('uuid', $uuid)->where('company_id', $companyId)->firstOrFail();
        return response()->json(new Filters($filter));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function destroy($id)
    {
        $filter = Filter::findOrFail($id);
        if ($filter->user_id == Auth::id() || Auth::user()->isAdmin()) {
            $filter->delete();
            return response()->json(['message' => 'Filter removed']);
        }
        return response()->json(['message' => 'Cannot remove filter'], 400);
    }
}
