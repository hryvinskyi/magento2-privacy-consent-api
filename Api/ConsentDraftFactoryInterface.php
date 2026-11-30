<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\PrivacyConsentApi\Api;

use Hryvinskyi\PrivacyConsentApi\Api\Data\ConsentDraftInterface;

/**
 * Creates consent drafts from submitted values
 *
 * Nothing is checked here: the consent repository refuses a draft that cannot form a consent when it saves it.
 *
 * @api
 */
interface ConsentDraftFactoryInterface
{
    /**
     * Create a draft holding the given values
     *
     * @param int|null $id Id of the consent to change, null for a new consent
     * @param string $code Consent code
     * @param string $title Admin title
     * @param string $text Checkbox text
     * @param int|null $cmsPageId CMS page the text links to, null for none
     * @param bool $required Whether the consent is required
     * @param bool $active Whether the consent is shown
     * @param int $sortOrder Position among the consents of a form
     * @param list<int> $storeIds Store views it is shown in
     * @param list<string> $formCodes Forms it is shown in
     * @param list<string> $withdrawalActionCodes Withdrawal actions it triggers
     * @return ConsentDraftInterface
     */
    public function create(
        ?int $id,
        string $code,
        string $title,
        string $text,
        ?int $cmsPageId,
        bool $required,
        bool $active,
        int $sortOrder,
        array $storeIds,
        array $formCodes,
        array $withdrawalActionCodes
    ): ConsentDraftInterface;
}
