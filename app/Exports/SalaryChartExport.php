<?php
namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SalaryChartExport implements FromArray, WithHeadings, WithEvents, WithStyles, WithColumnWidths
{
    protected $payslips;
    protected $netSalary;
    protected $netSalaryInWords;

    const FIXED_WALL_STREET_FEE = 25;
    const FIXED_WALL_MONTHLY_FEE = 100;

    public function __construct($payslips, $netSalary, $netSalaryInWords)
    {
        $this->payslips = $payslips;
        $this->netSalary = $netSalary;
        $this->netSalaryInWords = $netSalaryInWords;
    }

    public function array(): array
    {
        $data = [];

        foreach ($this->payslips as $salary) {
            $payslipMeta = $salary->meta->pluck('meta_value', 'meta_key')->toArray();
            $employee = $salary->employee;
            $fields = $employee?->meta_fields;
            $bank = $employee?->bank;

            $data[] = [
                $fields['labour_card_no'] ?? $employee->employment_id ??  $payslipMeta['labour_card_no'] ?? $payslipMeta['employment_id'] ?? 'N/A',
                $employee->full_name ?? $payslipMeta['employee_name'] ?? '',
                $bank->name ?? $payslipMeta['employee_name'] ?? '',
                $fields['iban_num'] ??  $fields['account_number'] ?? $payslipMeta['iban_num'] ?? $payslipMeta['account_number'] ?? '',
                '', // Income Fixed
                '', // Income Variable
                $payslipMeta['net_salary'] ?? '',
                !empty($payslipMeta['total_deductions']) ? abs($payslipMeta['total_deductions']) : '',
            ];
        }

        $count = $this->payslips->count();
        $monthlyFees = $count * self::FIXED_WALL_MONTHLY_FEE;
        $vat = ($monthlyFees + self::FIXED_WALL_STREET_FEE) * 0.05;

        $data[] = []; // spacing row
        $data[] = ['', '', '', '', '', '', '', ''];
        $data[] = ['', '', '', '', '', '', '', ''];
        $data[] = ['Wallstreet monthly fees: ', '', '', '', '', '', self::FIXED_WALL_STREET_FEE, ''];
        $data[] = ['Wall street Monthly fees per employee: ', '', '', '', '', '', $monthlyFees, ''];
        $data[] = ['VAT: ', '', '', '', '', '', round($vat, 2), ''];
        $data[] = ['Total: ' , '', '', '', '', '', $this->netSalary, ''];
        $data[] = ['To be transfered to Wall Street Bank account Emirates NBD (ENBD) Account number AE740260001011502130003 ' , '', '', '', '', '', '', ''];

        return $data;
    }

    public function headings(): array
    {
        return [
            'Employee ID',
            'Name',
            'Routing Agent (Bank Name)',
            'Mode of Payment (IBAN/Account)',
            'Income Fixed',
            'Income Variable',
            'Income Total',
            'Days on Leave',
        ];
    }

    public function styles(Worksheet $sheet)
    {


        $rows = count($this->payslips);
        $footerStartRow = $rows + 4;

        return [
            1 => ['font' => ['bold' => true]], // header
            $footerStartRow     => ['font' => ['bold' => true]],
            $footerStartRow + 1 => ['font' => ['bold' => true]],
            $footerStartRow + 2 => ['font' => ['bold' => true]],
            $footerStartRow + 3 => ['font' => ['bold' => true]],
            $footerStartRow + 4 => ['font' => ['bold' => true]],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 20,
            'B' => 25,
            'C' => 35,
            'D' => 35,
            'E' => 15,
            'F' => 20,
            'G' => 20,
            'H' => 15,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $rowCount = count($this->payslips);

                // Footer Styling
                $footerRow1 = $rowCount + 4;
                $footerRow2 = $footerRow1 + 1;
                $footerRow3 = $footerRow2 + 1;
                $footerRow4 = $footerRow3 + 1;
                $footerRow5 = $footerRow4 + 1;

                $footerRows = [$footerRow1, $footerRow2, $footerRow3, $footerRow4];



                foreach ($footerRows as $row) {
                    $sheet->mergeCells("A{$row}:F{$row}");
                    $sheet->getStyle("A{$row}:H{$row}")->applyFromArray([
                        'fill' => [
                            'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                            'color' => ['rgb' => 'F2F2F2'],
                        ],
                        'font' => ['bold' => true],
                        'alignment' => [
                            'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT,
                        ],
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                                'color' => ['rgb' => 'CCCCCC'],
                            ],
                        ]
                    ]);
                    $sheet->getStyle("H{$row}")->getAlignment()->setHorizontal('right');
                }

                // Full Row merge
                $sheet->mergeCells("A{$footerRow5}:H{$footerRow5}");
                $sheet->getStyle("A{$footerRow5}:H{$footerRow5}")->applyFromArray([
                    'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'color' => ['rgb' => 'FFC000'],
                    ],
                    'font' => ['bold' => true, 'size' => 14],
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color' => ['rgb' => 'CCCCCC'],
                        ],
                    ]
                ]);

                // Header Styling
                $sheet->getStyle('A1:H1')->applyFromArray([
                    'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'color' => ['rgb' => 'D9E1F2'], // Light blue
                    ],
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                        'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                        'wrapText'   => true,
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color' => ['rgb' => 'AAAAAA'],
                        ],
                    ],
                    'font' => [
                        'bold' => true,
                        'color' => ['rgb' => '000000'],
                    ]
                ]);

                // Apply border to all data rows (A2 to H{last data row})
                $dataRowEnd = $rowCount + 1;
                $sheet->getStyle("A2:H{$dataRowEnd}")->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color' => ['rgb' => 'DDDDDD'],
                        ],
                    ],
                ]);
            }
        ];
    }
}
