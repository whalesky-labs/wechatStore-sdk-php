# Changelog

This file records user-visible changes for each SDK release.

## [Unreleased]

### Added

- Added request classes and client methods for 292 documented WeChat Shop APIs. Each request class declares its endpoint path, HTTP method, and content type.
- Added service-provider authorization helpers for component tokens, pre-authorization codes, authorizer information, and authorizer access tokens.
- Added callback signature verification, message decryption, XML parsing, and event dispatch for 43 documented callback events.
- Added multipart image upload support and the documented video upload API flow.
- Added automatic runtime detection for FPM, CLI, and Swoole/OpenSwoole coroutine environments. Runtime mode can be overridden with `WechatStoreClient::setRuntimeMode()` or the `WECHATSTORE_RUNTIME_MODE` environment variable. `OCEANENGINE_RUNTIME_MODE` is also supported for compatibility.
- Added repository setup instructions, API catalog import scripts, test coverage, and CI and release workflows.

### Changed

- Reuse Guzzle clients with matching configuration in FPM and CLI modes. Swoole mode bypasses the global client pool by default.
