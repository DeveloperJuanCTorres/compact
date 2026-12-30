<?php

namespace App\Support;

class CompactOrderStatus
{
    public static function payment($status): array
    {
        switch (strtoupper(trim((string) $status))) {
            case 'PAID': return ['label' => 'Pago confirmado', 'class' => 'success'];
            case 'PENDING': return ['label' => 'Pago pendiente', 'class' => 'warning'];
            default:
                $label = trim((string) $status);
                return ['label' => $label === '' ? 'Pago sin estado' : $label, 'class' => 'neutral'];
        }
    }

    public static function fulfillment($status): array
    {
        switch (strtolower(trim((string) $status))) {
            case 'pending': return ['label' => 'Pendiente de preparación', 'class' => 'neutral', 'step' => 0];
            case 'preparing': return ['label' => 'En preparación', 'class' => 'warning', 'step' => 1];
            case 'shipped': return ['label' => 'Enviado', 'class' => 'info', 'step' => 2];
            case 'delivered': return ['label' => 'Entregado', 'class' => 'success', 'step' => 3];
            case 'cancelled': return ['label' => 'Envío cancelado', 'class' => 'danger', 'step' => 0];
            default:
                $label = trim((string) $status);
                return ['label' => $label === '' ? 'Aún sin información de envío' : $label, 'class' => 'neutral', 'step' => 0];
        }
    }

    public static function paid($status): bool
    {
        return strtoupper(trim((string) $status)) === 'PAID';
    }
}
