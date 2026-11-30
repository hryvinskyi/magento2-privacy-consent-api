<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\PrivacyConsentApi\Api\Data;

/**
 * One statement a person can agree to, such as the privacy policy or marketing e-mails, as it is saved now
 *
 * A consent is read-only: it is changed by saving a draft through the consent repository, which also writes its
 * next version when what the person sees changes. A consent is shown in a form of a store view only when it is
 * active and assigned to both.
 *
 * @api
 */
interface ConsentInterface
{
    /**
     * The prefix of the full-page cache tags of the pages that show consents
     *
     * A page showing the checkboxes of a form carries the tag of that form: this prefix, an underscore and the form
     * code, such as `hpc_consent_contact`. Saving, deactivating or deleting a consent cleans the tags of the forms it
     * showed in before and shows in after, and a CMS page save that writes a consent's next version cleans the tags
     * of that consent's forms, so a cached page never keeps showing a wording that is no longer the current version
     * and a change to one form's consents leaves the cached pages of the other forms alone.
     */
    public const CACHE_TAG = 'hpc_consent';

    /**
     * The spelling of a consent's code: a lower-case letter, then up to 63 lower-case letters, digits or underscores
     *
     * The `D` modifier keeps `$` from accepting a trailing line break.
     */
    public const CODE_PATTERN = '/^[a-z][a-z0-9_]{0,63}$/D';

    /**
     * Get the consent's id
     *
     * @return int
     */
    public function getId(): int;

    /**
     * Get the consent's code, unique among consents
     *
     * @return string Matches ^[a-z][a-z0-9_]{0,63}$
     */
    public function getCode(): string;

    /**
     * Get the consent's title, which customers read
     *
     * A customer reads it in the message that asks them to accept the consent and on their consents page, in every
     * store view the consent shows in; a store with store views in several languages keeps one consent per language.
     * The admin and the journal show it too.
     *
     * @return string Not empty, at most 255 characters
     */
    public function getTitle(): string;

    /**
     * Get the text printed beside the checkbox
     *
     * Plain text, never HTML. It holds at most one {{link}}…{{/link}} span, which becomes a link to the consent's
     * CMS page, and no other "{{".
     *
     * @return string
     */
    public function getText(): string;

    /**
     * Get the id of the CMS page the text links to
     *
     * @return int|null Null when the consent links to no page
     */
    public function getCmsPageId(): ?int;

    /**
     * Whether a form that shows the consent is refused without its box ticked
     *
     * @return bool
     */
    public function isRequired(): bool;

    /**
     * Whether the consent is shown at all
     *
     * @return bool
     */
    public function isActive(): bool;

    /**
     * Get the position of the consent among the consents of a form; lower comes first
     *
     * @return int
     */
    public function getSortOrder(): int;

    /**
     * Get the store views the consent is shown in
     *
     * @return list<int> Store view ids
     */
    public function getStoreIds(): array;

    /**
     * Get the forms the consent is shown in
     *
     * @return list<string> Form codes
     */
    public function getFormCodes(): array;

    /**
     * Get what the store does when a customer withdraws the consent
     *
     * @return list<string> Withdrawal action codes
     */
    public function getWithdrawalActionCodes(): array;
}
