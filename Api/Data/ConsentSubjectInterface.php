<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\PrivacyConsentApi\Api\Data;

/**
 * The person a journal record is about: a customer, a guest e-mail address, or nobody
 *
 * A subject is a value: valid from the moment it exists, and it never changes. Only the subject factory creates
 * one. A customer subject always names its e-mail address too; an anonymous subject names neither, such as a guest
 * who posted a review.
 *
 * @api
 */
interface ConsentSubjectInterface
{
    /**
     * Get the id of the subject's customer account
     *
     * @return int|null Positive id for a customer, null for a guest or an anonymous subject
     */
    public function getCustomerId(): ?int;

    /**
     * Get the subject's e-mail address
     *
     * @return string|null Trimmed, lower-case address; null for an anonymous subject
     */
    public function getEmail(): ?string;

    /**
     * Whether the subject names neither a customer nor an e-mail address
     *
     * @return bool
     */
    public function isAnonymous(): bool;
}
