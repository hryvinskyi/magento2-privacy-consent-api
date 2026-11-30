<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\PrivacyConsentApi\Api\Data;

use Magento\Framework\Api\SearchResultsInterface;

/**
 * One page of consents matching a search
 *
 * @api
 */
interface ConsentSearchResultsInterface extends SearchResultsInterface
{
    /**
     * Get the consents of the page
     *
     * @return \Hryvinskyi\PrivacyConsentApi\Api\Data\ConsentInterface[]
     */
    public function getItems();

    /**
     * Set the consents of the page
     *
     * @param \Hryvinskyi\PrivacyConsentApi\Api\Data\ConsentInterface[] $items
     * @return $this
     */
    public function setItems(array $items);
}
