<?php

namespace App\ARP\Import\Services\Imports;

use App\ARP\ColorLabelLog\ColorLabelLogService;
use App\Models\Balance;
use App\Models\BucketDetail;
use App\Models\Import;
use App\Models\Report;
use App\Models\Company;
use App\Models\User;

use App\ARP\Import\Repositories\ImportRepository;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use App\Jobs\Import\CompanyReportsImportJob;
use App\Models\ColorLabelChangeLog;
//use Auth;
use Exception;
use Carbon\Carbon;
use DB;
use function Clue\StreamFilter\fun;

abstract class AbstractImport
{
    /**
     * @var ImportRepository
     */
    private $importRepository;
    private $workflowBucketRepository;
    private $skipCompaniesIds = [];

    /**
     * ImportUserService constructor.
     *
     * @param ImportRepository $importRepository
     */
    public function __construct(ImportRepository $importRepository)
    {
        $this->importRepository = $importRepository;
    }

    /**
     * @param $file
     * @param $isManualImport
     * @return mixed
     */
    abstract protected function importFile($file, $isManualImport);

    /**
     * @param $reportCode
     * @param string $path
     */
    public function importFiles($reportCode, $path = '', $runSync = false)
    {
        $this->getListCompaniesForSkipImportReport($reportCode);
        $path ? $this->manualImport($reportCode, $path) : $this->automaticImport($reportCode, $runSync);
    }

    /**
     * @param $importId
     * @param bool $isManualImport
     * @return mixed
     * @throws Exception
     */
    public static function moveFile($importId, bool $isManualImport, array $disabledFacilities = [])
    {
        $import = Import::find($importId);
        $folderName = Report::firstWhere('report_name', $import->name)->archive_folder_name;

        if ($import->state) {
            if (!$isManualImport || $import->name == env('OPTIMA_THERAPY_REPORT')) {
                rename(
                    base_path($import->file_name),
                    base_path(
                        str_replace(
                            env('REPORT_FOLDER'),
                            env('REPORT_FOLDER') . '/archive/' . $folderName, $import->file_name
                        )
                    ));
            }
        } else {
            if (!$isManualImport) {
                self::renameFile($import->file_name, "require_checking");
            } else {
                rename(
                    base_path($import->file_name),
                    base_path(
                        str_replace(
                            env('REPORT_FOLDER') . '/archive/' . $folderName . '/',
                            env('REPORT_FOLDER') . "/require_checking_",
                            $import->file_name
                        )
                    )
                );
            }

            if (null == $import->error) {
                $import->update(['error' => __('exception.file_invalid')]);
            }
            CompanyReportsImportJob::revertDisabledFacilities($disabledFacilities, $import);
            throw new Exception(__('exception.file_invalid'), '404');
        }
        return $importId;
    }

    /**
     * @param $filePath
     * @param $partFileName
     */
    public static function renameFile($filePath, $partFileName)
    {
        rename(
            base_path($filePath),
            base_path(
                str_replace(env('REPORT_FOLDER') . '/', env('REPORT_FOLDER') . '/' . $partFileName . '_', $filePath)
            ));

    }

    /**
     * @param $filePath
     * @param $partFileName
     *
     * AW-2383 - this is a temporary solution to "already imported" files problem, TBDel later
     */
    public static function renameFileAlreadyImported($filePath, $partFileName)
    {
        rename(
            base_path($filePath),
            base_path(
                str_replace(env('REPORT_FOLDER') . '/', env('REPORT_FOLDER') . '/already_imported/' . $partFileName . '_', $filePath)
            ));

    }

    /**
     * @param $importId
     * @return bool
     */
    public static function updateImportStartTime($importId)
    {
        $import = Import::find($importId);
        if ($import && $import->state === Import::STATE_START_IMPORT && is_null($import->error)) {
            $import->created_at = Carbon::now();
            $import->save(['timestamps' => false]);
            return true;
        }
        return false;
    }

    public static function authSystem()
    {
        $systemUser = User::where('first_name', 'System')->where('email', Null)->where('phone', Null)->get()->first();
        Auth::loginUsingId($systemUser->id);
    }

