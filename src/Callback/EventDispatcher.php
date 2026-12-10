<?php

declare(strict_types=1);
/**
 * This file is part of WeChat Shop SDK for PHP.
 *
 * @link     https://github.com/whalesky-labs/wechatStore-sdk-php
 * @document https://developers.weixin.qq.com/doc/store/shop/dev_before/guide.html
 * @contact  westng
 * @license  MIT
 */

namespace WechatStoreSdk\Callback;

final class EventDispatcher
{
    /** @var array<string, list<\Closure>> */
    private array $listeners = [];

    /** @param callable(array<string, mixed>): void $listener */
    public function on(string $eventName, callable $listener): self
    {
        $this->listeners[$eventName][] = \Closure::fromCallable($listener);

        return $this;
    }

    /** @param array<string, mixed> $event */
    public function dispatch(array $event): void
    {
        $eventName = (string) ($event['Event'] ?? $event['InfoType'] ?? $event['event'] ?? '');
        foreach ($this->listeners[$eventName] ?? [] as $listener) {
            $listener($event);
        }

        foreach ($this->listeners['*'] ?? [] as $listener) {
            $listener($event);
        }
    }

    /** @return list<string> */
    public function documentedEvents(): array
    {
        $path = dirname(__DIR__, 2) . '/resources/callback-manifest.json';
        $contents = file_get_contents($path);
        $manifest = $contents === false ? null : json_decode($contents, true);

        return array_values(array_map(
            static fn (array $entry): string => (string) ($entry['eventName'] ?? ''),
            is_array($manifest['events'] ?? null) ? $manifest['events'] : [],
        ));
    }
}
