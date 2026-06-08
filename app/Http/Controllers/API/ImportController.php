<?php

namespace App\Http\Controllers\API;

use App\Jobs\Import\ImportARAgingKleinReportJob;
use App\Jobs\Import\ImportCentralReachAuthorizationReportJob;
use App\Jobs\Import\ImportCentralReachContactsReportJob;
use App\Jobs\Import\ImportFacilityAddressReportJob;
use App\Jobs\Import\ImportKleinCensusReportJob;
use App\Jobs\Import\ImportPCCUBClaimsStuckInTrialsReportJob;
use App\Jobs\Import\ImportPCCUBClaimsInEditSubmitReportJob;
use App\Jobs\Import\ImportPCCUBClaimsNotGeneratedReportJob;
use App\Jobs\Import\ImportCentralReachReceivablesWithBucketsByDateOfServiceJob;
use App\Jobs\Import\ImportEmrNotesReportJob;
use Carbon\Carbon;
use Gate;
use Exception;
use Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

use App\ARP\Import\Repositories\ImportRepository;
use App\ARP\Import\Services\ImportService;

use App\Http\Requests\Import\ImportStoreRequest;
use App\Http\Resources\Import\ImportLast as ImportLastResource;

use App\Jobs\Import\ImportARAgingReportJob;
use App\Jobs\Import\ImportARAging24ReportJob;
use App\Jobs\Import\ImportActionSummaryReportJob;
use App\Jobs\Import\ImportDetailedCensusReportJob;
use App\Jobs\Import\ImportOptimaTherapyReportJob;
use App\Jobs\Import\ImportResidentListReportJob;
use Illuminate\Http\Response;

/**
 * Class ImportController
 *
 * @group Import management
 *
 * @package App\Http\Controllers\API
 */
class ImportController extends Controller
{

