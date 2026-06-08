<?php


namespace App\Exports;

use App\Helpers\Util;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

use Maatwebsite\Excel\Concerns\WithDrawings;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\RichText\RichText;
use App\Traits\DateTrait;
use PhpOffice\PhpSpreadsheet\Shared\Date;

use App\Http\Resources\User\User as UserResource;
use App\Models\User;

class ReportToViewExport implements FromView, ShouldQueue, WithDrawings, WithEvents, WithColumnFormatting
{
    use DateTrait;

    private $data;
    private $filters;
    private $facilities;
    private $taskStatuses;
    private $exported_at;
    private $view;
    private $extension;
    private $headers = [];
    private $maxNote = 3;
    private $timezone = null;

    public function __construct($data, $filters, $facilities, $taskStatuses, $exported_at, $extension, $view, $timezone = null)
    {
        $bucket_views = ['reports.ar-aging'];
        $this->data = $data;
        $this->filters = $filters;
        $this->facilities = $facilities;
        $this->taskStatuses = $taskStatuses;
        $this->exported_at = $exported_at;
        $this->extension = $extension;
        $this->view = $view;
        $this->headers = in_array($this->view, $bucket_views) ? $this->getBucketsDataArray() : [];
        $this->maxNote = $this->getMaxNote();
        $this->timezone = $timezone ?? config('app.timezone') ?? 'America/Chicago';
    }

    public function view(): View
    {
        return view($this->view, [
            'data' => $this->data,
            'filters' => $this->filters,
            'facilities' => $this->facilities,
            'taskStatuses' => $this->taskStatuses,
            'exported_at' => $this->exported_at,
            'extension' => $this->extension,
            'headers' => $this->headers,
            'maxNote' => $this->maxNote,
            'timezone' => $this->timezone,
        ]);
    }

    public function drawings()
    {
        $drawing = new Drawing();
        $drawing->setName(env('POWERED_BY'));
        $drawing->setDescription(env('POWERED_BY'));
        $drawing->setPath(public_path('/img/ARProactiveLogo.png'));
        $drawing->setHeight(20);
        switch ($this->view) {
            case 'reports.company-positions':
                $drawing->setCoordinates('F1');
                break;
            case 'reports.workflows':
                $drawing->setCoordinates('I1');
                break;
            default:
                $drawing->setCoordinates('H1');
                break;
        }
        return [$drawing];
    }

    public function getColumn($sheet, $columnName, $row)
    {
        $columns = range('A', 'Z');
        foreach (range('A', 'Z') as $column) {
            $curColumn = 'A' . $column;
            array_push($columns, $curColumn);
            if ($curColumn === $sheet->getDelegate()->getHighestColumn()) break;
        }
        foreach ($columns as $columnLetter) {
            $cellValue = $sheet->getCell($columnLetter . $row)->getValue();
            if (str_contains($cellValue, $columnName)) return $columnLetter;
        }
        return null;
    }

