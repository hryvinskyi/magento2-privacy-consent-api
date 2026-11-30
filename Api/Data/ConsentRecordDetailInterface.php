<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\PrivacyConsentApi\Api\Data;

/**
 * A journal record with what a reader needs to understand it without looking anything else up
 *
 * @api
 */
interface ConsentRecordDetailInterface
{
    /**
     * Get the record
     *
     * @return ConsentRecordInterface
     */
    public function getRecord(): ConsentRecordInterface;

    /**
     * Get the title of the record's consent
     *
     * @return string The consent's current title, or the record's consent code when the record names no consent
     */
    public function getConsentTitle(): string;

    /**
     * Get the number of the consent version the record names
     *
     * @return int|null Null for an imported record, which names no version
     */
    public function getVersionNumber(): ?int;
}
