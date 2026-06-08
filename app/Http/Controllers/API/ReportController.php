<?php

namespace App\Http\Controllers\API;

use Gate;

use App\Http\Controllers\Controller;

use App\ARP\Report\Services\ReportService;
use App\ARP\Workflow\Services\WorkflowService;
use App\Jobs\Export\ExportReportJob;

use App\Http\Requests\Report\ReportRequest;
use App\Http\Requests\Report\ReportIndexRequest;
use App\Http\Requests\Report\ReportARAgingRequest as DownloadMicroserviceRequest;
use App\Http\Requests\Report\ReportTasksCompletedByPeriodRequest;
use App\Http\Resources\Report\Reports as ReportsResource;
use App\Traits\TableFilters;
use DownloadArAging\DownloadArAgingServiceClient;
use DownloadArAging\Request as GRPCRequest;
use Grpc\ChannelCredentials;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;


/**
 * Class ReportController
 *
 * @group Reports management
 *
 * @package App\Http\Controllers\API
 */
class ReportController extends Controller
{
    /**
     * @var ReportService
     */
    protected $reportService;

    /**
     * ReportController constructor.
     * @param ReportService $reportService
     */
    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    /**
     * Display a listing of the resource.
     *
     * @urlParam attached_to The data for filter development rules by name of resource with which they related. Available values: Resident, Balance. Default none.
     *
     * @response {
     * "data": [{
     *      "id": 5,
     *      "name": "AR Aging",
     *      "site": "PointClickCare.com",
     *      "attached_to": [
     *           "Resident", "Balance"
     *      ]
     * },
     * {
     *      "id": 6,
     *      "name": "Enterprise Action Summary",
     *      "site": "",
     *      "attached_to": [
     *           "Resident"
     *      ]
     * }
     *]}
     *
     * @param ReportIndexRequest $request
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index(ReportIndexRequest $request)
    {
        $response = Gate::inspect('viewAny', 'App\Report');
        if ($response->allowed()) {
            return ReportsResource::collection($this->reportService->getReports($request->all()));
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }

    /**
     * AR Aging Report
     *
     * @urlParam resident The data for filter by resident: first name, last name, resident id
     * @urlParam discharged_date The data for filter by resident discharged date in format Y-m-d
     * @urlParam payers The array with payer ids for filter by payer id
     * @urlParam payer_types The array of payer type ids for filter by payer type
     * @urlParam workflow The data for filter by workflow display name
     * @urlParam resident_id The data for filter by resident id
     * @urlParam facilities The array of facilities id for filter balances by facilities
     * @urlParam search The data for search by : facility name, resident first name, resident last name, resident id, payer description, workflow name
     * @urlParam discharged_date_type The data for filter balances by residents with/without discharged date. Available values: with_date,without_date. Default filter is absent
     * @urlParam order_by The array for order by columns. Array consist sub arrays with keys: column, order. Available column values: total,current,bucket_30,bucket_60,bucket_90,bucket_120,bucket_150,bucket_180,bucket_210,bucket_240,bucket_270,bucket_300,bucket_330,bucket_360. Available order values: asc,desc. Example: &order_by[0][column]=total&order_by[0][order]=desc
     * @urlParam buckets_colors The array for order by columns. Array consist sub arrays with keys: bucket_name, colors. Available bucket_name values: current,bucket_30,bucket_60,bucket_90,bucket_120,bucket_150,bucket_180,bucket_210,bucket_240,bucket_270,bucket_300,bucket_330,bucket_360. The colors is an array with colors. Example: &buckets_colors[0][bucket_name]=bucket_30&buckets_colors[0][colors][0]=%236aa8e7
     * @urlParam file_extension The string of extension with which need to download the file. Default extension `csv`. Available extensions: xlsx, csv
     *
     * @response "AR Aging - 10-23-2020 05-10-18.xlsx"
     *
     * @return mixed
     */
    public function getARAging(DownloadMicroserviceRequest $request)
    {
        try {
            $client = $this->createGrpcClient();
        } catch (\Exception $e) {
            Log::error("Failed to create gRPC client ". $e->getMessage());
            return response()->json(['error' => 'Failed to create gRPC client: ' . $e->getMessage()], 500);
        }

        $fileExtension = $request->get('file_extension', 'csv');

        $user = \Auth::user();
        $filters = json_encode([
            ...$request->all(),
            'timezone' => $request->header('Timezone', config('app.timezone'))
        ]);
        $companyId = $user->company_id;
        $userId = $user->id;

        $grpcRequest = new GRPCRequest();
        $grpcRequest->setFilters($filters);
        $grpcRequest->setCompanyId($companyId);
        $grpcRequest->setUserId($userId);
        $grpcRequest->setFileType($fileExtension);
        $grpcRequest->setRequestName('ARAGING');

        list($response, $status) = $client->SendMessage($grpcRequest)->wait();

        if ($status->code === \Grpc\STATUS_OK) {
            $filename = $response->getFilename();
            $csvData = $response->getFile();

            if (!$csvData) {
                return response()->json(['error' => 'Received empty response from gRPC service'], 500);
            }

            $contentType = $fileExtension === 'xlsx'
                ? 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
                : 'text/csv';

            return response($csvData, 200, [
                'Content-Type' => $contentType,
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ]);
        } else {
            switch($status->code) {
                case \Grpc\STATUS_PERMISSION_DENIED:
                    return response()->json([
                        'error' => 'gRPC call failed with status: ' . $status->code . '. You do not have permission to access this resource',
                        'details' => $status->details
                    ], 403);
                case \Grpc\STATUS_UNAVAILABLE:
                    return response()->json([
                        'error' => 'gRPC call failed with status: ' . $status->code . '. Resource not found, or Unable to connect to the gRPC service',
                        'details' => $status->details
                    ], 404);
                default:
                    return response()->json([
                        'error' => 'gRPC call failed with status: ' . $status->code,
                        'details' => $status->details
                    ], 500);
                }
        }
    }

