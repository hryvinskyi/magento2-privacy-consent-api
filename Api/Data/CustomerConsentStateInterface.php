<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\PrivacyConsentApi\Api\Data;

/**
 * Where a customer stands with one consent: the consent and the customer's latest record of it
 *
 * @api
 */
interface CustomerConsentStateInterface
{
    /**
     * Get the consent
     *
     * @return ConsentInterface
     */
    public function getConsent(): ConsentInterface;

    /**
     * Get the customer's latest record of the consent
     *
     * @return ConsentRecordInterface|null Null when the customer never gave or withdrew it
     */
    public function getLatestRecord(): ?ConsentRecordInterface;

    /**
     * Get the number of the version the latest record names
     *
     * @return int|null Null without a latest record, or when it names no version
     */
    public function getVersionNumber(): ?int;

    /**
     * Whether the customer may withdraw the consent: it is optional and their latest record of it is "given"
     *
     * @return bool
     */
    public function canWithdraw(): bool;
}
