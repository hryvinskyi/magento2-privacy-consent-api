<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\PrivacyConsentApi\Api\Data;

/**
 * One ticked consent box as a form posted it: the consent's code and the id of the version the form showed
 *
 * A storefront form posts privacy_consent[<code>]=<version id> per ticked box; the posted consent factory turns each
 * pair into one of these. It is also the item type of the "privacy_consents" extension attribute of the payment,
 * which the web API builds through the setters below, so the setters exist for that serialiser and nothing else
 * should call them.
 *
 * The posted version id is a claim, not proof: the journal records it only when it is a version of the posted
 * consent, and the consent's current version otherwise.
 *
 * @api
 */
interface PostedConsentInterface
{
    /**
     * Get the code of the ticked consent
     *
     * @return string
     */
    public function getCode(): string;

    /**
     * Set the code of the ticked consent; called by the web API serialiser
     *
     * @param string $code
     * @return $this
     */
    public function setCode(string $code): self;

    /**
     * Get the id of the consent version the form showed
     *
     * @return int|null Positive id, or null when the form posted none or a value that is not a positive integer
     */
    public function getVersionId(): ?int;

    /**
     * Set the id of the consent version the form showed; called by the web API serialiser
     *
     * @param int|null $versionId A value below 1 is kept as null
     * @return $this
     */
    public function setVersionId(?int $versionId): self;
}
