<?php

return [
    'company' => 'Compact Seguridad',
    'timezone' => 'America/Lima',
    'orders_currency' => 'PEN',
    'paid_statuses' => ['PAID'],
    'max_token_days' => 365,
    'scopes' => [
        'status.read', 'ventas.read', 'compras.read', 'stock.read',
        'proveedores.read', 'cotizaciones.read', 'pedidos.read', 'pedidos.alertas',
    ],
];
