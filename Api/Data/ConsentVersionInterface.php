<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\PrivacyConsentApi\Api\Data;

/**
 * The exact wording of a consent a person saw and agreed to at a time
 *
 * The snapshot is the checkbox text, the identifier of the linked CMS page, the SHA-256 of that page's readable
 * content (its title, content heading and content) and whether the consent was required. The hash is the SHA-256
 * of the snapshot's canonical JSON. A version never changes, and it is never deleted while a journal record names
 * it. A consent gets its next version whenever its snapshot changes, including when its CMS page's content does.
 *
 * @api
 */
interface ConsentVersionInterface
{
    /**
     * Get the version's id
     *
     * @return int
     */
    public function getId(): int;

    /**
     * Get the id of the consent the version belongs to
     *
     * @return int
     */
    public function getConsentId(): int;

    /**
     * Get the version's number within its consent
     *
     * @return int 1 for the first version, then 2, 3, …
     */
    public function getNumber(): int;

    /**
     * Get the SHA-256 of the snapshot's canonical JSON
     *
     * @return string 64 lower-case hexadecimal characters
     */
    public function getHash(): string;

    /**
     * Get the checkbox text the person saw
     *
     * @return string
     */
    public function getText(): string;

    /**
     * Get the identifier of the CMS page the text linked to
     *
     * @return string|null Null when the consent linked to no page
     */
    public function getCmsPageIdentifier(): ?string;

    /**
     * Get the SHA-256 of the linked CMS page's readable content: its title, content heading and content
     *
     * @return string|null 64 lower-case hexadecimal characters, or null when the consent linked to no page
     */
    public function getCmsPageContentHash(): ?string;

    /**
     * Whether the consent was required in this version
     *
     * @return bool
     */
    public function isRequired(): bool;

    /**
     * Get when the version was written
     *
     * @return \DateTimeImmutable In UTC
     */
    public function getCreatedAt(): \DateTimeImmutable;
}
