<?php


namespace app\Exports;

use Illuminate\Contracts\Queue\ShouldQueue;
use Maatwebsite\Excel\Concerns\FromArray;

use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\RichText\RichText;
use Maatwebsite\Excel\Concerns\WithEvents;
use App\Traits\DateTrait;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Style\Color;

class ReportToArrayExport implements FromArray, ShouldQueue, WithDrawings, WithEvents, WithHeadings, WithMapping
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
    private $getColumn;
    private $columns;
    private $exportable;
    private $headers_last_no;
    private $companyId;

    public function __construct($data, $filters, $facilities, $taskStatuses, $exported_at, $extension, $view)
    {
        $bucket_views = ['reports.task-inbox'];
        $this->data = $data;
        $this->filters = $filters;
        $this->facilities = $facilities;
        $this->taskStatuses = $taskStatuses;
        $this->exported_at = $exported_at;
        $this->extension = $extension;
        $this->view = $view;
        $this->exportable = $this->getExportable($view);
        $this->headers = $headers = in_array($this->view, $bucket_views) ? $this->getBucketsDataArray() : [];
        $this->columns = $this->exportable::getColumns($headers, $filters);
        $this->getColumn = function($sheet, $columnName, $row) {
            $columnRanges = range('A', 'Z');
            foreach(range('A', 'Z') as $column) {
                $curColumn = 'A'.$column;
                $columnRanges[] = $curColumn;
                if ($curColumn === $sheet->getDelegate()->getHighestColumn()) {
                    break;
                }
            }
            foreach($columnRanges as $columnLetter) {
                $cellValue = $sheet->getCell($columnLetter.$row)->getValue();
                if (str_contains($cellValue, $columnName)) {
                    return $columnLetter;
                }
            }
            return null;
        };
        $this->companyId = auth()->user()->company->external_id ?? null;
    }

    private function getExportable($view): string {
        return $view === 'reports.task-inbox' ? 'App\Exports\TaskInboxExport' : '';
    }

    public function array(): array
    {
        return $this->data['data'];
    }

    public function drawings()
    {
        $drawing = new Drawing();
        $drawing->setName(env('POWERED_BY'));
        $drawing->setDescription(env('POWERED_BY'));
        $drawing->setPath(public_path('/img/ARProactiveLogo.png'));
        $drawing->setHeight(20);
        $drawing->setCoordinates($this->exportable::getLogoCoordinate());
        return [$drawing];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $this->exportable::styleSheet($this->getColumn, $event, $this->data, $this->getVisibleColumns(), $this->headers_last_no);

                $highestRow = $event->sheet->getDelegate()->getHighestRow();
                for ($row = 5; $row <= $highestRow; $row++) {
                    $taskNameCell = "G{$row}";
                    $taskId = $this->data['data'][$row - 5]->task_id ?? null;

                    if($taskId){
                        $taskUrl = config('app.client_url') . "/pages/inbox;id={$taskId}";
                        if($this->companyId){
                            $taskUrl .= ";company_code={$this->companyId}";
                        }
                        $event->sheet->getHyperlink($taskNameCell)->setUrl($taskUrl);
                    }

                    //Task Description
                    $taskDescCell = "H{$row}";
                    $taskDesc = $event->sheet->getDelegate()->getCell($taskDescCell)->getValue();
                    if (!str_contains($taskDesc, '<a')){
                        $str = $this->cleanString($taskDesc);
                        $event->sheet->getCell($taskDescCell)->setValue($str);
                    }else{
                        $link = $this->prepareForExcel($taskDesc);
                        $str = $this->cleanString($taskDesc);
                        $str = explode($link['text'], $str);

                        if (isset($str[0], $str[1])) {
                            $richText = new RichText();
                            $richText->createText($str[0]);
                            $hyperlink = $richText->createTextRun($link['text']);
                            $richText->createText($str[1]);
                            $hyperlink->getFont()->setColor(new Color('FF0000FF'));
                            $hyperlink->getFont()->setUnderline(true);
                            $event->sheet->getCell($taskDescCell)->setValue($richText);
                        }
                        $event->sheet->getHyperlink($taskDescCell)->setUrl($link['url']);
                    }
                }
            }
        ];
    }

    public function headings(): array
    {
        $headingContents = $this->exportable::getHeadingContents($this->exported_at, $this->getVisibleColumns());
        $this->headers_last_no = count($headingContents);
        return $headingContents;
    }

    public function map($row): array
    {
        return [
            array_map(fn($val) => $val($row), array_column($this->getVisibleColumns(), 'value')),
        ];
    }

    public function getVisibleColumns(): array
    {
        return array_filter($this->columns, function ($column) {
            return $column['visibility'];
        });
    }

    private function cleanString($str) {
        $str = str_replace('nbsp;', ' ', trim(strip_tags($str)));
        $str = str_replace('&amp;', '', $str);
        return trim(html_entity_decode(strip_tags($str), ENT_QUOTES));
    }

    private function prepareForExcel($str) {
        $link = null;
        preg_replace_callback('/<a\s+[^>]*href=["\']([^"\']+)["\'][^>]*>(.*?)<\/a>/i', function ($matches) use (&$link) {
            if (is_null($link)) {
                $link = [
                    'url' => $matches[1],
                    'text' => strip_tags($matches[2]),
                ];
            }
            return $matches[0];
        }, $str);
        return $link;
    }
}
