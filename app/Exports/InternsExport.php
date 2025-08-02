<?php

namespace App\Exports;

use App\Models\Intern;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

class InternsExport implements FromCollection, WithHeadings, WithEvents
{
    public function collection()
    {
        return Intern::with('service')->get()->map(function ($intern) {
            return [
                $intern->id,
                $intern->firstName,
                $intern->lastName,
                $intern->age,
                $intern->cin,
                $intern->phone,
                $intern->address,
                $intern->school,
               $intern->service ? $intern->service->nom : 'Non attribué',
                $intern->startDate,
                $intern->endDate,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'ID',
            'Prénom',
            'Nom',
            'Âge',
            'CIN',
            'Téléphone',
            'Adresse',
            'École',
            'Service',
            'Date de début',
            'Date de fin',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $dateTime = now()->format('Y-m-d H:i:s');
                $event->sheet->insertNewRowBefore(1, 3);
                $event->sheet->setCellValue('A1', "Exporter en: $dateTime");
                $event->sheet->mergeCells('A1:K3');
                $event->sheet->getStyle('A1')->getAlignment()->setHorizontal('right');

                $logoPath = public_path('images/suninternship.png');
                if (file_exists($logoPath)) {
                    $drawing = new Drawing();
                    $drawing->setPath($logoPath);
                    $drawing->setCoordinates('A1');
                    $drawing->setHeight(55);
                    $drawing->setWorksheet($event->sheet->getDelegate());
                }

                $columnIndex = 1;
                foreach ($this->headings() as $label) {
                    $cell = Coordinate::stringFromColumnIndex($columnIndex) . '4';
                    $event->sheet->setCellValue($cell, $label);
                    $columnIndex++;
                }

                $event->sheet->getStyle('A4:K4')->getFont()->setBold(true);
            }
        ];
    }
}
