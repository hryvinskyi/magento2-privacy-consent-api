<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\PrivacyConsentApi\Api;

use Hryvinskyi\PrivacyConsentApi\Api\Data\ConsentRecordDetailInterface;
use Hryvinskyi\PrivacyConsentApi\Api\Data\RecordScopeInterface;

/**
 * Finds the journal records of one subject
 *
 * @api
 */
interface ConsentRecordFinderInterface
{
    /**
     * Get the ids of the records in the scope
     *
     * @param RecordScopeInterface $scope
     * @return list<int> Ascending
     */
    public function idsInScope(RecordScopeInterface $scope): array;

    /**
     * Get the records in the scope, each with its consent's title and its version number
     *
     * @param RecordScopeInterface $scope
     * @return list<ConsentRecordDetailInterface> Oldest first, then by id
     */
    public function inScope(RecordScopeInterface $scope): array;
}