    /**
     * @param $importClass
     * @param $file
     * @param bool $isManualImport
     * @throws Exception
     */
    protected function import($importClass, $file, bool $isManualImport = false)
    {
        if ($this->isFileWithPartOfNameImported($file, $isManualImport)) return;
        $import = Import::firstOrCreate(array_intersect_key($file, array_flip(['name', 'company_id', 'file_name', 'exported_at'])));
        if ($isManualImport) {
            DB::beginTransaction();
            Excel::import(new $importClass($file['report']->id, $import->id), base_path($file['file_name']));
            $import = Import::find($import->id);
            if ($import->error) {
                DB::rollBack();
                $import->save();
            } else {
                DB::commit();
                // AW-2474 - Shifter detection threshold set at 95%
                if (($import->non_zero_rows > 0) && ((($import->row_shift / $import->non_zero_rows) * 100) >= 95)) {
                    $import->update(['color_shift' => 1]);
                    $company = Company::find($import->company_id);
                    Artisan::call('offset:BalanceBucketsCompany', ['company_external_id' => $company->external_id]);
                    Log::info("color shift {$import->company_id}");
                }
                $import->save();
                // update import table with balance row updated / inserted and color shift status is true or false
                self::updateBucketDetailsColor($import->company_id);
            }

            self::moveFile($import->id, $isManualImport);
        } else {
            dispatch(new CompanyReportsImportJob($importClass, $file['report']->id, $import->id, $file['file_name'], $file['approved']))
                ->onConnection('database')->onQueue('company' . $import->company_id);
        }
    }

    /**
     * @param int $companyId
     * @return void
     */
    public static function updateBucketDetailsColor(int $companyId): void
    {
        $bucketDetails = BucketDetail::whereHas('balance', function ($balanceQuery) use ($companyId) {
            $balanceQuery->where('company_id', '=', $companyId);
        })
            ->whereHas('balance.facility', function ($facilityQuery) {
                $facilityQuery->where('enabled', '=', 1);
            })
            ->whereNotNull('color')
            ->get();

        $company = Company::where('id', $companyId)->first();
        $settings = $company->settings()->whereIn('code', [8, 9])->get();

        $bucketDetails->each(function ($bucketDetail) use ($companyId, $settings, $company) {
            $balance = $bucketDetail->balance;
            $zeroOrCredit = $settings->where('code', 8)->where('state', 1)->first();
            $sharpZero = $settings->where('code', 9)->where('state', 1)->first();
            Log::info("System - Import - Remove color from {$bucketDetail->bucket_name_current} at {$company->name} ({$company->external_id})", ['balance_id' => $balance->id, 'bucket' => $bucketDetail->bucket_name_current]);
            if ($zeroOrCredit) {
                if ($balance->{$bucketDetail->bucket_name_current} <= 0) {
                    $old_color = $bucketDetail->color;
                    $bucketDetail->update(['color' => null]);
                    // this part was added for https://arproactive.atlassian.net/browse/AW-1633
                    if ($old_color) {
                        self::addBucketColorChangeNote($balance, $bucketDetail, $companyId, $old_color);
                    }
                }
            } elseif ($sharpZero) {
                if ($balance->{$bucketDetail->bucket_name_current} == 0) {
                    $old_color = $bucketDetail->color;
                    $bucketDetail->update(['color' => null]);
                    // this part was added for https://arproactive.atlassian.net/browse/AW-1633
                    if ($old_color) {
                        self::addBucketColorChangeNote($balance, $bucketDetail, $companyId, $old_color);
                    }
                }
            }


        });
    }
    /**
     * This method was added for the ticket AW-1633: https://arproactive.atlassian.net/browse/AW-1633
     * This method put a color change log that this color has been change to white or null because the bucket was paid
     * @param Balance $balance
     * @param BucketDetail $bucketDetail
     * @param string $old_color
     * @return void
     */
    protected static function addBucketColorChangeNote(Balance $balance, BucketDetail $bucketDetail, $companyId, string $old_color)
    {
        $systemUser = User::where('first_name', 'System')->where('email', Null)->where('phone', Null)->get()->first();
        $colorLabelLogService = new ColorLabelLogService();
        $old_color = $colorLabelLogService->getColorLabel($old_color, $companyId);
        $additionalData = $colorLabelLogService->getAdditionalData($bucketDetail);
        $additionalData['bucket_balance'] = $balance->{$bucketDetail->bucket_name_current};
        $balance->colorLogs()->create([
            'company_id' => $companyId,
            'labeled_at' => now(),
            'log_type' => ColorLabelChangeLog::TYPE_COLOR_CHANGED,
            'description' => "Bucket color changed from ['{$old_color->label}','{$old_color->hex_color}'] to ['No Color','#ffffff'] because the Bucket was Paid",
            'additional_data' => json_encode($additionalData),
            'user_id' => $systemUser->id
        ]);
    }

