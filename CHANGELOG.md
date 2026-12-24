# Changelog

All notable changes to this project will be documented in this file.

## [Unreleased]

### Changed

- The Blackcube packages in 2.0: `graphql`, `ssr`; no path repository.
- The content pages are answered by `PageHandler` (route `page`, template `page.twig`), the type the content of the Yii
  starter carries; `ArticleHandler` (route `article`) is gone.
- dboard reads the paths of the oauth2 keys (`rsPublicKey`, `rsPrivateKey`) and generates the pair on first use: the
  keys leave the repository.

### Added

- `.env.example`.
