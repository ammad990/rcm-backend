<?php

namespace App\Jobs\Import;

use App\Imports\Helpers\RowShiftDetector;
use App\Mail\InformAdminsAboutMissingFacilitiesMail;
use App\Models\Import;
use App\Models\BucketDetail;
use App\Models\WorkflowBucket;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use App\ARP\Import\Services\Imports\AbstractImport;
use App\Notifications\SlackNotification;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class CompanyReportsImportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, RowShiftDetector;

//    public $timeout = 3600;
    public $tries = 3;

    public $importClass;
    public $reportId;
    public $importId;
    public $filePath;
    public $isApproved;

    /**
     * CompanyReportsImportJob constructor.
     * @param $importClass
     * @param $reportId
     * @param $importId
     * @param $filePath
     */
    public function __construct($importClass, $reportId, $importId, $filePath, $isApproved)
    {
        $this->importClass = $importClass;
        $this->reportId = $reportId;
        $this->importId = $importId;
        $this->filePath = $filePath;
        $this->isApproved = $isApproved;

    }

    /**
     * Execute the job.
     *
     * @return int
     * @throws Exception
     */
    public function handle()
    {
        if (AbstractImport::updateImportStartTime($this->importId)) {

            $importForMissingFacilities = Import::find($this->importId);
            AbstractImport::authSystem();
            $disabledFacilities = $this->disableMissingFacilitiesFromFileInDatabase($importForMissingFacilities, $this->filePath);
            DB::beginTransaction();
            Excel::import(new $this->importClass($this->reportId, $this->importId), base_path($this->filePath));
            $import = Import::find($this->importId);
            // if wrong shift or left shift
            if (!$this->isLeftShift($import) || $this->isApproved) {
                DB::commit();
                AbstractImport::moveFile($this->importId, false, $disabledFacilities);
                if ($import->non_zero_rows != 0 && (($this->isRightShift($import) && $this->notShiftedInFifteenDays($import) && $this->colorShiftAllowDate()) || $this->isApproved)) {
                    try {
                        Artisan::call('offset:BalanceBucketsCompany', ['company_external_id' => $import->company->external_id]);
                        // it will remove the color from zero balance and\or bucket has credit amount
                        AbstractImport::updateBucketDetailsColor($import->company_id);
                        $import->update(['color_shift' => 1]);
                        Log::info("color shift {$import->company->id}");
                        /**
                            * This will update workflow bucket dates in Workflow Bucket table
                            * When there is any row shifting with workflows then its worklfow date should be updated.
                            * This will update all worklfow dates for this company
                        */
                        sleep(5);
                        Artisan::call('update:WorkflowBucketDates --param='.$import->company->id);

                    } catch (Exception $e) {
                        $import->update([
                            'state' => 0,
                            'error' => 'Color shift detected but got error on color shift, please check manually before unstack the file'
                        ]);
                        self::revertDisabledFacilities($disabledFacilities, $import);
                        Log::info("Color not shift {$import->company->id} | {$e->getMessage()}");
                        Log::channel('slack')->critical("Color not shift {$import->company->id} | {$e->getMessage()}");
                        throw $e;
                    }
                } else {
                    // it will remove the color from zero balance and\or bucket has credit amount
                    if (in_array($import->name, ['ARAgingReport', 'ARAgingKlein', 'ARAging24Report', 'CentralReachReceivablesWithBucketsByDateOfService'])) {
                        AbstractImport::updateBucketDetailsColor($import->company_id);
                    }
                }
            } else {
                DB::rollBack();
                DB::table('imports')->where('id', $this->importId)->update([
                    'row_shift' => $import->row_shift,
                    'non_zero_rows' => $import->non_zero_rows,
                    'left_shift' => $import->left_shift,
                    'rows' => $import->rows,
                    'error' => 'Left shift detected'
                ]);
                AbstractImport::renameFile($this->filePath, 'left_shift');
                self::revertDisabledFacilities($disabledFacilities, $import);
            }
            sleep(5);
            /**
            * This will update workflow bucket table with updated balance values
            * This will update Bucket details table with updated balance values
            * ALso it will check and delete any bucket worklow having 0 balance
            */
            app('App\ARP\Workflow\Repositories\WorkflowBucketRepository')->getBalanceWithCompany($import->company_id, WorkflowBucket::class);
            app('App\ARP\Workflow\Repositories\WorkflowBucketRepository')->getBalanceWithCompany($import->company_id, BucketDetail::class);

            /*
            This sleep delay was added after switching DB to cluster.
            Write replica needs some seconds or milliseconds to sync with read replica
            AW-2312
            */
            sleep(5);
            Log::info("Import - {$import->name} imported successfully at {$import->company?->name} ({$import->company?->external_id})");
            if (filled($disabledFacilities)){
                $this->sendNotificationForDisabledFacilities($import, $disabledFacilities);
            }else{
                Log::info("No facilities disabled for company {$import->company->name}");
            }

        }
        return 1;
    }

    protected function sendNotificationForDisabledFacilities($import, $disabledFacilities): void
    {
        $fileName = basename($import->file_name);
        $filePath = "reports/archive/{$import->name}Import/{$fileName}";
        $company = $import->company;
        $importName = $import->name;
              if (empty($disabledFacilities)) {
            return;
        }

        $fileUrl = null;

        try {
            Storage::disk('s3')->put($filePath, file_get_contents(base_path($filePath)));
            $fileUrl = Storage::disk('s3')->url($filePath);
        } catch (\Exception $e) {
            Log::error("Failed to upload CSV to S3: " . $e->getMessage());
        }

        // Get company admins
        $adminEmails = $this->getAdminEmails($company);
        if (empty($adminEmails)) {
            Log::info("No admins found for company {$company->name} to notify about disabled facilities");
            return;
        }

        /** @var Collection $facilities */
        $facilities = $company->facilities()->whereIn('code', $disabledFacilities)->get();

        if ($facilities->isEmpty()){
            Log::info("No facilities found to notify about being disabled for company {$company->name}");
            return;
        }

        $facilityNames = $facilities->map(function($facility) {
            return $facility->name . ' (ID: ' . $facility->code . ')';
        })->toArray();

        $facilityPlural = count($facilityNames) > 1;
        $firstFacilityName = $facilities->first()->name;

        $softwareName = 'PointClickCare';
        $softwareUrl = 'https://pointclickcare.com/';
        if (str_contains($importName, 'CentralReach')) {
            $softwareName = 'CentralReach';
        } elseif (str_contains($importName, 'Klein')) {
            $softwareName = 'Klein';
        }

        if (!empty($adminEmails)) {
            try {
                $mailable = new InformAdminsAboutMissingFacilitiesMail(
                    $facilityNames,
                    $company,
                    $softwareName,
                    $firstFacilityName,
                    $facilityPlural,
                    $fileUrl,
                    $softwareUrl
                );

                //TODO: We might need to fetch cc email from config or database.
                Mail::to($adminEmails)->cc('notifications@arproactive.com')->send($mailable);

                Log::info("Facility disabled notification sent to admins: " . implode(', ', $adminEmails));
            } catch (Exception $e) {
                Log::error("Failed to send facility disabled email: " . $e->getMessage());
            }
        }
    }

    private function isLeftShift(Import $import): bool
    {
        if ($import->non_zero_rows != 0 && (($import->left_shift / $import->non_zero_rows) * 100) >= 80) {
            return true;
        }
        return false;
    }

    private function isRightShift(Import $import): bool
    {
        if ($import->non_zero_rows != 0 && (($import->row_shift / $import->non_zero_rows) * 100) >= 95) {
            return true;
        }
        return false;
    }

    private function notShiftedInFifteenDays(Import $import): bool
    {
        $importsCount = Import::whereCompanyId($import->company_id)
            ->whereColorShift(1)
            ->whereDate('created_at', '>', now()->subDays(15))
            ->count();
        if ($importsCount > 0) {
            return false;
        }
        return true;
    }

    /**
     * Disable facilities that are not in the AR Aging file.
     */
    private function disableMissingFacilitiesFromFileInDatabase(Import $import, string $filePath): array
    {
        $agingReports = ['ARAgingReport', 'ARAgingKlein', 'ARAging24Report'];
        if (!in_array($import->name, $agingReports)) {
            Log::info("The import {$import->name} is not an AR Aging report. Skipping facility status update.");
            return [];
        }

        if (!file_exists(base_path($filePath))) {
            Log::info("The file $filePath does not exist. Skipping facility status update.");
            return [];
        }

        $facilities = $import->company->facilities()->where('enabled', 1)->get();

        if ($facilities->isEmpty()) {
            Log::info("No enabled facilities found for company {$import->company->name}");
            return [];
        }

        $fileFacilityCodes = [];
        if (($handle = fopen(base_path($filePath), 'r')) !== false) {
            $headers = fgetcsv($handle, 1000, ',');
            $facilityColumnIndex = null;

            if ($headers) {
                foreach ($headers as $index => $header) {
                    $headerLower = strtolower(trim($header));
                    if ($headerLower === 'facility_id' || $headerLower === 'facility id') {
                        $facilityColumnIndex = $index;
                        break;
                    } elseif ($headerLower === 'code' ||
                        str_contains($headerLower, 'fac code') ||
                        $headerLower === 'facility code' ||
                        $headerLower === 'facility codes') {
                        $facilityColumnIndex = $index;
                        break;
                    }
                }
            }

            if ($facilityColumnIndex === null) {
                $facilityColumnIndex = 1;
            }

            while (($data = fgetcsv($handle, 1000, ',')) !== false) {
                if (isset($data[$facilityColumnIndex]) && !empty(trim($data[$facilityColumnIndex]))) {
                    $fileFacilityCodes[] = trim($data[$facilityColumnIndex]);
                }
            }
            fclose($handle);
        }
        $fileFacilityCodes = array_unique($fileFacilityCodes);

        $facilityCodesToDisable = $facilities->pluck('code')
            //We will disable facilities that are not present in the import file
            ->filter(function($code) use ($fileFacilityCodes) {
                return !in_array($code, $fileFacilityCodes);
            })
            ->toArray();

        $filledDisabledFacilityCodes = filled($facilityCodesToDisable);

        //this is for temp fix instead of disabling the facility which is missing in the import file
        //we are halting all ARAging Reports and putting message on slack
        if($filledDisabledFacilityCodes && !empty($facilityCodesToDisable) && count($facilityCodesToDisable) > 0) {
            $this->handleARAgingImportSkipDisablingFacilities($import, $facilityCodesToDisable);
            return []; // Early return after handling ARAgingKlein import
        }

        if($filledDisabledFacilityCodes) {
            $import->company->facilities()
                ->whereIn('code', $facilityCodesToDisable)
                ->update(['enabled' => 0]);
            Log::info("Facilities to disable for import {$import->file_name}: " . implode(', ', $facilityCodesToDisable));
        }

        return $facilityCodesToDisable;
    }
   public static function revertDisabledFacilities(array &$disabledFacilities, Import $import): void
    {
        if (filled($disabledFacilities)) {
            $import->company->facilities()
                ->whereIn('code', $disabledFacilities)
                ->update(['enabled' => 1]);
            Log::info("Facilities to revert for import {$import->file_name}: " . implode(', ', $disabledFacilities));
            $disabledFacilities = [];
        }
    }

    protected function handleARAgingImportSkipDisablingFacilities(Import $import, array $facilityCodesToDisable): void
    {
        $facilitiesDisabled = implode(', ', $facilityCodesToDisable);
        $import->update([
            'state' => 0,
            'error' => 'Facilities (' . $facilitiesDisabled . ') missing in file. Please check the file.'
        ]);
        AbstractImport::renameFile($this->filePath, 'require_checking');

        $this->sendSlackNotificationForDisabledFacilities($import, $facilityCodesToDisable);

        throw new Exception("{$import->name} import file ({$import->file_name}) has facilities (" . $facilitiesDisabled . ") missing, but it should not. Please check the file.");
    }

    protected function sendSlackNotificationForDisabledFacilities($import, $disabledFacilities): void
    {
        $facilities = $import->company->facilities()
            ->whereIn('code', $disabledFacilities)
            ->get();
        $disabledFacilities = $facilities->map(function ($facility) {
            return "*{$facility->name}* (ID: {$facility->code})";
        })->toArray();
        $disabledFacilities = implode("\n", $disabledFacilities);

        try {
            $slackMessage = ">`Company:` *{$import->company->name}*\n>`Report:` _{$import->name}_\n>`File:` _{$import->file_name}_\n>`Missing Facilities In File:`\n" . $disabledFacilities;

            Notification::route('slack', config('services.slack.stuck_file_webhook'))
                ->notify(new SlackNotification($slackMessage, config('services.slack.stuck_file_channel')));
            Log::info("Slack notification sent for disabled facilities: ".$disabledFacilities);
        } catch (Exception $e) {
            Log::error("Failed to send Slack notification: " . $e->getMessage());
        }
    }
    public function getAdminEmails($company) {
        $userRepository = app('App\ARP\User\Repositories\UserRepository');
        $users = $userRepository->fetchAllForCompany(['roles' => ['admin']],$company->id);
        $parentEmails =  $users->flatMap(function ($user) {
        return $user->parent_users->pluck('email');
            })->unique()->values()->toArray();

        $adminPlainEmails = $users
            ->pluck('email')
            ->reject(fn ($email) => str_contains($email, '+'))
            ->values()
            ->toArray();
        $allEmails = collect($parentEmails)
            ->merge($adminPlainEmails)
            ->unique()
            ->values()
            ->toArray();
        return $allEmails;
    }
}