    private function createGrpcClient()
    {
        $host = config('grpc.host');
        $port = config('grpc.port');

        return new DownloadArAgingServiceClient("$host:$port", [
            'credentials' => ChannelCredentials::createInsecure(),  // Change this for production use
            'grpc.max_receive_message_length' => 100 * 1024 * 1024,
            'grpc.max_send_message_length' => 100 * 1024 * 1024,
        ]);
    }


    /**
     * Count tasks by Users
     *
     * @urlParam statuses The array of statuses code. Default count tasks with statuses: Done (2)
     * @urlParam facilities The array of facilities id for filter tasks by facilities
     * @urlParam roles The array of roles name for filter tasks by owner role. Default: staff and admin
     * @urlParam period The string with name of period. Available values: week, month. Default value: week
     * @urlParam file_extension The string of extension with which need to download the file. Default extension `csv`. Available extensions: xlsx, csv
     *
     * @response "Completed Tasks - 10-23-2020 05-10-18.xlsx"
     *
     * @param ReportTasksCompletedByPeriodRequest $request
     * @return mixed
     */
    public function countTasksByUsers(ReportTasksCompletedByPeriodRequest $request)
    {
        $job = new ExportReportJob($request->except('page'), 'Completed_Tasks');
        $this->dispatch($job);
        $user = auth()->user();
        Log::info("Dashboard - Report Download - Complete Tasks per {$request->period} Summery at  {$user->company?->name} ({$user->company?->external_id}) by {$user->email}");
        return $job->getResponse();
    }

