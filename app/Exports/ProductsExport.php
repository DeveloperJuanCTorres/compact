<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class ProductsExport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            new ProductsCatalogSheet(),
            new ProductVariantsSheet('sizes', 'talla', 'Tallas', 'TALLA'),
            new ProductVariantsSheet('colors', 'name', 'Colores', 'COLOR'),
        ];
    }
}
