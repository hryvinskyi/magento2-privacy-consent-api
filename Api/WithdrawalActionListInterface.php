<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\PrivacyConsentApi\Api;

/**
 * Every registered withdrawal action
 *
 * @api
 */
interface WithdrawalActionListInterface
{
    /**
     * Get every registered withdrawal action
     *
     * @return array<string, WithdrawalActionInterface> Keyed by action code
     */
    public function getAll(): array;
}