    /**
     * @return array
     */
    public function registerEvents(): array
    {
        switch ($this->view) {
            case 'reports.ar-aging':
                return [
                    AfterSheet::class => function (AfterSheet $event) {
                        $event->sheet->getDelegate()->setAutoFilter('A4:' . $event->sheet->getDelegate()->getHighestColumn() . '4');
                        $event->sheet->getDelegate()->freezePane('A5');
                        $event->sheet->getDelegate()->freezePane('D5');
                        $event->sheet->getDelegate()->getStyle('A2:AH4')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

                        $cols = array_keys($event->sheet->getColumnDimensions());
                        $excludedColumns = ['A','E','F'];
                        foreach ($cols as $k => $col) {
                            if(!in_array($col, $excludedColumns) || $k == 5){
                                $event->sheet->getColumnDimension($col)->setAutoSize(true);
                            }
                        }
                        $event->sheet->getColumnDimension('A')->setWidth(15);
                        $event->sheet->getColumnDimension('E')->setWidth(15);
                        $event->sheet->getColumnDimension('F')->setWidth(20);
                        $event->sheet->setSelectedCells('A4');
                    }
                ];
            case 'reports.workflows':
                return [
                    AfterSheet::class => function(AfterSheet $event) {
                        $cols = array_keys($event->sheet->getColumnDimensions());
                        foreach ($cols as $k => $col) {
                            if($k >= 1 && $k <= 3 || $k > 8){
                                $event->sheet->getColumnDimension($col)->setAutoSize(true);
                            }
                        }
                        $event->sheet->getColumnDimension('A')->setWidth(20);

                        $payerType = $this->getColumn($event->sheet, 'Payer Type', 4);
                        if($payerType){
                            $event->sheet->getColumnDimension($payerType)->setWidth(20);
                        }

                        $payerName = $this->getColumn($event->sheet, 'Payer Name', 4);
                        if($payerName){
                            $event->sheet->getColumnDimension($payerName)->setAutoSize(true);
                        }

                        $id = $this->getColumn($event->sheet, 'ID', 4);
                        $workflowDetail = $this->getColumn($event->sheet, 'Workflow detail', 4);
                        $dueDate = $this->getColumn($event->sheet, 'Due date', 4);

                        $checkIfItsBucketWorkflow = $this->data && isset($this->data[0]) && $this->data[0]['is_bucket'];

                        if ($checkIfItsBucketWorkflow) {
                            $ar = $this->getColumn($event->sheet, 'Bucket Amount', 4);
                        } else {
                            $ar = $this->getColumn($event->sheet, 'AR Amount ($)', 4);
                        }
                        $highestColumn = $event->sheet->getDelegate()->getHighestColumn();
                        while (ord($highestColumn) > 65) {
                            $cellValue = $event->sheet->getCell($highestColumn . '4')->getValue();
                            if (!$cellValue) $highestColumn = chr(ord($highestColumn) - 1);
                            else break;
                        }
                        $event->sheet->getDelegate()->setAutoFilter('A4:' . $highestColumn . '4');
                        $event->sheet->getDelegate()->freezePane('A5');
                        if (is_string(++$id)) {
                            $event->sheet->getDelegate()->freezePane(++$id . '5');
                        }
                        $event->sheet->getDelegate()->getRowDimension('4')->setRowHeight(41);
                        $event->sheet->getDelegate()->getStyle('A4:' . $event->sheet->getDelegate()->getHighestColumn() . '4')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
                        if ($workflowDetail) $event->sheet->getDelegate()->getColumnDimension($workflowDetail)->setWidth(29);
                        if ($dueDate) {
                            $event->sheet->getDelegate()->getColumnDimension($dueDate)->setWidth(15);
                            $event->sheet->getStyle('E')->getNumberFormat()->setFormatCode('dd/mm/yy');
                        }
                        if ($ar) $event->sheet->getDelegate()->getColumnDimension($ar)->setWidth(20);
                        $event->sheet->getDelegate()->getColumnDimension('G')->setWidth(29);
                        $event->sheet->getDelegate()->getColumnDimension('H')->setWidth(29);
                        $event->sheet->getDelegate()->getColumnDimension('I')->setWidth(29);
                        $totalRows = $event->sheet->getDelegate()->getHighestRow();

                        for ($i = 5; $i <= $totalRows; $i++) {
                            if($checkIfItsBucketWorkflow){
                                $event->sheet->getStyle('H'.$i)->getNumberFormat()->setFormatCode('M/D/YYYY');
                            }
                            $event->sheet->getDelegate()->getRowDimension($i)->setRowHeight(15);
                            if ($ar){
                                $event->sheet->getDelegate()->getStyle($ar . $i)->getNumberFormat()->setFormatCode('#,##0.00;-#,##0.00;"0"');
                            }
                        }
                        $tasks = $this->data[0]['tasks'] ?? [];

                        for ($i = 0; $i < count($tasks); $i++) {
                            $task = $this->getColumn($event->sheet, 'Task ' . ($i + 1) . ' of ' . count($tasks), 4);
                            if ($task) {
                                $richText = new RichText();
                                $text = $richText->createTextRun(strlen($tasks[$i]['name']) <= 25 ? $tasks[$i]['name'] : substr($tasks[$i]['name'], 0, 25) . "...");
                                $text->getFont()->setBold(true);
                                $richText->createTextRun("\r\n");
                                $text = $richText->createTextRun("Task " . ($i + 1) . " of " . count($tasks));
                                $text->getFont()->setColor(new Color(Color::COLOR_BLUE));

                                $event->sheet->getCell($task . '4')->setValue($richText);

                                $contents = "";

                                $comment = $event->sheet->getDelegate()->getComment($task . '4');
                                $comment->setWidth('400px');
                                $text = $comment->getText()->createTextRun($tasks[$i]['name']);
                                $text->getFont()->setBold(true);
                                $comment->getText()->createTextRun("\r\n\r\nTask ");
                                $text = $comment->getText()->createTextRun($i + 1);
                                $text->getFont()->setBold(true);
                                $comment->getText()->createTextRun(" of ");
                                $text = $comment->getText()->createTextRun(count($tasks));
                                $text->getFont()->setBold(true);
                                $comment->getText()->createTextRun(" in the ");
                                $text = $comment->getText()->createTextRun($this->filters['workflow_name']);
                                $text->getFont()->setBold(true);
                                $comment->getText()->createTextRun(" workflow\r\n\r\n");
                                $text = $comment->getText()->createTextRun('How to do this task:');
                                $text->getFont()->setBold(true);
                                $comment->getText()->createTextRun("\r\n\r\n");
                                $contents = str_replace("<br />", "\r\n", $tasks[$i]['description']);
                                $comment->getText()->createTextRun($contents);

                                $comment->setHeight($this->getDynamicHeight($contents, 125));

                                $basicUrl = config('app.client_url') . '/pages/inbox;id=';
                                for ($j = 5; $j <= $totalRows; $j++) {
                                    $event->sheet->getCell($task . $j)->getHyperlink()->setUrl($basicUrl.$this->data[$j - 5]['tasks'][$i]['id']);

                                    $taskId = $this->data[$j - 5]['tasks'][$i]['id'] ?? null;
                                    $notes = $this->data[$j - 5]['notes']->where('type', 'Task Note')->where('notable_id', $taskId)->values() ?? [];

                                    $contents = "";
                                    if (count($notes) > 0) {
                                        $comment = $event->sheet->getDelegate()->getComment($task . $j);
                                        $comment->setWidth('400px');
                                        $comment->getText()->createTextRun('Assigned to: ');
                                        $owner = User::withTrashed()->find($this->data[$j - 5]['tasks'][$i]['owner_id']);
                                        $text = $comment->getText()->createTextRun($owner->first_name . ' ' . $owner->last_name);
                                        $text->getFont()->setBold(true);

                                        $content = "\r\n\r\nNotes:\r\n";
                                        $comment->getText()->createTextRun($content);
                                        $contents .= $content;
                                    }
                                    for ($k = 0; $k < count($notes); $k++) {
                                        if ($k > 0) {
                                            $comment->getText()->createTextRun("\r\n");
                                        }
                                        $note = $notes[$k];
                                        $note_date = $note['updated_at'] ?? now();
                                        $text = $comment->getText()->createTextRun($note['message'] ?? '');
                                        $contents .= $note['message'] ?? '';
                                        $text->getFont()->setBold(true);
                                        $user = User::withTrashed()->find($note['user_id']);
                                        if (!$user) {
                                            $user = new User();
                                            $user->first_name = '';
                                            $user->last_name = '';
                                        }

                                        $content = "\r\n(";
                                        $content .= $user->first_name.' '.$user->last_name;
                                        $content .= ", ".Util::convertCarbonToExcelDate($note_date, $this->timezone);
                                        $content .= ")\r\n";
                                        $comment->getText()->createTextRun($content);
                                        $contents .= $content;
                                    }
                                    if (count($notes) > 0) {
                                        $comment = $event->sheet->getDelegate()->getComment($task . $j);
                                        $comment->setHeight($this->getDynamicHeight($contents, 25));
                                    }
                                }
                            }
                        }

                        $startColumnIndex = 9; // Starting column index (column 'I')
                        $maxColumnIndex = Coordinate::columnIndexFromString($event->sheet->getHighestColumn());

                        for ($col = $startColumnIndex; $col <= $maxColumnIndex; $col++) {
                            // Check if the column index is a multiple of 4 (every 4th column)
                            if (($col - $startColumnIndex + 1) % 4 == 0) {
                                // Get column reference
                                $columnReference = Coordinate::stringFromColumnIndex($col);
                                // Apply date format to the entire column
                                $event->sheet->getStyle($columnReference . '2:' . $columnReference . $event->sheet->getHighestRow())
                                    ->getNumberFormat()
                                    ->setFormatCode('M/D/YYYY');
                            }
                        }
                        $event->sheet->setSelectedCells('A3');
                    }
                ];

            case 'reports.company-positions':
                return [
                    AfterSheet::class => function (AfterSheet $event) {
                        $sheet = $event->sheet->getDelegate();
                
                        $sheet->setAutoFilter('A6:' . $sheet->getHighestColumn() . '6');
                        $sheet->freezePane('B7');
                        $sheet->getSheetView()->setZoomScale(85);
                
                        $customWidths = [
                            'A' => 36,'B' => 30,'C' => 20,'D' => 14,'E' => 25,'F' => 22,'G' => 22,'H' => 22,'I' => 24,'J' => 24,
                            'K' => 24,'L' => 24,'M' => 24,'N' => 40,'O' => 25,'P' => 24,'Q' => 20,'R' => 22,'S' => 22,'T' => 25,
                            'U' => 22,'V' => 20,'W' => 38,'X' => 21,'Y' => 18,'Z' => 14
                        ];
                
                        foreach ($customWidths as $column => $width) {
                            $sheet->getColumnDimension($column)->setWidth($width);
                        }
                    },
                ];
        }
        return [];
    }

