<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\PrivacyConsentApi\Api;

use Hryvinskyi\PrivacyConsentApi\Api\Data\ImportedRecordInterface;

/**
 * Writes records of an external consent journal into this journal
 *
 * The only way a record with an import source, or one marked unverified, enters the journal.
 *
 * @api
 */
interface ConsentRecordImportInterface
{
    /**
     * Import a batch of records
     *
     * A record whose source and ref are already in the journal is skipped, so an import can run again and adds only
     * what it did not add before. Each record's client address is kept as the address mode of its store view allows
     * (the anonymised mode for a record with no store view). Any other failure to write a record fails the batch
     * loudly rather than being counted as already imported.
     *
     * @param list<ImportedRecordInterface> $records
     * @return int Records added
     */
    public function import(array $records): int;
}
