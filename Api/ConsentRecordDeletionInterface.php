<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\PrivacyConsentApi\Api;

use Magento\Framework\Exception\NoSuchEntityException;

/**
 * Deletes one record of the consent journal
 *
 * It opens no transaction of its own, so a caller that runs inside one (an erasure run) keeps it whole.
 *
 * @api
 */
interface ConsentRecordDeletionInterface
{
    /**
     * Delete a record by its id
     *
     * @param int $recordId
     * @return void
     * @throws NoSuchEntityException When no record has the id
     */
    public function deleteById(int $recordId): void;
}
