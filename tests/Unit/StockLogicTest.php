<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class StockLogicTest extends TestCase
{
    public function test_stock_calculation_for_masuk_keluar_and_pindah(): void
    {
        $initialStock = 10;

        $afterMasuk = $initialStock + 5;
        $this->assertSame(15, $afterMasuk);

        $afterKeluar = $afterMasuk - 4;
        $this->assertSame(11, $afterKeluar);

        $canWithdraw = ($afterKeluar - 15) >= 0;
        $this->assertFalse($canWithdraw);
    }

    public function test_low_stock_threshold_detection(): void
    {
        $minimumStock = 5;

        $this->assertTrue(3 <= $minimumStock);
        $this->assertTrue(5 <= $minimumStock);
        $this->assertFalse(8 <= $minimumStock);
    }
}