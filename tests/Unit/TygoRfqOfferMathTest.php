<?php
namespace Tests\Unit;
use App\Services\Tygo\RfqOfferMath;
use PHPUnit\Framework\TestCase;

class TygoRfqOfferMathTest extends TestCase {
    public function test_tax_excluded_and_line_freight(): void {
        $v=RfqOfferMath::calculate(5,'10','sin','18','2.50');
        $this->assertSame('50.00',$v['net']);
        $this->assertSame('9.00',$v['tax']);
        $this->assertSame('61.50',$v['total']);
    }
    public function test_tax_included_is_not_added_twice(): void {
        $v=RfqOfferMath::calculate(5,'12','incluido','18','0');
        $this->assertSame('50.85',$v['net']);
        $this->assertSame('9.15',$v['tax']);
        $this->assertSame('60.00',$v['total']);
    }
    public function test_rounding_and_zero_rate(): void {
        $v=RfqOfferMath::calculate(1,'0.005','sin','0','0');
        $this->assertSame('0.01',$v['total']);
        $this->assertSame('0.00',$v['tax']);
        $this->assertTrue(RfqOfferMath::comparable('5.0000','5'));
        $this->assertFalse(RfqOfferMath::comparable('4','5'));
        $this->assertFalse(RfqOfferMath::comparable('0','0'));
    }
    public function test_rejects_excessive_amount(): void {
        $this->expectException(\InvalidArgumentException::class);
        RfqOfferMath::calculate(1000000000,'100000000','sin','18','0');
    }
    public function test_rejects_negative_rate(): void {
        $this->expectException(\InvalidArgumentException::class);
        RfqOfferMath::calculate(1,'10','sin','-1','0');
    }
}
