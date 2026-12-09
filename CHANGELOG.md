# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.1] - 2026-12-09

### Added
- Composer suggests `hryvinskyi/magento2-privacy-consent`.

## [1.0.0] - 2026-11-30

### Added
- Contracts for consents, their versions and the forms that show them.
- Contracts for the consent journal: recording a ticked consent, the required-consent check, withdrawal, deletion by id, anonymisation by subject, and the import of an external journal.
- Contracts for withdrawal actions and for a customer's state per consent.
- The journal's two closed sets: the action (`given`, `withdrawn`) and the client address mode (`anonymised`, `full`, `none`).
- `ConsentInterface::CODE_PATTERN`, the spelling of a consent code, published once for the packages that check it.
