<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\PrivacyConsentApi\Api;

use Hryvinskyi\PrivacyConsentApi\Api\Data\IpMode;

/**
 * The privacy consent settings of a store view
 *
 * Every package of the suite reads the configuration through this contract.
 *
 * @api
 */
interface ConsentConfigInterface
{
    /**
     * Whether the store view shows consent boxes and checks them
     *
     * A disabled store view shows no box, refuses no submission and records nothing.
     *
     * @param int $storeId Store view id
     * @return bool
     */
    public function isEnabled(int $storeId): bool;

    /**
     * How much of the client's address the store view's journal records keep
     *
     * @param int $storeId Store view id
     * @return IpMode The stored mode; a stored value that is not a mode reads as Anonymised
     */
    public function getIpMode(int $storeId): IpMode;
}
