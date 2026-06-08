<?php

namespace app\Exports;

use App\Helpers\Util;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Style;

class TaskInboxExport
{
    public static function getColumns($headers, $filters): array
    {
        $columns = [
            [
                'description' => 'Facility',
                'visibility' => in_array('facility', $filters['columnSettings']),
                'value' => fn($row) => $row->facility_name,
                'width' => 30.67,
                'style' => function (Style $style) {
                },
            ],
            [
                'description' => 'Workflow',
                'visibility' => in_array('workflow', $filters['columnSettings']),
                'value' => fn($row) => $row->workflow_name ?: 'No workflow',
                'width' => 24.67,
                'style' => function (Style $style) {
                },
            ],
            [
                'description' => 'Assigned to',
                'visibility' => in_array('owner', $filters['columnSettings']),
                'value' => fn($row) => $row->owner_first_name . ' ' . $row->owner_last_name,
                'width' => 17.83,
                'style' => function (Style $style) {
                    $style->getFont()->setBold(true);
                },
            ],
            [
                'description' => 'Patient',
                'visibility' => in_array('resident', $filters['columnSettings']),
                'value' => fn($row) => $row->resident_last_name . ', ' . $row->resident_first_name,
                'width' => 22.33,
                'style' => function (Style $style) {
                    $style->getFont()->setBold(true);
                },
            ],
            [
                'description' => 'Patient ID',
                'visibility' => true,
                'value' => fn($row) => $row->import_resident_id,
                'width' => 13.17,
                'style' => function (Style $style) {
                    $style->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                },
            ],
            [
                'description' => 'Detail',
                'visibility' => in_array('detail', $filters['columnSettings']),
                'value' => function ($row) {
                    if ($row->workflow_description) {
                        return $row->workflow_description;
                    }
                    if (!$row->balance_deleted_at) {
                        return $row->payer_desc;
                    }
                    return '';
                },
                'width' => 19.67,
                'style' => function (Style $style) {
                },
            ],
            [
                'description' => "Task" . PHP_EOL . "(click below to open the Task)",
                'visibility' => in_array('task', $filters['columnSettings']),
                'value' => fn($row) => strip_tags($row->task_name),
                'width' => 44.67,
                'style' => function (Style $style) {
                    $style->getFont()->setBold(true);
                    $style->getFont()->getColor()->setARGB('000563c1');
                },
            ],
            [
                'description' => 'How to do this Task',
                'visibility' => in_array('description', $filters['columnSettings']),
                'value' => fn($row) => str_replace("<br />", PHP_EOL, str_replace('&', '&amp;', $row->task_description)),
                'width' => 34.17,
                'style' => function (Style $style) {
                },
            ],
            [
                'description' => 'Status',
                'visibility' => in_array('status_code', $filters['columnSettings']),
                'value' => fn($row) => strtoupper($row->task_status_name),
                'width' => 13.83,
                'style' => function (Style $style) {
                    $style->getFont()->setBold(true);
                    $style->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $style->getFont()->getColor()->setARGB('00FFFFFF');
                },
            ],
            [
                'description' => 'Due date',
                'visibility' => in_array('due_date', $filters['columnSettings']),
                'value' => fn($row) => $row->task_due_date ? date('m/d/Y', strtotime($row->task_due_date)) : '-',
                'width' => 13,
                'style' => function (Style $style) {
                    $style->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                },
            ],
            [
                'description' => 'AR ($)',
                'visibility' => in_array('total', $filters['columnSettings']),
                'value' => fn($row) => number_format($row->balance_total, 2) ?: 0,
                'width' => 13.83,
                'style' => function (Style $style) {
                    $style->getFont()->setBold(true);
                    $style->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                },
            ],
        ];

        foreach($headers as $bucket_name => $date) {
            $columns[] = [
                'description' => ucfirst(str_replace('_', ' ', $bucket_name)).($bucket_name !== 'bucket_690' ? '' : '+').PHP_EOL.$date,
                'visibility' => in_array($bucket_name, $filters['columnSettings']),
                'value' => fn($row) => ($row->{'balance_'.$bucket_name} != 0 ? $row->{'balance_'.$bucket_name} : 0),
                'width' => 13.83,
                'style' => function (Style $style) {
                    $style->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                },
            ];
        }
        for ($i = 1; $i < 4; $i++) {
            $columns[] = [
                'description' => 'Note'.$i,
                'visibility' => true,
                'value' => function($row) use ($i) {
                    if ($row->notes && ($row->notes->count() >= $i)) {
                        $note = $row->notes->slice($i -1, 1)->first();
                        if (isset($note->note)) {
                            return Util::remove_tags($note->note);
                        }
                    }
                    return '';
                },
                'width' => 44,
                'style' => function (Style $style) {},
            ];
            $columns[] = [
                'description' => 'Note'.$i.' author',
                'visibility' => true,
                'value' => function($row) use ($i) {
                    if ($row->notes && ($row->notes->count() >= $i)) {
                        $note = $row->notes->slice($i -1, 1)->first();
                        if (($note->category === 'Resident Notes' || $note->category === 'Balance Notes')) {
                            return $note->first_name." ".$note->last_name;
                        }
                        return $note->created_by;
                    }
                    return '';
                },
                'width' => 29.5,
                'style' => function (Style $style) {},
            ];
            $columns[] = [
                'description' => 'Note'.$i.' type',
                'visibility' => true,
                'value' => function($row) use ($i, $headers) {
                    if ($row->notes && ($row->notes->count() >= $i)) {
                        $note = $row->notes->slice($i -1, 1)->first();
                        $result = $note->category;
                        if ($note->category === 'Bucket Notes') {
                            $result .= " (".$headers[$note->bucket_name_current].")";
                        }
                        return $result;
                    }
                    return '';
                },
                'width' => 12.33,
                'style' => function (Style $style) {},
            ];
            $columns[] = [
                'description' => 'Note'.$i.' date',
                'visibility' => true,
                'value' => function($row) use ($i) {
                    if ($row->notes && ($row->notes->count() >= $i)) {
                        $note = $row->notes->slice($i -1, 1)->first();
                        return ($note->created_at ? date('n/j/Y H:i', strtotime($note->created_at)) : '');
                    }
                    return '';
                },
                'width' => 20.17,
                'style' => function (Style $style) {},
            ];
        }

        return $columns;
    }

