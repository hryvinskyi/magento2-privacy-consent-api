<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\PrivacyConsentApi\Api\Data;

/**
 * The values of a consent as the admin submitted them, not yet checked
 *
 * A draft is what the consent repository saves. The repository checks it and refuses one that cannot form a
 * consent; nothing else reads a draft as a valid consent.
 *
 * @api
 */
interface ConsentDraftInterface
{
    /**
     * Get the id of the consent the draft changes
     *
     * @return int|null Null for a new consent
     */
    public function getId(): ?int;

    /**
     * Get the submitted code
     *
     * @return string
     */
    public function getCode(): string;

    /**
     * Get the submitted title, which customers read in the refusal message and on their consents page
     *
     * @return string
     */
    public function getTitle(): string;

    /**
     * Get the submitted checkbox text
     *
     * @return string
     */
    public function getText(): string;

    /**
     * Get the id of the CMS page the text links to
     *
     * @return int|null Null for no page
     */
    public function getCmsPageId(): ?int;

    /**
     * Whether the consent is to be required
     *
     * @return bool
     */
    public function isRequired(): bool;

    /**
     * Whether the consent is to be shown
     *
     * @return bool
     */
    public function isActive(): bool;

    /**
     * Get the submitted sort order
     *
     * @return int
     */
    public function getSortOrder(): int;

    /**
     * Get the store views the consent is to be shown in
     *
     * @return list<int> Store view ids
     */
    public function getStoreIds(): array;

    /**
     * Get the forms the consent is to be shown in
     *
     * @return list<string> Form codes
     */
    public function getFormCodes(): array;

    /**
     * Get the withdrawal actions the consent is to trigger
     *
     * @return list<string> Withdrawal action codes
     */
    public function getWithdrawalActionCodes(): array;
}
