<?php

namespace Tests\Unit;

use App\Support\CsvFormulaGuard;
use PHPUnit\Framework\TestCase;

class CsvFormulaGuardTest extends TestCase
{
    public function test_formula_like_text_is_neutralized_without_changing_numbers(): void
    {
        $this->assertSame("'=1+1", CsvFormulaGuard::sanitize('=1+1'));
        $this->assertSame("'  @SUM(A1:A2)", CsvFormulaGuard::sanitize('  @SUM(A1:A2)'));
        $this->assertSame(125, CsvFormulaGuard::sanitize(125));
    }
}
