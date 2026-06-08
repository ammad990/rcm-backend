<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use App\Models\Facility;
use App\Models\Resident;
use App\Models\Balance;
use App\Models\Note;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\Importable;
use Illuminate\Support\Arr;

class DevMoveNotesFromCompanyToCompany extends Command implements ToCollection
{
    use Importable;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'move:NotesFromCompanyToCompany';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * @var int
     */
    protected $oldCompanyId = 11;

    /**
     * @var int
     */
    protected $newCompanyId = 26;

    protected $updatedNotesOldBalanceId = [];

    protected $payersMap = [];
    protected $countMappedByCodeAndTotal = 0;
    protected $countMappedByCodeFull = 0;
    protected $countMappedByCode = 0;
    protected $countMovedToResident = 0;
    protected $residentsNotFoundInFile = 0;
    protected $residentNewNotFound = 0;

    protected $facilityMap = [
        [
            'facility_old' => 'OASIS - Golf Links Road',
            'facility_new' => 'The Blossoms at Hot Springs',
            'file_name' => 'golflinksfinalaging_linear.xls',
        ],
        [
            'facility_old' => 'OASIS - Cumberland Street',
            'facility_new' => 'The Blossoms at Cumberland',
            'file_name' => 'cumberlandfinalaging_linear.xls',
        ],
        [
            'facility_old' => 'OASIS - Lindley Lane',
            'facility_new' => 'The Blossoms at Newport',
            'file_name' => 'lindleylanefinalaging_linear.xls',
        ],
        [
            'facility_old' => 'OASIS - John Ashley Drive',
            'facility_new' => 'The Blossoms at North Little Rock',
            'file_name' => 'johnashleyfinalaging_linear.xls',
        ],
        [
            'facility_old' => 'OASIS - Oak Grove Street',
            'facility_new' => 'The Blossoms at Mountain View',
            'file_name' => 'oakgrovefinalaging_linear.xls',
        ],
        [
            'facility_old' => 'OASIS - South Dixieland Road',
            'facility_new' => 'The Blossoms at Rogers',
            'file_name' => 'southdixielandfinalaging_linear.xls',
        ],
        [
            'facility_old' => 'OASIS - Wheeler Avenue',
            'facility_new' => 'The Blossoms at Fort Smith',
            'file_name' => 'wheelerlinearagingfinal_linear.xls',
        ],
        [
            'facility_old' => 'OASIS - Riley Drive',
            'facility_new' => 'The Blossoms at Woodland Hills',
            'file_name' => 'rileyfinalaging_linear.xls',
        ],
        [
            'facility_old' => 'OASIS - West Dixon Road',
            'facility_new' => 'The Blossoms at West Dixon',
            'file_name' => 'westdixonalf_linear.xls',
        ],
        [
            'facility_old' => 'OASIS - North Street',
            'facility_new' => 'The Blossoms at Stamps',
            'file_name' => 'northstreetfinalaging_linear.xls',
        ],
        [
            'facility_old' => 'OASIS - West Markham Street',
            'facility_new' => 'The Blossoms at Midtown',
            'file_name' => 'westmarkham_linear.xls',
        ],
        [
            'facility_old' => 'OASIS - Waters of White Hall',
            'facility_new' => 'the Blossoms at White Hall',
            'file_name' => 'waterswhitehallfinalaging_linear.xls',
        ],
        [
            'facility_old' => 'OASIS - West Dixon Road ALF',
            'facility_new' => 'The Blossoms at West Dixon Assisted Living',
            'file_name' => 'westdixonfinalaging_linear.xls',
        ],
        [
            'facility_old' => 'OASIS - Massey Avenue ALF',
            'facility_new' => 'The Blossoms at Mountain View Assisted Living',
            'file_name' => 'masseyavefinalaging_linear.xls',
        ],
    ];

