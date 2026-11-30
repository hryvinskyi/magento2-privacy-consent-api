<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\PrivacyConsentApi\Api;

/**
 * Which personal fields of journal records to replace, and with what — supplied by the caller of the anonymiser
 *
 * The anonymiser replaces only the fields this port includes, each with the value this port gives for that record,
 * and never touches another field. The consent engine ships one implementation that includes both fields and
 * replaces them with null.
 *
 * @api
 */
interface RecordAnonymisationInterface
{
    /**
     * The record's e-mail address
     */
    public const FIELD_EMAIL = 'email';

    /**
     * The record's client address
     */
    public const FIELD_IP = 'ip';

    /**
     * Whether the field is to be replaced
     *
     * @param string $field One of the FIELD_* constants
     * @return bool
     */
    public function includes(string $field): bool;

    /**
     * Get the value that replaces a field of one record
     *
     * @param string $field One of the FIELD_* constants
     * @param string|null $value The field's current value
     * @param string $recordKey The record's id, as a string
     * @return string|null The replacement; null clears the field
     */
    public function replacement(string $field, ?string $value, string $recordKey): ?string;
}
