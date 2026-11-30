<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\PrivacyConsentApi\Api\Data;

/**
 * What a record of the consent journal says the person did
 *
 * The set is closed and its values are stored in every journal row for good, so a value never changes.
 *
 * @api
 */
enum ConsentAction: string
{
    /**
     * The person agreed to the consent by ticking its box
     */
    case Given = 'given';

    /**
     * The person took back a consent given earlier
     */
    case Withdrawn = 'withdrawn';
}
