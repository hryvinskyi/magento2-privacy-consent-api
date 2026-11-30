<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\PrivacyConsentApi\Api;

use Magento\Framework\Phrase;

/**
 * A store form that can show consents
 *
 * The package that owns a form registers it in the form list, and the admin offers every registered form when a
 * consent is assigned to forms. What the form does on the storefront is not part of this contract.
 *
 * @api
 */
interface FormProviderInterface
{
    /**
     * Get the form's code, stored with each consent assigned to it and with each journal record it writes
     *
     * @return string
     */
    public function getCode(): string;

    /**
     * Get the form's name as the admin and the customer see it
     *
     * @return Phrase
     */
    public function getLabel(): Phrase;
}
