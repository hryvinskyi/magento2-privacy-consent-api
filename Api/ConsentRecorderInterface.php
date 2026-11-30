<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\PrivacyConsentApi\Api;

use Hryvinskyi\PrivacyConsentApi\Api\Data\ConsentSubmissionInterface;

/**
 * Writes the consents a person gave through a form into the consent journal
 *
 * Only a box actually ticked is recorded. Writing a withdrawal is not part of this contract: only the consent
 * withdrawal service writes one, after its own checks.
 *
 * @api
 */
interface ConsentRecorderInterface
{
    /**
     * Record one "given" row per ticked consent the form showed
     *
     * A posted code is recorded only when its consent is active and shown in the submission's form and store view;
     * any other posted code is ignored. Each row names the posted version when it is a version of that consent, and
     * the consent's current version otherwise (a version of another consent, an unknown id, or none). The client's
     * address is kept as the store view's address mode allows.
     *
     * @param ConsentSubmissionInterface $submission
     * @return int Rows written
     */
    public function recordGiven(ConsentSubmissionInterface $submission): int;
}
