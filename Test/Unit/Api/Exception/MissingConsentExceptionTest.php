<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\PrivacyConsentApi\Test\Unit\Api\Exception;

use Hryvinskyi\PrivacyConsentApi\Api\Exception\MissingConsentException;
use PHPUnit\Framework\TestCase;

class MissingConsentExceptionTest extends TestCase
{
    public function testTheRefusalAsksForEveryMissingConsentByTitleInOneTranslatableSentence(): void
    {
        $refusal = new MissingConsentException(['Privacy Policy', 'Terms of Sale']);

        self::assertSame('Please accept: Privacy Policy, Terms of Sale.', $refusal->getMessage());
        self::assertSame('Please accept: %1.', $refusal->getRawMessage());
    }
}
