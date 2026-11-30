<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\PrivacyConsentApi\Api;

use Hryvinskyi\PrivacyConsentApi\Api\Data\ConsentDraftInterface;
use Hryvinskyi\PrivacyConsentApi\Api\Data\ConsentInterface;
use Hryvinskyi\PrivacyConsentApi\Api\Data\ConsentSearchResultsInterface;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * Reads, saves and deletes consents
 *
 * @api
 */
interface ConsentRepositoryInterface
{
    /**
     * Get a consent by its id
     *
     * @param int $consentId
     * @return ConsentInterface
     * @throws NoSuchEntityException When no consent has the id
     */
    public function getById(int $consentId): ConsentInterface;

    /**
     * Get a consent by its code
     *
     * @param string $code
     * @return ConsentInterface
     * @throws NoSuchEntityException When no consent has the code
     */
    public function getByCode(string $code): ConsentInterface;

    /**
     * Save a draft as a consent
     *
     * This is where a consent is checked. A draft is refused when its code does not match ^[a-z][a-z0-9_]{0,63}$
     * or belongs to another consent; when its title is blank or longer than 255 characters; when its text is blank,
     * holds more than one {{link}}…{{/link}} span or a "{{" outside that span; when it names no store view or no
     * form; and, for an active draft, when its CMS page is not assigned to every store view it names (a page of all
     * store views always is). When the saved consent's snapshot (text, CMS page identifier, the page's content hash,
     * required) differs from its current version's, the next version is written; a new consent gets version 1.
     * Saving cleans the full-page cache tags of the forms the consent showed in and shows in, as
     * {@see ConsentInterface::CACHE_TAG} describes.
     *
     * @param ConsentDraftInterface $draft
     * @return ConsentInterface The consent as saved
     * @throws NoSuchEntityException When the draft names a consent id that does not exist
     * @throws LocalizedException When the draft cannot form a consent; the message says why and may be shown to the
     *     admin
     * @throws CouldNotSaveException When the consent could not be stored
     */
    public function save(ConsentDraftInterface $draft): ConsentInterface;

    /**
     * Delete a consent with its versions
     *
     * A consent the journal names is never deleted; it can be deactivated instead.
     *
     * @param int $consentId
     * @return void
     * @throws NoSuchEntityException When no consent has the id
     * @throws CouldNotDeleteException When a journal record names the consent, or the consent could not be deleted
     */
    public function deleteById(int $consentId): void;

    /**
     * Get the consents matching a search
     *
     * @param SearchCriteriaInterface $searchCriteria
     * @return ConsentSearchResultsInterface
     */
    public function getList(SearchCriteriaInterface $searchCriteria): ConsentSearchResultsInterface;
}
