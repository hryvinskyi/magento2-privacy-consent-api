<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\PrivacyConsentApi\Api\Data;

/**
 * How much of the client's address a record of the consent journal keeps
 *
 * The set is closed and its values are the stored values of the store view's journal address setting, so a value
 * never changes. The journal never stores a full address unless the store view's mode is Full.
 *
 * @api
 */
enum IpMode: string
{
    /**
     * The address with its host part removed: an IPv4 address keeps its /24 network, an IPv6 address its /48 one
     */
    case Anonymised = 'anonymised';

    /**
     * The address as the client sent it
     */
    case Full = 'full';

    /**
     * No address at all
     */
    case None = 'none';
}
