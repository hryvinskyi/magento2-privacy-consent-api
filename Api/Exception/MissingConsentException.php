<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\PrivacyConsentApi\Api\Exception;

use Magento\Framework\Exception\LocalizedException;

/**
 * A submission is refused because it left required consents of its form unticked
 *
 * Its message asks for every missing consent by title in one translatable sentence, "Please accept: %1.", and may
 * be shown to the person who submitted the form.
 *
 * @api
 */
class MissingConsentException extends LocalizedException
{
    /**
     * @param list<string> $titles Titles of the missing consents, in the order the form shows them
     * @param \Exception|null $cause
     * @param int $code
     */
    public function __construct(array $titles, ?\Exception $cause = null, int $code = 0)
    {
        parent::__construct(__('Please accept: %1.', implode(', ', $titles)), $cause, $code);
    }
}
