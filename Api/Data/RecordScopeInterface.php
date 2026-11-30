<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\PrivacyConsentApi\Api\Data;

/**
 * Which journal records belong to one subject
 *
 * Either the records of a customer id, in every store view; or the records of an e-mail address that name no
 * customer, within a set of store views and, optionally, the records whose store view was deleted. The finder, the
 * anonymiser and every lookup by subject take the same scope, so a caller states the subject once. A scope is a
 * value: only the scope factory creates one, and it never changes.
 *
 * @api
 */
interface RecordScopeInterface
{
    /**
     * Get the customer whose records the scope covers
     *
     * @return int|null Positive id for a customer scope, null for an e-mail scope
     */
    public function getCustomerId(): ?int;

    /**
     * Get the e-mail address whose records the scope covers; only records naming no customer match it
     *
     * @return string|null Trimmed, lower-case address for an e-mail scope, null for a customer scope
     */
    public function getEmail(): ?string;

    /**
     * Get the store views an e-mail scope is limited to
     *
     * @return list<int> Store view ids; empty for a customer scope, which covers every store view
     */
    public function getStoreIds(): array;

    /**
     * Whether an e-mail scope also covers the records whose store view was deleted
     *
     * @return bool False for a customer scope, which covers them anyway
     */
    public function coversRecordsOfDeletedStores(): bool;
}
