<?php

namespace App\Console\Commands\temp;


use App\Models\Company;
use Exception;
use Illuminate\Console\Command;

class BucketNotePositionOct2023 extends Command
{

    private $bucketNames = [
        'current',
        'bucket_30',
        'bucket_60',
        'bucket_90',
        'bucket_120',
        'bucket_150',
        'bucket_180',
        'bucket_210',
        'bucket_240',
        'bucket_270',
        'bucket_300',
        'bucket_330',
        'bucket_360',
    ];
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'note-reposition:BucketNotePositionOct2023';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Bucket note re position what was shifted because of wrong time color shift only for Oct 2023';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle()
    {
        $company_id = $this->ask('Enter Company External ID');
        $company = Company::where('external_id', $company_id)->first();
        if ($company) {
            if ($this->confirm("Are you sure for {$company->name} ({$company->external_id}) ?")) {
                $this->applyFix($company);
            }
        }
    }

    public function applyFix(Company $company)
    {
        $bucketNotes = \App\Models\BucketNotes::whereHas('balance.company', function ($query) use ($company) {
            $query->where('id', $company->id);
        })->whereDate('created_at', '2023-10-02')->get();

        $residentIds = collect();

        foreach ($bucketNotes as $bucketNote) {
            $expectedIndex = array_search($bucketNote->bucket_name_current, $this->bucketNames);
            $bucketNote->bucket_name_current = $this->bucketNames[$expectedIndex - 1];
            $bucketNote->bucket_date = \Carbon\Carbon::parse($bucketNote->bucket_date)->addMonth();
            $bucketNote->timestamps = false;
            $residentIds->push([
                'resident_id' => $bucketNote->balance->resident->resident_id,
                'resident_name' => "{$bucketNote->balance->resident->last_name} {$bucketNote->balance->resident->first_name}",
                'bucket_name' => $bucketNote->bucket_name_current,
                'new_bucket_name' => $this->bucketNames[$expectedIndex]
            ]);
            $bucketNote->save();
        }

        $colorLabelChangeLogs = \App\Models\ColorLabelChangeLog::whereHasMorph(
            'logType',
            ['App\Models\Balance'],
            function ($query) use ($company) {
                $query->where('company_id', $company->id);
            }
        )->whereDate('created_at', '2023-10-02')->get();

        foreach ($colorLabelChangeLogs as $colorLabelChangeLog) {
            $colorLabelChangeLog->timestamps = false;
            $additionalData = json_decode($colorLabelChangeLog->additional_data);
            $expectedIndex = array_search($additionalData->bucket_name_current, $this->bucketNames);
            try {
                $additionalData->bucket_name_current = $this->bucketNames[$expectedIndex - 1];
                $additionalData->bucket_date = \Carbon\Carbon::parse($additionalData->bucket_date)->addMonth();
                $colorLabelChangeLog->additional_data = json_encode($additionalData);
                $colorLabelChangeLog->save();
            } catch (Exception $exception) {
                $this->info($exception->getMessage());
            }
        }
        $this->table(['Resident ID', "Resident Name", "Bucket Name", "New Bucket Name"], $residentIds->toArray());
        $this->info("Total fix : {$residentIds->count()}");
        $this->newLine(2);
        $this->info("Run this two command now");
        $this->info("php artisan update:UpdateBucketNoteCount {$company->external_id}");
        $this->info("php artisan revert:RevertBucketColorOct2023");
    }
}