    /**
     * AR per Incomplete Task Report
     *
     * @urlParam facilities The array of facilities id for filter workflows with balances by facilities
     * @urlParam file_extension The string of extension with which need to download the file. Default extension `csv`. Available extensions: xlsx, csv
     *
     * @response "AR per Incomplete Task - 06-20-2020 16-20-21.csv"
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function getARPerIncompleteTask(ReportRequest $request)
    {
        $job = new ExportReportJob($request->all(), 'AR_per_Incomplete_Task', $request);
        $this->dispatch($job);
        $user = auth()->user();
        Log::info("Dashboard - Report Download - AR per Incomplete Task at  {$user->company?->name} ({$user->company?->external_id}) by {$user->email}");
        return $job->getResponse();
    }

    /**
     * AR per Incomplete Task detailed Report
     *
     * @urlParam facilities The array of facilities id for filter workflows with balances by facilities
     * @urlParam file_extension The string of extension with which need to download the file. Default extension `csv`. Available extensions: xlsx, csv
     *
     * @response "AR per Incomplete Task detailed - 06-20-2020 16-20-21.csv"
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function getDetailedARPerIncompleteTask(ReportRequest $request)
    {
        $job = new ExportReportJob($request->all(), 'AR_per_Incomplete_Task_Detailed');
        $this->dispatch($job);
        return $job->getResponse();
    }


    /**
     * AR per Incomplete Workflow Report
     *
     * @urlParam facilities The array of facilities id for filter workflows with balances by facilities
     * @urlParam file_extension The string of extension with which need to download the file. Default extension `csv`. Available extensions: xlsx, csv
     *
     * @response "AR per Incomplete Workflow - 06-20-2020 16-20-21.csv"
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function getARPerIncompleteWorkflow(ReportRequest $request)
    {
        $job = new ExportReportJob($request->all(), 'AR_per_Incomplete_Workflow');
        $this->dispatch($job);
        $user = auth()->user();
        Log::info("Dashboard - Report Download - AR per Incomplete Workflow at {$user->company?->name} ({$user->company?->external_id}) by {$user->email}");
        return $job->getResponse();
    }

    /**
     * AR per Incomplete Workflow detailed Report
     *
     * @urlParam facilities The array of facilities id for filter workflows with balances by facilities
     * @urlParam file_extension The string of extension with which need to download the file. Default extension `csv`. Available extensions: xlsx, csv
     *
     * @response "AR per Incomplete Workflow detailed - 06-20-2020 16-20-21.csv"
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function getDetailedARPerIncompleteWorkflow(ReportRequest $request)
    {
        $job = new ExportReportJob($request->all(), 'AR_per_Incomplete_Workflow_Detailed');
        $this->dispatch($job);
        return $job->getResponse();
    }


    /**
     * AR (Incomplete Workflow) per Facility Report
     *
     * @urlParam facilities The array of facilities id for filter workflows with balances by facilities
     * @urlParam file_extension The string of extension with which need to download the file. Default extension `csv`. Available extensions: xlsx, csv
     *
     * @response "AR Incomplete Workflow per Facility - 06-20-2020 16-20-21.csv"
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function getARIncompleteWorkflowPerFacility(ReportRequest $request)
    {
        $job = new ExportReportJob($request->all(), 'AR_Incomplete_Workflow_Per_Facility');
        $this->dispatch($job);
        $user = auth()->user();
        Log::info("Dashboard - Report Download - AR (incomplete Workflow) per Facility at {$user->company?->name} ({$user->company?->external_id}) by {$user->email}");
        return $job->getResponse();
    }

    /**
     * AR (Incomplete Workflow) per Facility detailed Report
     *
     * @urlParam facilities The array of facilities id for filter workflows with balances by facilities
     * @urlParam file_extension The string of extension with which need to download the file. Default extension `csv`. Available extensions: xlsx, csv
     *
     * @response "AR Incomplete Workflow per Facility detailed - 06-20-2020 16-20-21.csv"
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function getDetailedARIncompleteWorkflowPerFacility(ReportRequest $request)
    {
        $job = new ExportReportJob($request->all(), 'AR_Incomplete_Workflow_Per_Facility_Detailed');
        $this->dispatch($job);
        return $job->getResponse();
    }


    /**
     * AR Buckets per Incomplete Workflow Report
     *
     * @urlParam facilities The array of facilities id for filter workflows with balances by facilities
     * @urlParam file_extension The string of extension with which need to download the file. Default extension `csv`. Available extensions: xlsx, csv
     *
     * @response "AR Buckets per Incomplete Workflow - 06-20-2020 16-20-21.csv"
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function getARBucketsPerIncompleteWorkflow(ReportRequest $request)
    {
        $job = new ExportReportJob($request->all(), 'AR_Buckets_per_Incomplete_Workflow');
        $this->dispatch($job);
        $user = auth()->user();
        Log::info("Dashboard - Report Download - AR Buckets per Incomplete Workflow at {$user->company?->name} ({$user->company?->external_id}) by {$user->email}");
        return $job->getResponse();
    }

    /**
     * AR Buckets per Incomplete Workflow detailed Report
     *
     * @urlParam facilities The array of facilities id for filter workflows with balances by facilities
     * @urlParam file_extension The string of extension with which need to download the file. Default extension `csv`. Available extensions: xlsx, csv
     *
     * @response "AR Buckets per Incomplete Workflow detailed - 06-20-2020 16-20-21.csv"
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function getDetailedARBucketsPerIncompleteWorkflow(ReportRequest $request)
    {
        $job = new ExportReportJob($request->all(), 'AR_Buckets_per_Incomplete_Workflow_Detailed');
        $this->dispatch($job);
        return $job->getResponse();
    }


    /**
     * AR Incomplete Tasks per Staff Report
     *
     * @urlParam facilities The array of facilities id for filter workflows with balances by facilities
     * @urlParam file_extension The string of extension with which need to download the file. Default extension `csv`. Available extensions: xlsx, csv
     *
     * @response "AR Incomplete Tasks per Staff - 06-20-2020 16-20-21.csv"
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function getARIncompleteTasksPerStaff(ReportRequest $request)
    {
        $job = new ExportReportJob($request->all(), 'AR_Incomplete_Tasks_per_Staff');
        $this->dispatch($job);
        $user = auth()->user();
        Log::info("Dashboard - Report Download - AR Incomplete Tasks per Staff at {$user->company?->name} ({$user->company?->external_id}) by {$user->email}");
        return $job->getResponse();
    }

    /**
     * AR Incomplete Tasks per Staff detailed Report
     *
     * @urlParam facilities The array of facilities id for filter workflows with balances by facilities
     * @urlParam file_extension The string of extension with which need to download the file. Default extension `csv`. Available extensions: xlsx, csv
     *
     * @response "AR Incomplete Tasks per Staff detailed - 06-20-2020 16-20-21.csv"
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function getDetailedARIncompleteTasksPerStaff(ReportRequest $request)
    {
        $job = new ExportReportJob($request->all(), 'AR_Incomplete_Tasks_per_Staff_Detailed');
        $this->dispatch($job);
        return $job->getResponse();
    }


    /**
     * AR per Facility Report
     *
     * @urlParam facilities The array of facilities id for filter workflows with balances by facilities
     * @urlParam file_extension The string of extension with which need to download the file. Default extension `csv`. Available extensions: xlsx, csv
     *
     * @response "AR per Facility - 06-20-2020 16-20-21.csv"
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function getARPerFacility(ReportRequest $request)
    {
        $job = new ExportReportJob($request->all(), 'AR_per_Facility');
        $this->dispatch($job);
        $user = auth()->user();
        Log::info("Dashboard - Report Download - AR per Facility at {$user->company?->name} ({$user->company?->external_id}) by {$user->email}");
        return $job->getResponse();
    }

    /**
     * AR per Facility detailed Report
     *
     * @urlParam facilities The array of facilities id for filter workflows with balances by facilities
     * @urlParam file_extension The string of extension with which need to download the file. Default extension `csv`. Available extensions: xlsx, csv
     *
     * @response "AR per Facility detailed - 06-20-2020 16-20-21.csv"
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function getDetailedARPerFacility(ReportRequest $request)
    {
        $job = new ExportReportJob($request->all(), 'AR_per_Facility_Detailed');
        $this->dispatch($job);
        return $job->getResponse();
    }


    /**
     * AR per Payer Report
     *
     * @urlParam facilities The array of facilities id for filter workflows with balances by facilities
     * @urlParam file_extension The string of extension with which need to download the file. Default extension `csv`. Available extensions: xlsx, csv
     *
     * @response "AR per Payer - 06-20-2020 16-20-21.csv"
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function getARPerPayer(ReportRequest $request)
    {
        $job = new ExportReportJob($request->all(), 'AR_per_Payer');
        $this->dispatch($job);
        $user = auth()->user();
        Log::info("Dashboard - Report Download - AR per Payer at {$user->company?->name} ({$user->company?->external_id}) by {$user->email}");
        return $job->getResponse();
    }

    /**
     * AR per Payer detailed Report
     *
     * @urlParam facilities The array of facilities id for filter workflows with balances by facilities
     * @urlParam file_extension The string of extension with which need to download the file. Default extension `csv`. Available extensions: xlsx, csv
     *
     * @response "AR per Payer detailed - 06-20-2020 16-20-21.csv"
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function getDetailedARPerPayer(ReportRequest $request)
    {
        $job = new ExportReportJob($request->all(), 'AR_per_Payer_Detailed');
        $this->dispatch($job);
        return $job->getResponse();
    }

    /**
     * Company Positions detailed Report
     * @urlParam file_extension The string of extension with which need to download the file. Default extension `csv`. Available extensions: xlsx, csv
     *
     * @response "Company Positions - Eden Senior Care - 02-18-2021 09-02-28.csv"
     *
     * @param ReportRequest $request
     * @return mixed
     */
    public function getCompanyPositions(ReportRequest $request)
    {
        $job = new ExportReportJob($request->all(), 'Company_Positions');
        $this->dispatch($job);
        $user = auth()->user();
        Log::info("Users - Report Download - Company position download at {$user->company?->name} ({$user->company?->external_id}) by {$user->email}", ['request_payload' => $request->all()]);
        return $job->getResponse();
    }

