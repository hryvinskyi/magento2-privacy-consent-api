<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\PrivacyConsentApi\Test\Unit\Api\Data;

use Hryvinskyi\PrivacyConsentApi\Api\Data\ConsentAction;
use Hryvinskyi\PrivacyConsentApi\Api\Data\IpMode;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class StoredValuesTest extends TestCase
{
    /**
     * Every closed set whose values are stored, with the exact values a stored row or setting may hold
     *
     * @return array<string, array{class-string<\BackedEnum>, list<string>}>
     */
    public static function storedSets(): array
    {
        return [
            'journal actions' => [ConsentAction::class, ['given', 'withdrawn']],
            'journal address modes' => [IpMode::class, ['anonymised', 'full', 'none']],
        ];
    }

    /**
     * @param class-string<\BackedEnum> $set
     * @param list<string> $expected
     */
    #[DataProvider('storedSets')]
    public function testTheStoredValuesOfEachSetAreExactlyThePublishedOnes(string $set, array $expected): void
    {
        $values = array_map(static fn (\BackedEnum $case): int|string => $case->value, $set::cases());

        self::assertEqualsCanonicalizing($expected, $values);
    }
}
