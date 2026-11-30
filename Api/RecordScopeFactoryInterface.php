<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\PrivacyConsentApi\Api;

use Hryvinskyi\PrivacyConsentApi\Api\Data\RecordScopeInterface;

/**
 * Creates the scopes that select a subject's journal records, refusing every value a scope cannot hold
 *
 * @api
 */
interface RecordScopeFactoryInterface
{
    /**
     * Create the scope of a customer's records, in every store view
     *
     * @param int $customerId
     * @return RecordScopeInterface
     * @throws \InvalidArgumentException When the id is below 1
     */
    public function forCustomer(int $customerId): RecordScopeInterface;

    /**
     * Create the scope of an e-mail address's records that name no customer
     *
     * @param string $email E-mail address; trimmed and lower-cased
     * @param list<int> $storeIds Store views the scope is limited to
     * @param bool $withRecordsOfDeletedStores Whether records whose store view was deleted are covered too
     * @return RecordScopeInterface
     * @throws \InvalidArgumentException When the address is empty after trimming, or a store view id is negative
     */
    public function forEmail(string $email, array $storeIds, bool $withRecordsOfDeletedStores): RecordScopeInterface;
}