    public function __construct(ImportRepository $importRepository,
                                ImportService $importService)
    {
        $this->importRepository = $importRepository;
        $this->importService = $importService;
    }
    /**
     * Display a listing of the resource.
     *
     * @response {
     *  "exported_at": "05/21/20 2:14pm"
     * }
     *
     * @return Response
     */
    public function index()
    {
        $response = Gate::inspect('viewAny', 'App\Import');
        if ($response->allowed()) {
            return new ImportLastResource([
                'last_import' => $this->importService->getLastImportARAgingReport(),
                'last_color_shift' => $this->importService->getLastColorShiftARAgingReport()
            ]);
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @bodyParam report_name string required The import type. Available types: 'Optima_Therapy', 'ARAgingReport', 'Enterprise_Action_Summary', 'Detailed_Census'.
     * @bodyParam report file required The file for import
     *
     * @param ImportStoreRequest $request
     * @return JsonResponse
     */
    public function store(ImportStoreRequest $request): JsonResponse
    {
        try {
            $now = Carbon::now('CST');
            $exported_at = $now->format('Ymd_hms');
            $company = Auth::user()->company;
//                $path = Storage::disk('reports')->put('archive/OptimaTherapyReportImport', $request->report, 'gdfg.fgd');
            switch ($request->report_name){
                case 'ARAgingReport':
                    $path = $request->file('report')->storeAs(
                        'archive/ARAgingReportImport',
                        $company->external_id.'__'.env('AR_AGING_REPORT').'__'.$exported_at.'.'.$request->report->extension(),
                        'reports'
                    );
                    ImportARAgingReportJob::dispatch($path);
                    break;
                case 'CentralReachContacts':
                    $path = $request->file('report')->storeAs(
                        'archive/CentralReachContactsImport',
                        $company->external_id.'__'.env('CENTRAL_REACH_CONTACTS').'__'.$exported_at.'.'.$request->report->extension(),
                        'reports'
                    );
                    ImportCentralReachContactsReportJob::dispatch($path);
                    break;
                case 'ARAgingKlein':
                    $path = $request->file('report')->storeAs(
                        'archive/ARAgingKleinImport',
                        $company->external_id.'__'.env('AR_AGING_KLEIN').'__'.$exported_at.'.'.$request->report->extension(),
                        'reports'
                    );
                    ImportARAgingKleinReportJob::dispatch($path);
                    break;
                case 'Enterprise_Action_Summary':
                    $path = $request->file('report')->storeAs(
                        'archive/ActionSummaryReportImport',
                        $company->external_id.'__'.env('ACTION_SUMMARY_REPORT').'__'.$exported_at.'.'.$request->report->extension(),
                        'reports'
                    );
                    ImportActionSummaryReportJob::dispatch($path);
                    break;
                case 'Optima_Therapy':
                    $path = $request->file('report')->storeAs(
                        '',
                        $company->external_id.'__'.env('OPTIMA_THERAPY_REPORT').'__'.$exported_at.'.'.$request->report->extension(),
                        'reports'
                    );
                    ImportOptimaTherapyReportJob::dispatch($path);
                    break;
                case 'DetailedCensusReportNew':
                    $path = $request->file('report')->storeAs(
                        'archive/DetailedCensusReportNewImport',
                        $company->external_id.'__'.env('DETAILED_CENSUS_REPORT').'__'.$exported_at.'.'.$request->report->extension(),
                        'reports'
                    );
                    ImportDetailedCensusReportJob::dispatch($path);
                    break;
                case 'KleinCensusReport':
                    $path = $request->file('report')->storeAs(
                        'archive/KleinCensusReportImport',
                        $company->external_id.'__'.env('KLEIN_CENSUS_REPORT').'__'.$exported_at.'.'.$request->report->extension(),
                        'reports'
                    );
                    ImportKleinCensusReportJob::dispatch($path);
                    break;
                case 'CentralReachAuthorizationsReport':
                    $path = $request->file('report')->storeAs(
                        'archive/CentralReachAuthorizationsReportImport',
                        $company->external_id.'__'.env('CENTRAL_REACH_AUTHORIZATION_REPORT').'__'.$exported_at.'.'.$request->report->extension(),
                        'reports'
                    );
                    ImportCentralReachAuthorizationReportJob::dispatch($path);
                    break;
                case 'PCC-UB-Claims-Stuck-In-Trials':
                    $path = $request->file('report')->storeAs(
                        'archive/PCC_UB_Claims_Stuck_In_Trials_Import',
                        $company->external_id.'__'.env('PCC_UB_CLAIMS_STUCK_IN_TRIALS').'__'.$exported_at.'.'.$request->report->extension(),
                        'reports'
                    );
                    ImportPCCUBClaimsStuckInTrialsReportJob::dispatch($path);
                    break;
                case 'FacilityAddressImport':
                    $path = $request->file('report')->storeAs(
                        'archive/FacilityAddressImport',
                        $company->external_id.'__'.env('FACILITY_ADDRESS_REPORT').'__'.$exported_at.'.'.$request->report->extension(),
                        'reports'
                    );
                    ImportFacilityAddressReportJob::dispatch($path);
                    break;
                case 'PCC-UB-Claims-In-Edit-Submit':
                    $path = $request->file('report')->storeAs(
                        'archive/PCC_UB_Claims_In_Edit_Submit_Import',
                        $company->external_id.'__'.env('PCC_UB_CLAIMS_IN_EDIT_SUBMIT').'__'.$exported_at.'.'.$request->report->extension(),
                        'reports'
                    );
                    ImportPCCUBClaimsInEditSubmitReportJob::dispatch($path);
                    break;
                case 'PCC-UB-Claims-Not-Generated':
                    $path = $request->file('report')->storeAs(
                        'archive/PCC_UB_Claims_Not_Generated_Import',
                        $company->external_id.'__'.env('PCC_UB_CLAIMS_NOT_GENERATED').'__'.$exported_at.'.'.$request->report->extension(),
                        'reports'
                    );
                    ImportPCCUBClaimsNotGeneratedReportJob::dispatch($path);
                    break;
                case 'ARAging24Report':
                    $path = $request->file('report')->storeAs(
                        'archive/ARAging24ReportImport',
                        $company->external_id.'__'.env('AR_AGING_24_REPORT').'__'.$exported_at.'.'.$request->report->extension(),
                        'reports'
                    );
                    ImportARAging24ReportJob::dispatch($path);
                    break;
                case 'ResidentListReport':
                    $path = $request->file('report')->storeAs(
                        'archive/ResidentListReportImport',
                        $company->external_id.'__'.env('RESIDENT_LIST_REPORT').'__'.$exported_at.'.'.$request->report->extension(),
                        'reports'
                    );
                    ImportResidentListReportJob::dispatch($path);
                    break;
                case 'CentralReachReceivablesWithBucketsByDateOfService':
                    $path = $request->file('report')->storeAs(
                        'archive/CentralReachReceivablesWithBucketsByDateOfServiceImport',
                        $company->external_id.'__CentralReachReceivablesWithBucketsByDateOfService__'.$exported_at.'.'.$request->report->extension(),
                        'reports'
                    );
                    ImportCentralReachReceivablesWithBucketsByDateOfServiceJob::dispatch($path);
                    break;
                case 'EmrNotes':
                    $path = $request->file('report')->storeAs(
                        'archive/EmrNotesImport',
                        $company->external_id.'__EmrNotes__'.$exported_at.'.'.$request->report->extension(),
                        'reports'
                    );
                    ImportEmrNotesReportJob::dispatch($path);
                    break;
            }
            return response()->json(['message' => __('success.import_done')],200);
        } catch (Exception $e) {
            throw $e;
            return response()->json(['message' => $e->getMessage()], $e->getCode()?:402);
        }
    }
//
//    /**
//     * Display the specified resource.
//     *
//     * @param  int  $id
//     * @return \Illuminate\Http\Response
//     */
//    public function show($id)
//    {
//        //
//    }
//
//    /**
//     * Update the specified resource in storage.
//     *
//     * @param  \Illuminate\Http\Request  $request
//     * @param  int  $id
//     * @return \Illuminate\Http\Response
//     */
//    public function update(Request $request, $id)
//    {
//        //
//    }
//
//    /**
//     * Remove the specified resource from storage.
//     *
//     * @param  int  $id
//     * @return \Illuminate\Http\Response
//     */
//    public function destroy($id)
//    {
//        //
//    }
}
