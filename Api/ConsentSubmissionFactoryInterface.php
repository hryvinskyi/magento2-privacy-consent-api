<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\PrivacyConsentApi\Api;

use Hryvinskyi\PrivacyConsentApi\Api\Data\ConsentSubjectInterface;
use Hryvinskyi\PrivacyConsentApi\Api\Data\ConsentSubmissionInterface;
use Hryvinskyi\PrivacyConsentApi\Api\Data\PostedConsentInterface;

/**
 * Creates the submissions forms hand to the consent recorder
 *
 * @api
 */
interface ConsentSubmissionFactoryInterface
{
    /**
     * Create a submission
     *
     * @param string $formCode Code of the submitted form
     * @param int $storeId Store view the form was submitted in
     * @param ConsentSubjectInterface $subject The person who submitted it
     * @param list<PostedConsentInterface> $postedConsents The ticked boxes
     * @param string|null $reference What was submitted (an order increment id, a review id), or null
     * @param string|null $clientAddress The client's raw address, or null
     * @return ConsentSubmissionInterface
     */
    public function create(
        string $formCode,
        int $storeId,
        ConsentSubjectInterface $subject,
        array $postedConsents,
        ?string $reference,
        ?string $clientAddress
    ): ConsentSubmissionInterface;
}
