<?php

declare(strict_types=1);

namespace Simpledynamic\Services\Arrays;

/**
 * Хранилище записей
 */
final class KeyValueStorage implements SnapshotableBuilderInterface
{
    /** @var array<int, array<string, mixed>> */
    private array $data = [];

    private int $nextId = 1;

    /** @param array<int, array<string, mixed>> $data */
    public function __construct(array $data = [])
    {
        foreach (array_values($data) as $item) {
            $this->data[$this->nextId] = $item;
            $this->nextId++;
        }
    }

    /**
     * Создать запись
     */
    /** @param array<string, mixed> $data */
    public function create(array $data): int
    {
        $id = $this->nextId;
        $this->data[$id] = $data;
        $this->nextId++;

        return $id;
    }

    /**
     * Получить все записи
     */
    /** @return array<int, array<string, mixed>> */
    public function all(): array
    {
        return $this->data;
    }

    /**
     * Удалить запись
     */
    public function remove(int $id): void
    {
        unset($this->data[$id]);
    }

    /**
     * Изменить запись
     */
    /** @param array<string, mixed> $data */
    public function edit(int $id, array $data): void
    {
        if (!array_key_exists($id, $this->data)) {
            return;
        }

        $item = $this->data[$id];

        /** @var mixed $value */
        foreach ($data as $key => $value) {
            $item[$key] = $value;
        }

        $this->data[$id] = $item;
    }

    /**
     * Получить срез состояния
     */
    /** @return array{data: array<int, array<string, mixed>>, nextId: int} */
    #[\Override]
    public function snapshot(): array
    {
        return [
            'data' => $this->data,
            'nextId' => $this->nextId,
        ];
    }

    /**
     * Восстановить состояние по срезу
     */
    /** @param array{data: array<int, array<string, mixed>>, nextId: int} $snapshot */
    #[\Override]
    public function restore(array $snapshot): void
    {
        $this->data = $snapshot['data'];
        $this->nextId = $snapshot['nextId'];
    }
}
