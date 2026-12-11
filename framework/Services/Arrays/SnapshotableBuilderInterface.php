<?php

declare(strict_types=1);

namespace Simpledynamic\Services\Arrays;

/**
 * Билдер, позволяющий получить срез состояния
 */
interface SnapshotableBuilderInterface
{
    /**
     * Получить срез состояния
     *
     * @return array{data: array<int, array<string, mixed>>, nextId: int}
     */
    public function snapshot(): array;

    /**
     * Восстановить состояние из среза
     *
     * @param array{data: array<int, array<string, mixed>>, nextId: int} $snapshot
     */
    public function restore(array $snapshot): void;
}
