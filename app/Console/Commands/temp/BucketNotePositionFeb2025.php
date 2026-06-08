<?php

namespace App\Console\Commands\temp;


use App\Models\Company;
use Carbon\Carbon;
use Exception;
use Illuminate\Console\Command;

class BucketNotePositionFeb2025 extends Command
{

    private $bucketNames = [
        'current' => 0,
        'bucket_30' => 30,
        'bucket_60' => 60,
        'bucket_90' => 90,
        'bucket_120' => 120,
        'bucket_150' => 150,
        'bucket_180' => 180,
        'bucket_210' => 210,
        'bucket_240' => 240,
        'bucket_270' => 270,
        'bucket_300' => 300,
        'bucket_330' => 330,
        'bucket_360' => 360,
        'bucket_390' => 390,
        'bucket_420' => 420,
        'bucket_450' => 450,
        'bucket_480' => 480,
        'bucket_510' => 510,
        'bucket_540' => 540,
        'bucket_570' => 570,
        'bucket_600' => 600,
        'bucket_630' => 630,
        'bucket_660' => 660,
        'bucket_690' => 690,
    ];

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'note-reposition:BucketNotePositionFeb2025';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Bucket note re position what was shifted because of wrong time color shift only for Feb 2025';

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
        })->whereDate('created_at', '>=', '2025-02-01')->get();

        $residentIds = collect();

        foreach ($bucketNotes as $bucketNote) {
            if ($bucketNote->bucket_name_current == 'bucket_690') {
                continue;
            }
            $expectedBucketDate = now()->startOfMonth()->subDays($this->bucketNames[$bucketNote->bucket_name_current]);
            if (Carbon::parse($bucketNote->bucket_date)->format('Y-m') !== $expectedBucketDate->format('Y-m')) {
                $residentIds->push([
                    'resident_id' => $bucketNote->balance->resident->resident_id,
                    'resident_name' => $bucketNote->balance->resident->last_name . ', ' . $bucketNote->balance->resident->first_name,
                    'bucket_name' => $bucketNote->bucket_name_current,
                    'bucket_date' => $bucketNote->bucket_date,
                    'new_bucket_date' => $expectedBucketDate->firstOfMonth()->format('Y-m-d'),
                    'bucket_note_id' => $bucketNote->id,
                    'balance_id' => $bucketNote->balance_id,
                ]);
                $bucketNote->timestamps = false;
                $bucketNote->bucket_date = $expectedBucketDate->firstOfMonth()->format('Y-m-d');
                $bucketNote->save();
            }
        }

        $this->table(['Resident ID', "Resident Name", "Bucket Name", "Bucket Date", "New Bucket Date", "Bucket Note ID", "Balance ID"], $residentIds->toArray());
        $this->info("Total fix : {$residentIds->count()}");
        $this->newLine(2);
    }
}
