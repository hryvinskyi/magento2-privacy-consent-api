<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\PrivacyConsentApi\Api;

/**
 * Every form registered as able to show consents
 *
 * @api
 */
interface FormListInterface
{
    /**
     * Get every registered form
     *
     * @return array<string, FormProviderInterface> Keyed by form code
     */
    public function getAll(): array;

    /**
     * Whether a form with the code is registered
     *
     * @param string $code
     * @return bool
     */
    public function has(string $code): bool;
}
