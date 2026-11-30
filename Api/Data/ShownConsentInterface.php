<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\PrivacyConsentApi\Api\Data;

/**
 * A consent a form shows, with the version the form shows of it
 *
 * @api
 */
interface ShownConsentInterface
{
    /**
     * Get the consent
     *
     * @return ConsentInterface
     */
    public function getConsent(): ConsentInterface;

    /**
     * Get the consent's current version, whose wording the form prints and whose id each box posts
     *
     * @return ConsentVersionInterface
     */
    public function getVersion(): ConsentVersionInterface;
}
