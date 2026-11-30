<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\PrivacyConsentApi\Api;

use Hryvinskyi\PrivacyConsentApi\Api\Data\RecordScopeInterface;

/**
 * Replaces the personal fields of a subject's journal records
 *
 * It opens no transaction of its own, so a caller that runs inside one (an erasure run) keeps it whole.
 *
 * @api
 */
interface ConsentRecordAnonymiserInterface
{
    /**
     * Replace the included fields of every record in the scope
     *
     * Each field the port includes is replaced with the port's value for that record; a field it does not include,
     * and the customer id, are left as they are. A record that changes gets its anonymisation time set. A record
     * whose included fields already hold their replacements is not written and not counted, so running the same
     * anonymisation again changes nothing.
     *
     * @param RecordScopeInterface $scope The subject's records
     * @param RecordAnonymisationInterface $replacements Which fields to replace, and with what
     * @return int Records changed
     */
    public function anonymise(RecordScopeInterface $scope, RecordAnonymisationInterface $replacements): int;
}
