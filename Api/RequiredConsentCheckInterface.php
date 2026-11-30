<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\PrivacyConsentApi\Api;

use Hryvinskyi\PrivacyConsentApi\Api\Data\ShownConsentInterface;
use Hryvinskyi\PrivacyConsentApi\Api\Exception\MissingConsentException;

/**
 * Tells which required consents a submission left unticked
 *
 * The server-side rule every form applies before its own action runs; a script on the page only mirrors it.
 *
 * @api
 */
interface RequiredConsentCheckInterface
{
    /**
     * Get the required consents the form shows in the store view whose code is not among the ticked ones
     *
     * A ticked code that the form does not show satisfies nothing.
     *
     * @param string $formCode
     * @param int $storeId Store view id
     * @param list<string> $tickedCodes Codes of the ticked boxes
     * @return list<ShownConsentInterface> In the order the form shows them; empty when nothing is missing
     */
    public function missing(string $formCode, int $storeId, array $tickedCodes): array;

    /**
     * Refuse a submission that left a required consent of its form unticked
     *
     * @param string $formCode
     * @param int $storeId Store view id
     * @param list<string> $tickedCodes Codes of the ticked boxes
     * @return void
     * @throws MissingConsentException Naming every missing consent by its title
     */
    public function assertAccepted(string $formCode, int $storeId, array $tickedCodes): void;
}