    public function getWorkflows(DownloadMicroserviceRequest $request, WorkflowService $workflowService)
    {
        try {
            $client = $this->createGrpcClient();
        } catch (\Exception $e) {
            Log::error("Failed to create gRPC client ". $e->getMessage());
            return response()->json(['error' => 'Failed to create gRPC client: ' . $e->getMessage()], 500);
        }

        $fileExtension = $request->get('file_extension', 'csv');

        $user = auth()->user();

        $all_request = $request->all();
        $all_request["client_url"] = config('app.client_url');
        $filters = $all_request;

        if(Arr::has($filters, 'statuses') && $filters['statuses'] != ''){
            $filters['statuses'] = explode(',', $filters['statuses']);
        }

        $filters = $workflowService->processStatusesFilter($filters);

        if(Arr::has($filters, 'statuses') && $filters['statuses'] != '' && is_array($filters['statuses'])){
            $filters['statuses'] = implode(',', $filters['statuses']);
        }

        $filters = json_encode($filters);
        $companyId = $user->company_id;
        $userId = $user->id;

        $grpcRequest = new GRPCRequest();
        $grpcRequest->setFilters($filters);
        $grpcRequest->setCompanyId($companyId);
        $grpcRequest->setUserId($userId);
        $grpcRequest->setFileType($fileExtension);
        $grpcRequest->setRequestName('WORKFLOWS');

        list($response, $status) = $client->SendMessage($grpcRequest)->wait();

        if ($status->code === \Grpc\STATUS_OK) {
            $filename = $response->getFilename();
            $csvData = $response->getFile();

            if (!$csvData) {
                return response()->json(['error' => 'Received empty response from gRPC service'], 500);
            }

            $contentType = $fileExtension === 'xlsx'
            ? 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
            : 'text/csv';

            return response($csvData, 200, [
                'Content-Type' => $contentType,
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ]);
        } else {
            switch ($status->code) {
                case \Grpc\STATUS_PERMISSION_DENIED :
                    $response = [
                        'error' => 'gRPC call failed with status: ' . $status->code . '. You do not have permission to access this resource',
                        'details' => $status->details,
                    ];
                    Log::error($response['error'], $response);
                    return response()->json($response, 403);
                case \Grpc\STATUS_UNAVAILABLE :
                    $response = [
                        'error' => 'gRPC call failed with status: ' . $status->code . '. Resource not found, or Unable to connect to the gRPC service',
                        'details' => $status->details,
                    ];
                    Log::error($response['error'], $response);
                    return response()->json($response, 404);
                default:
                    $response = [
                        'error' => 'gRPC call failed with status: ' . $status->code,
                        'details' => $status->details,
                    ];
                    Log::error($response['error'], $response);
                    return response()->json($response, 500);
            }
        }

        $job = new ExportReportJob($request->all(), 'Workflows', $request);
        $this->dispatch($job);
        $user = auth()->user();
        Log::info("Workflows - Report Download - Workflows report downloaded at {$user->company?->name} ({$user->company?->external_id}) by {$user->email}", ['request_payload' => $request->all()]);
        return $job->getResponse();
    }

