<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\PrivacyConsentApi\Api;

use Hryvinskyi\PrivacyConsentApi\Api\Data\ConsentSubjectInterface;

/**
 * Creates the subjects of journal records, refusing every value a subject cannot hold
 *
 * An e-mail address is trimmed and lower-cased. Nothing is looked up: the caller vouches for the account and the
 * address.
 *
 * @api
 */
interface ConsentSubjectFactoryInterface
{
    /**
     * Create the subject of a customer account
     *
     * @param int $customerId Id of the account
     * @param string $email The account's e-mail address
     * @return ConsentSubjectInterface
     * @throws \InvalidArgumentException When the id is below 1, or the address is empty after trimming or longer
     *     than 255 characters
     */
    public function forCustomer(int $customerId, string $email): ConsentSubjectInterface;

    /**
     * Create the subject of a guest e-mail address
     *
     * @param string $email E-mail address
     * @return ConsentSubjectInterface
     * @throws \InvalidArgumentException When the address is empty after trimming or longer than 255 characters
     */
    public function forGuest(string $email): ConsentSubjectInterface;

    /**
     * Create a subject that names nobody
     *
     * @return ConsentSubjectInterface
     */
    public function anonymous(): ConsentSubjectInterface;
}
