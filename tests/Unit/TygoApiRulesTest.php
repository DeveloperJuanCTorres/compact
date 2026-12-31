<?php
namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Services\Tygo\ApiRules;

class TygoApiRulesTest extends TestCase
{
    public function test_months_cross_year(): void
    {
        $this->assertSame([
            ['month'=>'2026-12','from'=>'2026-12-28','to'=>'2026-12-31'],
            ['month'=>'2027-01','from'=>'2027-01-01','to'=>'2027-01-03'],
        ],ApiRules::months('2026-12-28','2027-01-03','2027-01-03'));
    }
    public function test_reject_future(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        ApiRules::months('2026-12-01','2027-01-01','2026-12-31');
    }
    public function test_reject_invalid_date(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        ApiRules::months('2026-02-30','2026-03-01','2026-12-31');
    }
    public function test_search_multiword_accent_and_code(): void
    {
        $this->assertTrue(ApiRules::matches('proteccion BONCTM',['Protección corporal','BONCTM']));
        $this->assertFalse(ApiRules::matches('talla xl',['Talla M','Blusa']));
        $this->assertFalse(ApiRules::matches('%',['Blusa']));
    }
    public function test_sunat_status(): void
    {
        $this->assertTrue(ApiRules::acceptedStatus('Documento Aceptado Por SUNAT'));
        $this->assertFalse(ApiRules::acceptedStatus('Documento no aceptado por SUNAT'));
        $this->assertFalse(ApiRules::acceptedStatus('-'));
    }
    public function test_token_shape(): void
    {
        $this->assertTrue(ApiRules::validToken('tygoc_'.str_repeat('a',64)));
        $this->assertFalse(ApiRules::validToken('tygoc_'.str_repeat('a',63)));
        $this->assertFalse(ApiRules::validToken('x|'.str_repeat('a',64)));
    }
}
