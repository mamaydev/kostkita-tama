<?php

namespace Tests\Unit\Support;

use App\Support\WhatsappNumber;
use PHPUnit\Framework\TestCase;

class WhatsappNumberTest extends TestCase
{
    public function test_numbers_are_normalized_to_the_62_prefix_used_by_wa_me(): void
    {
        $this->assertSame('6281234567890', WhatsappNumber::normalize('0812-3456-7890'));
        $this->assertSame('6281234567890', WhatsappNumber::normalize('+62 812 3456 7890'));
        $this->assertSame('6281234567890', WhatsappNumber::normalize('81234567890'));
        $this->assertNull(WhatsappNumber::normalize(''));
        $this->assertNull(WhatsappNumber::normalize('bukan-nomor'));
    }

    public function test_only_normalized_indonesian_numbers_are_valid(): void
    {
        $this->assertTrue(WhatsappNumber::isValid('6281234567890'));
        $this->assertFalse(WhatsappNumber::isValid('081234567890'));
        $this->assertFalse(WhatsappNumber::isValid('62812'));
        $this->assertFalse(WhatsappNumber::isValid(null));
    }
}
