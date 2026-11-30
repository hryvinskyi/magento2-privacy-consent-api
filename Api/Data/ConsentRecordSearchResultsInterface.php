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
 * One page of consent journal records matching a search
 *
 * @api
 */
interface ConsentRecordSearchResultsInterface extends SearchResultsInterface
{
    /**
     * Get the records of the page
     *
     * @return \Hryvinskyi\PrivacyConsentApi\Api\Data\ConsentRecordInterface[]
     */
    public function getItems();

    /**
     * Set the records of the page
     *
     * @param \Hryvinskyi\PrivacyConsentApi\Api\Data\ConsentRecordInterface[] $items
     * @return $this
     */
    public function setItems(array $items);
}
