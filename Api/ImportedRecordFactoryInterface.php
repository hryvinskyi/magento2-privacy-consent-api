<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\PrivacyConsentApi\Api;

use Hryvinskyi\PrivacyConsentApi\Api\Data\ConsentAction;
use Hryvinskyi\PrivacyConsentApi\Api\Data\ImportedRecordInterface;

/**
 * Creates records of an external consent journal for the import, refusing every value a record cannot hold
 *
 * An e-mail address is trimmed and lower-cased, and one that is empty after trimming reads as none.
 *
 * @api
 */
interface ImportedRecordFactoryInterface
{
    /**
     * Create one record to import
     *
     * @param string $importSource Name of the external journal
     * @param string $importRef The record's key in that journal
     * @param ConsentAction $action What the person did
     * @param string $consentCode Consent code the record is stored under
     * @param string $formCode Form the consent came through
     * @param int|null $storeId Store view, or null when there is none
     * @param \DateTimeImmutable $createdAt When the external journal stored it
     * @param int|null $customerId Customer account, or null for a guest
     * @param string|null $email E-mail address, or null
     * @param string|null $clientAddress Raw client address, or null
     * @param bool $unverified Whether the record claims the consent without proof a box was shown
     * @return ImportedRecordInterface
     * @throws \InvalidArgumentException When the source is empty or longer than 32 characters, the ref is empty or
     *     longer than 64 characters, the customer id is below 1, or the address is longer than 255 characters
     */
    public function create(
        string $importSource,
        string $importRef,
        ConsentAction $action,
        string $consentCode,
        string $formCode,
        ?int $storeId,
        \DateTimeImmutable $createdAt,
        ?int $customerId,
        ?string $email,
        ?string $clientAddress,
        bool $unverified
    ): ImportedRecordInterface;
}
