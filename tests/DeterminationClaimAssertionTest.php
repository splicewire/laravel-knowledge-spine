<?php

namespace Splicewire\Knowledge\Tests;

use PHPUnit\Framework\TestCase;
use Splicewire\Knowledge\Adjudication\Assertion;
use Splicewire\Knowledge\Determination\Adjudication\DeterminationClaim;

final class DeterminationClaimAssertionTest extends TestCase
{
    public function test_determination_claim_is_an_assertion_without_changing_positional_arguments(): void
    {
        $claim = new DeterminationClaim('dose', null, 'max-dose', 'lte', 7);

        self::assertInstanceOf(Assertion::class, $claim);
        self::assertSame('dose', $claim->facetPath);
        self::assertNull($claim->value);
        self::assertSame('max-dose', $claim->requirementKey);
        self::assertSame('lte', $claim->operator);
        self::assertSame(7, $claim->provenance);
    }

    public function test_default_operator_and_unqualified_provenance_stay_unchanged(): void
    {
        $claim = new DeterminationClaim('breed', 'Camargue', 'breed-stable');

        self::assertInstanceOf(Assertion::class, $claim);
        self::assertSame('eq', $claim->operator);
        self::assertNull($claim->provenance);
    }
}
