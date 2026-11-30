<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\PrivacyConsentApi\Api\Data;

/**
 * One row of the consent journal: a consent given or withdrawn by a subject through a form
 *
 * A record is evidence, so it is never updated, except when its subject is anonymised: the e-mail address and the
 * client address are then replaced and the anonymisation time is set. A record imported from an external journal
 * names no consent version.
 *
 * @api
 */
interface ConsentRecordInterface
{
    /**
     * Get the record's id
     *
     * @return int
     */
    public function getId(): int;

    /**
     * Get what the person did
     *
     * @return ConsentAction
     */
    public function getAction(): ConsentAction;

    /**
     * Get the id of the consent the record is about
     *
     * @return int|null Null for an imported record
     */
    public function getConsentId(): ?int;

    /**
     * Get the code of the consent as it was when the record was written
     *
     * @return string
     */
    public function getConsentCode(): string;

    /**
     * Get the id of the consent version the person was shown
     *
     * @return int|null Null for an imported record
     */
    public function getVersionId(): ?int;

    /**
     * Get the code of the form, or of the withdrawal path, that wrote the record
     *
     * @return string
     */
    public function getFormCode(): string;

    /**
     * Get the store view the record was written in
     *
     * @return int|null Null once that store view was deleted
     */
    public function getStoreId(): ?int;

    /**
     * Get when the record was written
     *
     * @return \DateTimeImmutable In UTC; for an imported record, the time the external journal stored
     */
    public function getCreatedAt(): \DateTimeImmutable;

    /**
     * Get the id of the subject's customer account
     *
     * @return int|null Null for a guest or an anonymous subject, and once the customer was deleted
     */
    public function getCustomerId(): ?int;

    /**
     * Get the subject's e-mail address
     *
     * @return string|null Null for an anonymous subject, or the replacement value after anonymisation
     */
    public function getEmail(): ?string;

    /**
     * Get what was submitted, such as an order increment id or a review id
     *
     * @return string|null
     */
    public function getReference(): ?string;

    /**
     * Get the client's address as the store view's address mode kept it
     *
     * @return string|null Null under the mode that keeps none, when the request carried none, or the replacement
     *     value after anonymisation
     */
    public function getIp(): ?string;

    /**
     * Get the external journal the record was imported from
     *
     * @return string|null Null for a record this store wrote itself
     */
    public function getImportSource(): ?string;

    /**
     * Get the record's key in the external journal it was imported from
     *
     * @return string|null Null for a record this store wrote itself
     */
    public function getImportRef(): ?string;

    /**
     * Get when the record's subject was anonymised
     *
     * @return \DateTimeImmutable|null In UTC; null while it never was
     */
    public function getAnonymisedAt(): ?\DateTimeImmutable;

    /**
     * Whether the record was imported from an external journal
     *
     * @return bool
     */
    public function isImported(): bool;

    /**
     * Whether the record is an imported claim of consent that holds no proof a box was ever shown
     *
     * Only an import sets it; a record this store wrote itself is never unverified.
     *
     * @return bool
     */
    public function isUnverified(): bool;
}
