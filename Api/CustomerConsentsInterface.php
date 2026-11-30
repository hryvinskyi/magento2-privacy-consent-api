<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\PrivacyConsentApi\Api;

use Hryvinskyi\PrivacyConsentApi\Api\Data\CustomerConsentStateInterface;

/**
 * Where a customer stands with each consent of a store view
 *
 * @api
 */
interface CustomerConsentsInterface
{
    /**
     * Get the customer's state for each consent shown in the store view, in any form
     *
     * Only the records naming the customer are read; a record their e-mail address wrote naming no customer is never
     * theirs. Records imported from an external journal name no consent and are not among them.
     *
     * @param int $customerId
     * @param int $storeId Store view id
     * @return list<CustomerConsentStateInterface> Ordered by the consents' sort order, then by consent id
     */
    public function forCustomer(int $customerId, int $storeId): array;
}
