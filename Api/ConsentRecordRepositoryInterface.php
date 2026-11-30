<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\PrivacyConsentApi\Api;

use Hryvinskyi\PrivacyConsentApi\Api\Data\ConsentRecordInterface;
use Hryvinskyi\PrivacyConsentApi\Api\Data\ConsentRecordSearchResultsInterface;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * Reads consent journal records
 *
 * Records are written by the recorder, the withdrawal service and the import, never through a repository.
 *
 * @api
 */
interface ConsentRecordRepositoryInterface
{
    /**
     * Get a record by its id
     *
     * @param int $recordId
     * @return ConsentRecordInterface
     * @throws NoSuchEntityException When no record has the id
     */
    public function getById(int $recordId): ConsentRecordInterface;

    /**
     * Get the records matching a search
     *
     * @param SearchCriteriaInterface $searchCriteria
     * @return ConsentRecordSearchResultsInterface
     */
    public function getList(SearchCriteriaInterface $searchCriteria): ConsentRecordSearchResultsInterface;
}