    public function getDynamicHeight($content, $defaultHeight)
    {
        $additional = 0;
        if (!empty(trim($content))) {
            $contents = explode("\r\n", $content);
            foreach ($contents as $text) {
                $additional += 15 + floor(strlen($text) / 60) * 25;
            }
        }
        return strval($defaultHeight + $additional) . 'px';
    }

    public function columnFormats(): array
    {
        if ($this->view == 'reports.ar-aging') {

            // default column formats
            $columnForBuckets = [
                'C' => NumberFormat::FORMAT_GENERAL,
                'G' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
                'I' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
            ];
            $bucketsHeaderCount = count($this->headers);
            $column='J';   // excel/csv starting column for buckets
            for ($x =0; $x <= $bucketsHeaderCount; $x++) {
                $columnForBuckets[$column] =  NumberFormat::FORMAT_CURRENCY_USD_SIMPLE;
                if ($x == $bucketsHeaderCount) {
                    // set AdminDate column format as date after bucket headers
                    $columnForBuckets[$column] =  NumberFormat::FORMAT_DATE_XLSX14;
                }
                $column++;
            }
            return $columnForBuckets;
        }
        return  [];
    }

    private function getMaxNote()
    {
        $longestNotesLength = $this->maxNote;
        $objectWithLongestNotes = null;
        foreach ($this->data as $object) {
            if (is_object($object) && isset($object->notes)) {
                $notesLength = $object->notes->count();
                if ($notesLength > $longestNotesLength) {
                    $longestNotesLength = $notesLength;
                    $objectWithLongestNotes = $object;
                }
            }

        }
        return $longestNotesLength + 1;
    }
}
