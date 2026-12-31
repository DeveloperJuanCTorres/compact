<?php
namespace App\Services\Tygo;

/** Reglas de negocio sin efectos secundarios; cantidades en unidades completas. */
final class RfqRules
{
    public const STATUS=['borrador'=>'Borrador','lista'=>'Lista para enviar','enviada'=>'Enviada (registro manual)','cancelada'=>'Cancelada'];
    public static function eligible(array $row): bool {
        return ($row['alert']??false) && !($row['identity_ambiguous']??true)
            && (float)($row['stock']??-1)>=0 && (float)($row['minimum']??0)>0
            && isset($row['suggested']) && (float)$row['suggested']>0;
    }
    public static function minimumQuantity($min): int {
        $qty=max(1,ceil((float)$min));
        if ($qty>1000000000) throw new \InvalidArgumentException('Mínimo de pedido fuera del límite admitido.');
        return (int)$qty;
    }
    public static function allowed(string $state,string $action): bool {
        return in_array($action,match($state) {
            'borrador'=>['preparar','cancelar'],
            'lista'=>['enviar_manual','cancelar'],
            'enviada'=>['cancelar'],
            default=>[],
        },true);
    }
    public static function number(int $id,string $year): string {
        return sprintf('SC-%s-%06d',$year,$id);
    }
}
