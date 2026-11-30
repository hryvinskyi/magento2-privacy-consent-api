<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\PrivacyConsentApi\Api\Data;

/**
 * One record of an external consent journal, mapped to this journal's terms and ready to be imported
 *
 * An imported record names no consent version. Its key in the external journal (source and ref together) is what
 * keeps an import from adding the same record twice. Only the imported record factory creates one.
 *
 * @api
 */
interface ImportedRecordInterface
{
    /**
     * Get the name of the external journal
     *
     * @return string Not empty, at most 32 characters
     */
    public function getImportSource(): string;

    /**
     * Get the record's key in the external journal
     *
     * @return string Not empty, at most 64 characters
     */
    public function getImportRef(): string;

    /**
     * Get what the external journal says the person did
     *
     * @return ConsentAction
     */
    public function getAction(): ConsentAction;

    /**
     * Get the consent code the record is stored under
     *
     * @return string
     */
    public function getConsentCode(): string;

    /**
     * Get the code of the form the external journal says the consent came through
     *
     * @return string
     */
    public function getFormCode(): string;

    /**
     * Get the store view the record belongs to
     *
     * @return int|null Null when the external journal names none this store has
     */
    public function getStoreId(): ?int;

    /**
     * Get when the external journal stored the record
     *
     * @return \DateTimeImmutable In UTC
     */
    public function getCreatedAt(): \DateTimeImmutable;

    /**
     * Get the subject's customer account
     *
     * @return int|null Positive id, or null for a guest
     */
    public function getCustomerId(): ?int;

    /**
     * Get the subject's e-mail address
     *
     * @return string|null Trimmed, lower-case address, or null when the external journal has none
     */
    public function getEmail(): ?string;

    /**
     * Get the client address the external journal stored
     *
     * The import keeps only as much of it as the address mode of the record's store view allows, and as the
     * anonymised mode allows for a record with no store view, like every other journal record.
     *
     * @return string|null Raw address, or null
     */
    public function getClientAddress(): ?string;

    /**
     * Whether the external journal claims the consent without proof that a box was ever shown
     *
     * @return bool
     */
    public function isUnverified(): bool;
}