    private $path = 'basedata/finalkleinagings';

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
     * @return int
     */
    public function handle()
    {
        $notes = Note::withTrashed()
            ->select('notes.*')
            ->join('balances', 'notes.notable_id', '=', 'balances.id')
            ->join('residents', 'balances.resident_id', '=', 'residents.id')
            ->where('notes.notable_type', "App\Models\Balance")
            ->where('residents.company_id', $this->oldCompanyId)->orderBy('notes.id')->get();

        foreach ($notes as $hey =>$note){
            $balanceOld = Balance::withTrashed()->find($note->notable_id);
            if(in_array($balanceOld->id, $this->updatedNotesOldBalanceId)) continue;
            $residentOld = Resident::find($balanceOld->resident_id);
            $facilityOld = Facility::find($residentOld->facility_id);

            $facilityMap = $this->getFacilityMap($facilityOld->name);
            if(!$facilityMap) {
                dump($hey .'   '. $note->id);
                dump('Facility is not found: '.$facilityOld->name);
                continue;
            }

            $dataInFile = $this->findDataInFile($facilityMap, $residentOld);
            if(!count($dataInFile)) {
                $this->residentsNotFoundInFile++;
                continue;
            }

            $facilityNew = Facility::where([
                'name' => $facilityMap['facility_new'],
                'company_id' => $this->newCompanyId
            ])->first();
            if(!$facilityNew) {
                dump('New facility is not found for name '.$facilityMap['facility_new']);
                continue;
            }

            $residentNew = Resident::where([
                'resident_id' => Arr::first($dataInFile)->toArray()[14],
                'facility_id' => $facilityNew->id,
                'company_id' => $this->newCompanyId
            ])->first();
            if(!$residentNew) {
                $this->residentNewNotFound++;
                continue;
            }

            $balancesNew = Balance::withTrashed()->where([
                'resident_id' => $residentNew->id,
                'company_id' => $this->newCompanyId
            ])->get();

            $payerNewCode = false;
            $balanceOldPayerCode = str_replace('BSS', 'BUDGET', $balanceOld->payer->code);
            foreach ($dataInFile as $rowInfile) {
                $rowInfile3 = preg_replace("/[^A-Z]+/", "", $rowInfile[3]);
                $rowInfile5 = preg_replace("/[^A-Z]+/", "", $rowInfile[5]);
                $rowInfile6 = preg_replace("/[^A-Z]+/", "", $rowInfile[6]);
                if($balanceOldPayerCode == $rowInfile3.'('.$rowInfile5.$rowInfile6.')') {
                    $payerNewCode = preg_replace("/[^A-Z-]+/", "", $rowInfile[4]);
                }
            }
            if (!$payerNewCode && $balanceOldPayerCode == 'BUDGET(IB)') {
                $payerNewCode = 'PP';
            }
            $secondCondition = false;
            if(!$payerNewCode) {
                foreach ($dataInFile as $rowInfile) {
                    $rowInfile3 = preg_replace("/[^A-Z]+/", "", $rowInfile[3]);
                    if(strstr($balanceOldPayerCode, '(', true)  == $rowInfile3) {
                        $secondCondition = (float)$rowInfile[8];
                        $payerNewCode = preg_replace("/[^A-Z-]+/", "", $rowInfile[4]);
                    }
                }
            }

            $noteUpdated = false;
            $balancesNew->each(function ($item) use ($balanceOld, $note, $dataInFile, $payerNewCode, &$noteUpdated, &$existTotalEqual, &$balanceNew, $secondCondition){
                if( $noteUpdated ) return;
                $balanceNewPayerCode = strpos($payerNewCode, '-') !== false ? $item->payer->code.'-'.$item->payer->code2 : $item->payer->code;
                if( $payerNewCode && $payerNewCode == $balanceNewPayerCode) {
                    if($secondCondition && ($item->total == 0 || $item->total != $secondCondition)) return;
                    if($secondCondition){
                        $this->countMappedByCode = $this->countMappedByCode + Note::withTrashed()
                                ->where(['notable_type' => 'App\Models\Balance', 'notable_id' => $balanceOld->id])->count();
                    } else {
                        $this->countMappedByCodeFull = $this->countMappedByCodeFull + Note::withTrashed()
                                ->where(['notable_type' => 'App\Models\Balance', 'notable_id' => $balanceOld->id])->count();
                    }
                    Note::withTrashed()
                        ->where(['notable_type' => 'App\Models\Balance', 'notable_id' => $balanceOld->id])
                        ->update(['notable_id' => $item->id]);
                    $this->updatedNotesOldBalanceId[] = $balanceOld->id;
                    $noteUpdated = true;

                    if(!in_array($balanceOld->payer->id.'_'.$item->payer->id, $this->payersMap)) {
                        $this->payersMap[] = $balanceOld->payer->id.'_'.$item->payer->id;
                    }
                }
            });
            if(!$noteUpdated) {
                $note->notable()->associate($residentNew)->save();
                $this->countMovedToResident++;
            }
        }

//        dump($this->payersMap);
        dump($this->residentsNotFoundInFile);
        dump($this->residentNewNotFound);
        dump($this->countMovedToResident);
        dump($this->countMappedByCodeFull);
        dump($this->countMappedByCode);
    }

    public function collection(Collection $rows)
    {
        return $rows;
    }

    private function findDataInFile($facilityMap, $residentOld)
    {
        $filesList = array_diff(scandir($this->path), array('.', '..','archive'));

        $residentOldFileData = [];
        foreach ($filesList as $fileName){
            $data = (new DevMoveNotesFromCompanyToCompany)->toCollection($this->path.'/'.$fileName);
            foreach ($data->first() as $key => $row) {
                if($key > 0 && $row[0] == $residentOld->resident_id && strpos(strtolower($row[1]), strtolower($residentOld->last_name.', '.$residentOld->first_name)) !== false) {
                    $residentOldFileData[] = $row;
                }
            }
        }
        return $residentOldFileData;
    }

    private function getFacilityMap($facility_name)
    {
        return Arr::first($this->facilityMap, function ($value, $key) use ($facility_name){
            return $value['facility_old'] == $facility_name;
        });
    }
}
