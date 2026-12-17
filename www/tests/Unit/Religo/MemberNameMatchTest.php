<?php

namespace Tests\Unit\Religo;

use App\Services\Religo\MemberNameMatch;
use PHPUnit\Framework\TestCase;

class MemberNameMatchTest extends TestCase
{
    public function test_normalizes_whitespace_variants(): void
    {
        $this->assertTrue(MemberNameMatch::namesEquivalent('大和田和学', '大和田　和学'));
        $this->assertTrue(MemberNameMatch::namesEquivalent(' 大和田 和学 ', '大和田和学'));
    }
}