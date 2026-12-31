<?php
namespace Tests\Unit;
use App\Services\Tygo\RfqRules;
use PHPUnit\Framework\TestCase;

class TygoRfqRulesTest extends TestCase
{
    public function test_eligible_product_and_blocked_inconsistent_stock(): void {
        $row=['alert'=>true,'identity_ambiguous'=>false,'stock'=>0,'minimum'=>4,'suggested'=>5];
        $this->assertTrue(RfqRules::eligible($row));
        foreach ([['stock'=>-1],['minimum'=>0],['identity_ambiguous'=>true],['alert'=>false],['suggested'=>null],['suggested'=>0]] as $change)
            $this->assertFalse(RfqRules::eligible(array_replace($row,$change)));
    }
    public function test_minimum_rounds_up_and_has_limit(): void {
        $this->assertSame(1,RfqRules::minimumQuantity(null));
        $this->assertSame(5,RfqRules::minimumQuantity('4.25'));
        $this->expectException(\InvalidArgumentException::class);
        RfqRules::minimumQuantity('1000000000.1');
    }
    public function test_status_transitions_and_unique_number(): void {
        $this->assertTrue(RfqRules::allowed('borrador','preparar'));
        $this->assertFalse(RfqRules::allowed('borrador','enviar_manual'));
        $this->assertTrue(RfqRules::allowed('lista','enviar_manual'));
        $this->assertFalse(RfqRules::allowed('cancelada','preparar'));
        $this->assertFalse(RfqRules::allowed('enviada','enviar_manual'));
        $this->assertSame('SC-2026-000001',RfqRules::number(1,'2026'));
    }
}
