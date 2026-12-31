<?php
namespace App\Services\Tygo;

/** Importe comercial decimal sin cálculos de punto flotante. No emite comprobantes fiscales. */
final class RfqOfferMath {
    private static function fixed(string $value,int $scale,int $maxWhole): int {
        if(!preg_match('/^\d{1,10}(?:\.\d{1,'.$scale.'})?$/D',$value))
            throw new \InvalidArgumentException('Número decimal inválido.');
        $parts=explode('.',$value);
        $whole=(int)$parts[0];
        if($whole>$maxWhole) throw new \InvalidArgumentException('Importe fuera de rango.');
        $factor=10**$scale;
        $result=$whole*$factor+(int)str_pad($parts[1]??'', $scale,'0',STR_PAD_RIGHT);
        if($result>$maxWhole*$factor) throw new \InvalidArgumentException('Importe fuera de rango.');
        return $result;
    }
    private static function roundDiv(int $n,int $d): int { return intdiv($n+intdiv($d,2),$d); }
    private static function decimal(int $n,int $scale=2): string {
        $factor=10**$scale;
        return intdiv($n,$factor).'.'.str_pad((string)($n%$factor),$scale,'0',STR_PAD_LEFT);
    }
    public static function calculate(int $qty,string $price,string $mode,string $rate,string $extra): array {
        if($qty<1||$qty>1000000000||!in_array($mode,['sin','incluido'],true))
            throw new \InvalidArgumentException('Cantidad o modalidad inválida.');
        $p=self::fixed($price,4,100000000);
        $r=self::fixed($rate,2,100);
        $e=self::fixed($extra,2,100000000);
        // Límite previo a multiplicar: conserva enteros seguros y cantidades monetarias razonables.
        if($p>intdiv(100000000000000,$qty)) throw new \InvalidArgumentException('Importe de línea supera el límite permitido.');
        $base=self::roundDiv($p*$qty,100);
        if($mode==='incluido') {
            $net=self::roundDiv($base*10000,10000+$r);
            $tax=$base-$net;
        } else {
            $net=$base;
            $tax=self::roundDiv($net*$r,10000);
        }
        return ['unit_price'=>self::decimal($p,4),'tax_mode'=>$mode,'tax_rate'=>self::decimal($r),
            'net'=>self::decimal($net),'tax'=>self::decimal($tax),'extra_cost'=>self::decimal($e),
            'total'=>self::decimal($net+$tax+$e)];
    }
    public static function comparable($offered,$requested): bool {
        return (float)$offered>0 && (float)$offered===(float)$requested;
    }
}
