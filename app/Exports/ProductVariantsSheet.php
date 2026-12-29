<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;

class ProductVariantsSheet extends DefaultValueBinder implements
    FromQuery,
    WithMapping,
    WithHeadings,
    WithStrictNullComparison,
    WithCustomValueBinder,
    WithEvents,
    WithTitle
{
    private $relation;
    private $labelField;
    private $sheetTitle;
    private $variantHeading;

    public function __construct(
        string $relation,
        string $labelField,
        string $sheetTitle,
        string $variantHeading
    ) {
        $this->relation = $relation;
        $this->labelField = $labelField;
        $this->sheetTitle = $sheetTitle;
        $this->variantHeading = $variantHeading;
    }

    public function query()
    {
        // Usa la relación many-to-many declarada en Product.
        // No excluye productos por precio, stock, marca, etc.
        return Product::query()
            ->select(['products.id', 'products.name'])
            ->whereHas($this->relation)
            ->with($this->relation)
            ->orderBy('products.id');
    }

    public function headings(): array
    {
        return [
            'ID COMPACT',
            'PRODUCTO',
            'ID ' . $this->variantHeading,
            $this->variantHeading,
        ];
    }

    public function map($product): array
    {
        return $product->getRelation($this->relation)
            ->unique('id')
            ->sortBy($this->labelField, SORT_NATURAL | SORT_FLAG_CASE)
            ->map(function ($variant) use ($product) {
                $label = $variant->getAttribute($this->labelField);

                return [
                    (int) $product->id,
                    $product->name,
                    (int) $variant->id,
                    $label === null ? null : (string) $label,
                ];
            })
            ->values()
            ->all();
    }

    public function bindValue(Cell $cell, $value): bool
    {
        if (is_string($value)) {
            $cell->setValueExplicit($value, DataType::TYPE_STRING);
            return true;
        }

        return parent::bindValue($cell, $value);
    }

    public function title(): string
    {
        return $this->sheetTitle;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $sheet->freezePane('A2');
                $sheet->getRowDimension(1)->setRowHeight(29);
                $sheet->getStyle('A1:D1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'color' => ['rgb' => 'FFFFFF'],
                        'size' => 10,
                    ],
                    'fill' => [
                        'fillType' => 'solid',
                        'startColor' => ['rgb' => '0D202E'],
                    ],
                    'alignment' => [
                        'vertical' => 'center',
                        'wrapText' => true,
                    ],
                ]);

                foreach (['A' => 14, 'B' => 56, 'C' => 16, 'D' => 36] as $column => $width) {
                    $sheet->getColumnDimension($column)->setWidth($width);
                }

                $lastRow = $sheet->getHighestDataRow();
                if ($lastRow > 1) {
                    $sheet->setAutoFilter('A1:D' . $lastRow);
                }
            },
        ];
    }
}
