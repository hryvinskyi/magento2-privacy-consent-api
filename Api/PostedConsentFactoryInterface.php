<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\PrivacyConsentApi\Api;

use Hryvinskyi\PrivacyConsentApi\Api\Data\PostedConsentInterface;

/**
 * Creates the ticked boxes a form posted
 *
 * @api
 */
interface PostedConsentFactoryInterface
{
    /**
     * Create one ticked box
     *
     * @param string $code Code of the ticked consent
     * @param int|null $versionId Id of the version the form showed; a value below 1 is kept as null
     * @return PostedConsentInterface
     */
    public function create(string $code, ?int $versionId): PostedConsentInterface;
}
