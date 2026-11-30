<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\PrivacyConsentApi\Api;

use Hryvinskyi\PrivacyConsentApi\Api\Data\ConsentSubjectInterface;
use Magento\Framework\Exception\LocalizedException;

/**
 * Journals the withdrawal of consents
 *
 * The only writer of "withdrawn" records. A withdrawal is journaled only when the subject's latest record of the
 * consent is "given", so a forged or repeated request writes nothing, and two requests at once journal it once: the
 * second waits for the first and then finds the consent withdrawn. A customer's latest record is the latest among the
 * records naming the customer; a record their e-mail address wrote naming no customer is never theirs. A guest's
 * latest record is the latest among the records of the address that name no customer.
 *
 * @api
 */
interface ConsentWithdrawalInterface
{
    /**
     * The form code of a withdrawal a signed-in customer made on their consents page
     */
    public const FORM_CODE_ACCOUNT = 'account';

    /**
     * The form code of a withdrawal journaled because a newsletter subscription ended, wherever it was ended
     */
    public const FORM_CODE_UNSUBSCRIBE = 'unsubscribe';

    /**
     * Withdraw a consent a signed-in customer gave, then run the consent's withdrawal actions
     *
     * Refused, writing nothing and running no action, when the consent is required, inactive or not shown in the
     * store view, or when the customer's latest record of it is not "given" (never given, or already withdrawn).
     * Otherwise a "withdrawn" record with the form code {@see self::FORM_CODE_ACCOUNT}, the customer and the
     * customer's e-mail address is written first, and each withdrawal action of the consent runs after it.
     *
     * @param int $customerId The signed-in customer
     * @param string $consentCode The consent to withdraw
     * @param int $storeId Store view the customer withdraws it in
     * @param string|null $clientAddress The client's raw address, kept as the store view's address mode allows
     * @return void
     * @throws LocalizedException When the withdrawal is refused or the consent does not exist; the message may be
     *     shown to the customer
     */
    public function withdraw(int $customerId, string $consentCode, int $storeId, ?string $clientAddress): void;

    /**
     * Journal a withdrawal that already happened elsewhere, such as an unsubscribe
     *
     * Writes one "withdrawn" record for each consent shown in the store view (in any form) that lists the
     * withdrawal action and whose latest record for the subject is "given", naming the subject's customer when it
     * has one. Runs no withdrawal action.
     * An anonymous subject has no records to match, so nothing is written for it.
     *
     * @param ConsentSubjectInterface $subject The person who withdrew
     * @param string $withdrawalActionCode The action that already happened
     * @param int $storeId Store view it happened in
     * @param string $formCode Form code the records are written with
     * @param string|null $clientAddress The client's raw address, or null when no client request caused it
     * @return int Records written
     */
    public function recordWithdrawnByAction(
        ConsentSubjectInterface $subject,
        string $withdrawalActionCode,
        int $storeId,
        string $formCode,
        ?string $clientAddress
    ): int;
}
