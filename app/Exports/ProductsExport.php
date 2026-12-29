<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class ProductsExport extends DefaultValueBinder implements
    FromQuery,
    WithMapping,
    WithHeadings,
    WithStrictNullComparison,
    WithCustomValueBinder,
    WithColumnFormatting,
    WithEvents,
    WithTitle
{
    public function query()
    {
        // Sin filtros de stock ni de liquidación. Las relaciones no eliminan
        // registros si falta una marca, categoría o subcategoría.
        return Product::query()
            ->select([
                'products.id',
                'products.name',
                'products.brand_id',
                'products.taxonomy_id',
                'products.subtaxonomy_id',
                'products.unidad_medida',
                'products.price',
                'products.stock',
                'products.cotizar',
                'products.liquidacion',
                'products.slug',
                'products.created_at',
                'products.updated_at',
            ])
            ->with(['brand', 'taxonomy', 'subtaxonomy'])
            ->orderBy('products.id');
    }

    public function headings(): array
    {
        return [
            'ID COMPACT',
            'PRODUCTO',
            'MARCA',
            'CATEGORÍA',
            'SUBCATEGORÍA',
            'UNIDAD DE MEDIDA',
            'PRECIO VENTA (S/)',
            'STOCK',
            'COTIZAR',
            'LIQUIDACIÓN',
            'SLUG',
            'FECHA CREACIÓN',
            'FECHA ACTUALIZACIÓN',
        ];
    }

    public function map($product): array
    {
        return [
            (int) $product->id,
            $product->name,
            optional($product->brand)->name,
            optional($product->taxonomy)->name,
            optional($product->subtaxonomy)->name,
            $product->unidad_medida,
            $product->price !== null ? (float) $product->price : null,
            $product->stock !== null ? (int) $product->stock : null,
            $product->cotizar !== null ? (int) $product->cotizar : null,
            $product->liquidacion !== null ? (int) $product->liquidacion : null,
            $product->slug,
            $product->created_at ? Date::dateTimeToExcel($product->created_at) : null,
            $product->updated_at ? Date::dateTimeToExcel($product->updated_at) : null,
        ];
    }

    // Conserva los nombres y demás campos textuales como texto literal,
    // aunque comiencen con "=" o parezcan números.
    public function bindValue(Cell $cell, $value): bool
    {
        if (is_string($value)) {
            $cell->setValueExplicit($value, DataType::TYPE_STRING);
            return true;
        }

        return parent::bindValue($cell, $value);
    }

    public function columnFormats(): array
    {
        return [
            'A' => '0',
            'G' => '#,##0.00',
            'H' => '0',
            'I' => '0',
            'J' => '0',
            'L' => 'yyyy-mm-dd hh:mm:ss',
            'M' => 'yyyy-mm-dd hh:mm:ss',
        ];
    }

    public function title(): string
    {
        return 'Productos';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $sheet->freezePane('A2');
                $sheet->getRowDimension(1)->setRowHeight(29);
                $sheet->getStyle('A1:M1')->applyFromArray([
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

                $widths = [
                    'A' => 14,
                    'B' => 56,
                    'C' => 23,
                    'D' => 28,
                    'E' => 28,
                    'F' => 21,
                    'G' => 20,
                    'H' => 13,
                    'I' => 13,
                    'J' => 16,
                    'K' => 48,
                    'L' => 25,
                    'M' => 25,
                ];

                foreach ($widths as $column => $width) {
                    $sheet->getColumnDimension($column)->setWidth($width);
                }

                $lastRow = $sheet->getHighestDataRow();
                if ($lastRow > 1) {
                    $sheet->setAutoFilter('A1:M' . $lastRow);
                }
            },
        ];
    }
}