    public function getTaskInbox(DownloadMicroserviceRequest $request)
    {
        try {
            $client = $this->createGrpcClient();
        } catch (\Exception $e) {
            Log::error("Failed to create gRPC client ". $e->getMessage());
            return response()->json(['error' => 'Failed to create gRPC client: ' . $e->getMessage()], 500);
        }

        $fileExtension = $request->get('file_extension', 'csv');

        $user = \Auth::user();

        $all_request = $request->all();
        $all_request["client_url"] = config('app.client_url');

        $filters = json_encode($all_request);
        $companyId = $user->company_id;
        $userId = $user->id;

        $grpcRequest = new GRPCRequest();
        $grpcRequest->setFilters($filters);
        $grpcRequest->setCompanyId($companyId);
        $grpcRequest->setUserId($userId);
        $grpcRequest->setFileType($fileExtension);
        $grpcRequest->setRequestName('TASK_INBOX');

        list($response, $status) = $client->SendMessage($grpcRequest)->wait();

        if ($status->code === \Grpc\STATUS_OK) {
            $filename = $response->getFilename();
            $csvData = $response->getFile();

            if (!$csvData) {
                return response()->json(['error' => 'Received empty response from gRPC service'], 500);
            }

            $contentType = $fileExtension === 'xlsx'
            ? 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
            : 'text/csv';

            return response($csvData, 200, [
                'Content-Type' => $contentType,
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ]);
        } else {
            switch ($status->code) {
                case \Grpc\STATUS_PERMISSION_DENIED :
                    $response = [
                        'error' => 'gRPC call failed with status: ' . $status->code . '. You do not have permission to access this resource',
                        'details' => $status->details,
                    ];
                    Log::error($response['error'], $response);
                    return response()->json($response, 403);
                case \Grpc\STATUS_UNAVAILABLE :
                    $response = [
                        'error' => 'gRPC call failed with status: ' . $status->code . '. Resource not found, or Unable to connect to the gRPC service',
                        'details' => $status->details,
                    ];
                    Log::error($response['error'], $response);
                    return response()->json($response, 404);
                default:
                    $response = [
                        'error' => 'gRPC call failed with status: ' . $status->code,
                        'details' => $status->details,
                    ];
                    Log::error($response['error'], $response);
                    return response()->json($response, 500);
            }
        }

    }
    /*
     * @param ReportIndexRequest $request
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function workflowReports()
    {
        $response = Gate::inspect('viewAny', 'App\Report');
        if ($response->allowed()) {
            $reports = $this->reportService->getWorkflowReports();
            return response()->json(['data' => $reports]);
        } else {
            return response()->json(['message' => $response->message()], $response->code());
        }
    }

    public function getWorkflowsTemplates(DownloadMicroserviceRequest $request)
    {
        try {
            $client = $this->createGrpcClient();
        } catch (\Exception $e) {
            Log::error("Failed to create gRPC client ". $e->getMessage());
            return response()->json(['error' => 'Failed to create gRPC client: ' . $e->getMessage()], 500);
        }

        $fileExtension = $request->get('file_extension', 'csv');

        $user = auth()->user();
        $all_request = $request->all();
        $all_request["client_url"] = config('app.client_url');
        $filters = json_encode($all_request);
        $companyId = $user->company_id;
        $userId = $user->id;

        $grpcRequest = new GRPCRequest();
        $grpcRequest->setFilters($filters);
        $grpcRequest->setCompanyId($companyId);
        $grpcRequest->setUserId($userId);
        $grpcRequest->setFileType($fileExtension);
        $grpcRequest->setRequestName('WORKFLOWS_TEMPLATES');

        list($response, $status) = $client->SendMessage($grpcRequest)->wait();

        if ($status->code === \Grpc\STATUS_OK) {
            $filename = $response->getFilename();
            $fileData = $response->getFile();

            if (!$fileData) {
                return response()->json(['error' => 'Received empty response from gRPC service'], 500);
            }

            $contentType = $fileExtension === 'xlsx'
            ? 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
            : 'text/csv';

            return response($fileData, 200, [
                'Content-Type' => $contentType,
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ]);
        } else {
            switch ($status->code) {
                case \Grpc\STATUS_PERMISSION_DENIED :
                    $response = [
                        'error' => 'gRPC call failed with status: ' . $status->code . '. You do not have permission to access this resource',
                        'details' => $status->details,
                    ];
                    Log::error($response['error'], $response);
                    return response()->json($response, 403);
                case \Grpc\STATUS_UNAVAILABLE :
                    $response = [
                        'error' => 'gRPC call failed with status: ' . $status->code . '. Resource not found, or Unable to connect to the gRPC service',
                        'details' => $status->details,
                    ];
                    Log::error($response['error'], $response);
                    return response()->json($response, 404);
                default:
                    $response = [
                        'error' => 'gRPC call failed with status: ' . $status->code,
                        'details' => $status->details,
                    ];
                    Log::error($response['error'], $response);
                    return response()->json($response, 500);
            }
        }
    }
    /**
     * Completed Tasks by Staff
     * @urlParam file_extension The string of extension with which need to download the file. Default extension `csv`. Available extensions: xlsx, csv
     * @urlParam date_from Finished tasks date Y-m-d
     * @urlParam date_to Finished tasks date Y-m-d
     *
     * @response "Completed Tasks by Staff - Eden Senior Care - 02-18-2021 09-02-28.csv"
     *
     * @param ReportRequest $request
     * @return mixed
     */
    public function getCompletedTasksByStaff(ReportRequest $request)
    {
        $job = new ExportReportJob($request->all(), 'Completed_Tasks_by_Staff');
        $this->dispatch($job);
        $user = auth()->user();
        Log::info("Dashboard - Report Download - Completed tasks per week details at {$user->company?->name} ({$user->company?->external_id}) by {$user->email}");
        return $job->getResponse();
    }
}