    /**
     * @param $reports
     * @return array
     */
    protected function filterListFilesForImport($reports)
    {
        $reportNames = $reports->pluck('report_name')->unique()->toArray();
        $filesForImport = [];

        $filesList = array_diff(scandir(env('REPORT_FOLDER')), array('.', '..', 'archive'));

        foreach ($filesList as $name) {
            $nameArr = explode('__', $name);
            if (count($nameArr) > 2 && in_array($nameArr[1], $reportNames)) {

                // Check if the file is approved
                $isApproved = false;
                if (count($nameArr) > 3 && str_contains($nameArr[3],'approved')) {
                    $isApproved = true;
                }

                // Get the file extension
                $extension = pathinfo($name, PATHINFO_EXTENSION);

                $date = explode('_', str_replace('.' . $extension, '', $nameArr[2]));

                $fileExportDate = Carbon::parse($date[0])->toDateString() . ' ' . Carbon::parse($date[1])->toTimeString();

                $company = $this->getCompany($nameArr[0]);
                !$company ?: $report = $company->reports()->where(['report_name' => $nameArr[1]])->first();

                if ($company && $report && !in_array($company->id, $this->skipCompaniesIds)) {
                    if (substr(decoct(fileperms(env('REPORT_FOLDER') . '/' . $name)), -2, 1) >= 6) {
                        $filesForImport[] = $this->generateFileInfo($report, $name, $fileExportDate, true, $isApproved);
                    }
                    $this->skipCompaniesIds[] = $report->pivot->company_id;
                }
            }
        }
        return $filesForImport;
    }

    /**
     * @param $report
     * @param $name
     * @param $fileExportDate
     * @param bool $isManualImport
     * @return array
     */
    protected function generateFileInfo($report, $name, $fileExportDate, $isManualImport = false, $isApproved = false)
    {
        return [
            'name' => $report->report_name,
            'company_id' => $report->pivot->company_id,
            'file_name' => env('REPORT_FOLDER') . '/' . $name,
            'exported_at' => Carbon::parse($fileExportDate)->toDateTimeString(),
            'report' => $report,
            'approved' => $isApproved,
        ];
    }

    /**
     * @param $externalId
     * @return |null
     */
    protected function getCompany($externalId)
    {
        $company = Company::firstWhere('external_id', $externalId);
        return $company;
    }

    /**
     * @param $file
     * @param $isManualImport
     * @return bool
     */
    protected function isFileWithPartOfNameImported($file, $isManualImport)
    {
        $partOfFileName = false;
        $addPartToName = '';

        switch ($file['report']->code) {
            case 1://AR Aging
            case 4://Optima Therapy
            case 5 ://Payer Setup Information
            case 9 ://Appointment Analysis
            case 11 ://Eligibility Transaction History
            case 12 ://AR Aging Klein
            case 8 ://AR by Payer and Payer Category
            case 13 ://AR Aging Healthpac
            case 14 ://CentralReach Receivable
            case 15 ://CentralReach Contacts
                $addPartToName = "already_imported";
                $partOfFileName = $file['file_name'];
                break;
            case 2 ://Action Summary
            case 6 ://Resident Insurance Setup
            case 3 ://Detailed Census
            case 7 ://Detailed Census New
            case 10 ://Facility Address
                $addPartToName = "already_imported_data";
                $fileNameArray = explode('__', $file['file_name']);
                $arrayWithData = count($fileNameArray) == 3 ? explode('_', $fileNameArray[2]) : [];
                $partOfFileName = count($arrayWithData) == 2 ? $arrayWithData[0] : false;
                break;
        }

        $import = Import::where(['name' => $file['name'], 'company_id' => $file['company_id'], 'state' => Import::STATE_FINISH_IMPORT])
            ->where('file_name', 'LIKE', "%$partOfFileName%")->get();

        if ($partOfFileName && $import->isNotEmpty()) {
            self::renameFileAlreadyImported($file['file_name'], $addPartToName);
            return true;
        }

        return false;
    }

    private function getListCompaniesForSkipImportReport($reportCode)
    {

        $imports = $this->importRepository->getLastImportByCompanies($reportCode);
        $this->skipCompaniesIds = Import::whereIn('id', $imports->pluck('id'))
            ->where('state', Import::STATE_START_IMPORT)
            ->whereNull('error')->pluck('company_id')->toArray();
    }

    /**
     * @param $reportCode
     * @param $path
     */
    private function manualImport($reportCode, $path)
    {
        $report = Auth::user()->company->reports()->where(['code' => $reportCode])->first();
        if ($report) {
            $file = $this->generateFileInfo($report, $path, Carbon::now()->toDateTimeString(), true);
            $this->importFile($file, true);
        } else {
            abort(400, __('validation.cant_import_report_type'));
        }

    }

    /**
     * @param $reportCode
     */
    private function automaticImport($reportCode, $runSync = false)
    {
        $reports = Report::where('code', $reportCode)->get();
        $filesForImport = $this->filterListFilesForImport($reports);
        !$runSync ?: self::authSystem();
        foreach ($filesForImport as $file) {
            $this->importFile($file, $runSync);
        }
    }
}
