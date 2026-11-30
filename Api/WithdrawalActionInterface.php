<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\PrivacyConsentApi\Api;

use Hryvinskyi\PrivacyConsentApi\Api\Data\ConsentInterface;
use Magento\Framework\Phrase;

/**
 * Something the store does when a customer withdraws a consent, such as unsubscribing them from the newsletter
 *
 * The package that owns the action registers it in the withdrawal action list; the admin assigns actions to each
 * consent. The withdrawal service runs a consent's actions after it journaled the withdrawal, so an action never
 * runs for a withdrawal that was refused.
 *
 * @api
 */
interface WithdrawalActionInterface
{
    /**
     * Get the action's code, stored with each consent that triggers it
     *
     * @return string
     */
    public function getCode(): string;

    /**
     * Get the action's name as the admin sees it
     *
     * @return Phrase
     */
    public function getLabel(): Phrase;

    /**
     * Carry out the action for the customer who withdrew the consent
     *
     * An exception is logged by the withdrawal service and does not undo the journaled withdrawal.
     *
     * @param int $customerId The customer who withdrew it
     * @param int $storeId Store view the consent was withdrawn in
     * @param ConsentInterface $consent The withdrawn consent
     * @return void
     */
    public function execute(int $customerId, int $storeId, ConsentInterface $consent): void;
}
