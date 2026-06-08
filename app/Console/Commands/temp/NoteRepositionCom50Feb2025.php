<?php

namespace App\Console\Commands\temp;

use App\Models\BucketNotes;
use Illuminate\Console\Command;

class NoteRepositionCom50Feb2025 extends Command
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
    ];

    protected $bucketNoteIds = [
        "595664",
        "595665",
        "595666",
        "595667",
        "595669",
        "595670",
        "595671",
        "595672",
        "595673",
        "595674",
        "595675",
        "595676",
        "595677",
        "595678",
        "595679",
        "595680",
        "595681",
        "595682",
        "595683",
        "595684",
        "595685",
        "595686",
        "595687",
        "595688",
        "595689",
        "595690",
        "595691",
        "595692",
        "595693",
        "595694",
        "595695",
        "595696",
        "595697",
        "595698",
        "595699",
        "595700",
        "595701",
        "595702",
        "595703",
        "595704",
        "595705",
        "595706",
        "595707",
        "595708",
        "595709",
        "595712",
        "595713",
        "595714",
        "595715",
        "595716",
        "595717",
        "595718",
        "595719",
        "595720",
        "595721",
        "595722",
        "595723",
        "595724",
        "595725",
        "595726",
        "595727",
        "595728",
        "595729",
        "595730",
        "595731",
        "595736",
        "595740",
        "595778",
        "595785",
        "595807",
        "595809",
        "595849",
        "595850",
        "595853",
        "595855",
        "595856",
        "595861",
        "595863",
        "595872",
        "595876",
        "595928",
        "595929",
        "595930",
        "595931",
        "596176",
        "596180",
        "596185",
        "596190",
        "596191",
        "596193",
        "596194",
        "596195",
        "596196",
        "596197",
        "596198",
        "596199",
        "596201",
        "596205",
        "596208",
        "596222",
        "596271",
        "596272",
        "596273",
        "596274",
        "596275",
        "596276",
        "596277",
        "596278",
        "596279",
        "596280",
        "596281",
        "596282",
        "596283",
        "596284",
        "596285",
        "596286"
    ];


    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reposition:BucketNoteCom50Feb2025';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    protected $csvDta;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
        $this->csvDta = collect([]);
    }

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle()
    {
        $bucketNotes = BucketNotes::whereIn('id', $this->bucketNoteIds)->get();
        $results = collect([]);

        $this->withProgressBar($bucketNotes, function ($bucketNote) use (&$results) {

            $bucketDate = now()->subDays($this->bucketNames[$bucketNote->bucket_name_current])->format('Y-m-d');
            $bucketNote->bucket_date = $bucketDate;
            $bucketNote->save();

            $results->push($bucketNote);
        });

    }
}
