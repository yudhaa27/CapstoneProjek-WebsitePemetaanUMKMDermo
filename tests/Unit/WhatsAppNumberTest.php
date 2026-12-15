<?php

namespace Tests\Unit;

use App\Support\WhatsAppNumber;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class WhatsAppNumberTest extends TestCase
{
    #[DataProvider('phoneNumbers')]
    public function test_it_normalizes_supported_numbers(?string $input, ?string $expected): void
    {
        $this->assertSame($expected, WhatsAppNumber::normalize($input));
    }

    public static function phoneNumbers(): array
    {
        return [
            'local mobile' => ['081234567890', '6281234567890'],
            'country code with plus' => ['+6281234567890', '6281234567890'],
            'country code without plus' => ['6281234567890', '6281234567890'],
            'international separators' => [' (+62) 812-3456.7890 ', '6281234567890'],
            'unicode separators' => ["0812\u{00A0}3456\u{2011}7890", '6281234567890'],
            'internal zeros preserved' => ['0812-0000-0987', '6281200000987'],
            'international landline' => ['+62 (354) 123456', '62354123456'],
            'explicit foreign country code' => ['+1 (202) 555-0100', '12025550100'],
            'missing' => [null, null],
            'blank' => ['', null],
            'only separators' => [' . - () ', null],
            'letters' => ['0812abcd34567890', null],
            'multiple numbers' => ['081234567890 / 081345678901', null],
            'extra plus' => ['++6281234567890', null],
            'local trunk after country code' => ['+62081234567890', null],
            'without prefix' => ['81234567890', null],
            'too short' => ['081234', null],
            'too long' => ['6281234567890123', null],
        ];
    }
}
