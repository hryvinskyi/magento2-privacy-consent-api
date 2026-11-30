<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\PrivacyConsentApi\Api;

use Hryvinskyi\PrivacyConsentApi\Api\Data\ShownConsentInterface;

/**
 * The consents a form shows in a store view
 *
 * @api
 */
interface ShownConsentsInterface
{
    /**
     * Get the consents a form of a store view shows
     *
     * A consent is shown only when it is active and assigned to both the form and the store view.
     *
     * @param string $formCode
     * @param int $storeId Store view id
     * @return list<ShownConsentInterface> Ordered by sort order, then by consent id
     */
    public function forForm(string $formCode, int $storeId): array;
}