    public static function styleSheet($getColumn, $event, $data, $visibleColumns, $headers_last_no): void {
        $sheet = $event->sheet;
        $delegate = $sheet->getDelegate();
        $totalRows = $delegate->getHighestRow();
        $delegate->getStyle('A1')->getFont()->setBold(true);
        $delegate->getStyle('A1')->getFont()->setSize(18);
        $delegate->getStyle('A2')->getFont()->setSize(12);
        $delegate->getStyle('H1')->getFont()->setUnderline(true);
        $delegate->getStyle('H1')->getFont()->setColor(new Color(Color::COLOR_BLUE));
        foreach ($visibleColumns as $visibleColumn) {
            $column = $getColumn($sheet, $visibleColumn['description'], $headers_last_no);
            if($column === null) continue;
            $delegate->getColumnDimension($column)->setWidth($visibleColumn['width']);
            $style = $delegate->getStyle($column.($headers_last_no + 1).':'.$column.$totalRows);
            $visibleColumn['style']($style);
        }
        $headerStyles = [
            'font' => [
                'bold' => true,
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'wrapText' => true,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => [
                    'argb' => '00EDF1F7'
                ]
            ]
        ];
        $delegate->getStyle('A'.$headers_last_no.':'. $delegate->getHighestColumn().$headers_last_no)->applyFromArray($headerStyles);
        $assignedTo = $getColumn($sheet, 'Assigned to', $headers_last_no);
        $task = $getColumn($sheet, 'click below to open the Task', $headers_last_no);
        $status = $getColumn($sheet, 'Status', $headers_last_no);
        $dueDate = $getColumn($sheet, 'Due date', $headers_last_no);
        $ar = $getColumn($sheet, 'AR ($)', $headers_last_no);
        $id = $getColumn($sheet, 'ID', $headers_last_no);
        $how = $getColumn($sheet, 'How to do this Task', $headers_last_no);
        $bucketColumns = ['Current', 'Bucket 30', 'Bucket 60', 'Bucket 90', 'Bucket 120', 'Bucket 150', 'Bucket 180', 'Bucket 210', 'Bucket 240', 'Bucket 270', 'Bucket 300', 'Bucket 330', 'Bucket 360', 'Bucket 390', 'Bucket 420', 'Bucket 450', 'Bucket 480', 'Bucket 510', 'Bucket 540', 'Bucket 570', 'Bucket 600', 'Bucket 630', 'Bucket 660', 'Bucket 690+'];
        $buckets = array();
        foreach ($bucketColumns as $bucketColumn) {
            $bucket = $getColumn($sheet, $bucketColumn, $headers_last_no);
            if ($bucket) $buckets[$bucketColumn] = $bucket;
        }

        $delegate->setAutoFilter('A4:'. $delegate->getHighestColumn().'4');
        $delegate->freezePane('A5');
        $delegate->freezePane($id.'5');
        $delegate->getRowDimension('4')->setRowHeight(41);
        $delegate->getStyle('A4:'. $delegate->getHighestColumn().'4')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        if ($assignedTo) $delegate->getColumnDimension($assignedTo)->setWidth(18);
        if ($task) $delegate->getColumnDimension($task)->setWidth(29);
        if ($status) $delegate->getColumnDimension($status)->setWidth(13);
        if ($dueDate) $delegate->getColumnDimension($dueDate)->setWidth(15);
        if ($ar) $delegate->getColumnDimension($ar)->setWidth(15);
        for ($i = ($headers_last_no + 1); $i <= $totalRows; $i++) {
            $item = $data['data'][$i - $headers_last_no - 1];
            $delegate->getRowDimension($i)->setRowHeight(15);
            if ($how) $delegate->getStyle($how.$i)->getAlignment()->setWrapText(false);
            if ($ar) $delegate->getStyle($ar.$i)->getNumberFormat()->setFormatCode('#.#0;-#.#0;-');
            if ($status) $delegate->getStyle($status.$i)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('00'.substr($item->task_status_color, 1));
            foreach ($bucketColumns as $bucketColumn) {
                if (array_key_exists($bucketColumn, $buckets)) {
                    $delegate->getStyle($buckets[$bucketColumn].$i)->getNumberFormat()->setFormatCode('#.#0;-#.#0;-');
                }
            }
        }
        $sheet->setSelectedCells('A1');
    }

    public static function getHeadingContents($exported_at, $visibleColumns): array {
        return [
            ['Task Inbox', '', '', '', '', '', '', 'Powered by ARproactive.com Workflows Automation'],
            ['Downloaded : ' . $exported_at . ' CST'],
            [''],
            array_column($visibleColumns, 'description'),
        ];
    }

    public static function getLogoCoordinate(): string {
        return 'J1';
    }
}
