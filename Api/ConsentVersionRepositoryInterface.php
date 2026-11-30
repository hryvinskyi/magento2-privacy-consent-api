<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\PrivacyConsentApi\Api;

use Hryvinskyi\PrivacyConsentApi\Api\Data\ConsentVersionInterface;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * Reads consent versions
 *
 * Versions are written only by saving a consent or its CMS page, and are never edited, so this contract has no
 * write method.
 *
 * @api
 */
interface ConsentVersionRepositoryInterface
{
    /**
     * Get the latest version of a consent
     *
     * @param int $consentId
     * @return ConsentVersionInterface The version with the highest number
     * @throws NoSuchEntityException When no consent has the id
     */
    public function getCurrent(int $consentId): ConsentVersionInterface;

    /**
     * Get a version by its id
     *
     * @param int $versionId
     * @return ConsentVersionInterface
     * @throws NoSuchEntityException When no version has the id
     */
    public function getById(int $versionId): ConsentVersionInterface;

    /**
     * Get every version of a consent
     *
     * @param int $consentId
     * @return list<ConsentVersionInterface> Ordered by number, first version first; empty for an unknown consent
     */
    public function getByConsent(int $consentId): array;
}
