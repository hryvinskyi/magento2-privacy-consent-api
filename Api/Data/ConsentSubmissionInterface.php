<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\PrivacyConsentApi\Api\Data;

/**
 * What a form hands to the consent recorder once its own action succeeded
 *
 * A form builds a submission only after the account was created, the message sent, the subscription saved, the
 * review saved or the order placed; a refused or failed submission is never recorded.
 *
 * @api
 */
interface ConsentSubmissionInterface
{
    /**
     * Get the code of the form that was submitted
     *
     * @return string
     */
    public function getFormCode(): string;

    /**
     * Get the store view the form was submitted in
     *
     * @return int Store view id
     */
    public function getStoreId(): int;

    /**
     * Get the person who submitted the form
     *
     * @return ConsentSubjectInterface
     */
    public function getSubject(): ConsentSubjectInterface;

    /**
     * Get the boxes that were ticked
     *
     * @return list<PostedConsentInterface>
     */
    public function getPostedConsents(): array;

    /**
     * Get what was submitted, such as an order increment id or a review id
     *
     * @return string|null Null when the form has nothing to point at
     */
    public function getReference(): ?string;

    /**
     * Get the client's address as the request carried it
     *
     * The recorder keeps only as much of it as the store view's address mode allows.
     *
     * @return string|null Raw address, or null when the request carried none
     */
    public function getClientAddress(): ?string;
}
