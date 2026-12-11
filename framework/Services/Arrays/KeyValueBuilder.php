<?php

declare(strict_types=1);

namespace Simpledynamic\Services\Arrays;

use Simpledynamic\Integrations\SaveBuilderInterface;
use Simpledynamic\Integrations\WriteBuilderInterface;
use stdClass;

/**
 * Билдер работы с данными, записанных в виде ключей и значений
 */
final class KeyValueBuilder implements SaveBuilderInterface, WriteBuilderInterface
{
    private KeyValueStorage $storage;

    private RecordMapper $mapper;

    public function __construct(KeyValueStorage $storage, RecordMapper $mapper)
    {
        $this->storage = $storage;
        $this->mapper = $mapper;
    }

    /**
     * Найти
     */
    #[\Override]
    public function find(array $params): ?stdClass
    {
        $matches = array_filter($this->storage->all(), fn(array $item): bool => $this->matches($item, $params));

        if ($matches === []) {
            return null;
        }

        return $this->mapper->toObject(array_values($matches)[0]);
    }

    /**
     * Найти много
     */
    #[\Override]
    public function findMany(array $params, array $pagination = []): array
    {
        $matched = array_filter($this->storage->all(), fn(array $item): bool => $this->matches($item, $params));

        $result = array_map(fn(array $item): stdClass => $this->mapper->toObject($item), array_values($matched));

        if (array_key_exists('offset', $pagination)) {
            $result = array_slice($result, (int) $pagination['offset']);
        }

        if (array_key_exists('limit', $pagination)) {
            $result = array_slice($result, 0, (int) $pagination['limit']);
        }

        return array_values($result);
    }

    /**
     * Проверить существование
     */
    #[\Override]
    public function exists(array $params): bool
    {
        return $this->find($params) !== null;
    }

    /**
     * Создать
     */
    #[\Override]
    public function create(array $data): int
    {
        return $this->storage->create($data);
    }

    /**
     * Изменить. Вложенный массив заменяется целиком, как значение ключа.
     */
    #[\Override]
    public function update(array $params, array $data): void
    {
        $ids = array_keys(array_filter($this->storage->all(), fn(array $item): bool => $this->matches($item, $params)));

        foreach ($ids as $id) {
            $this->storage->edit($id, $data);
        }
    }

    /**
     * Удалить
     */
    #[\Override]
    public function delete(array $params): void
    {
        $ids = array_keys(array_filter($this->storage->all(), fn(array $item): bool => $this->matches($item, $params)));

        foreach ($ids as $id) {
            $this->storage->remove($id);
        }
    }

    /**
     * Строгое сравнение: '5' не найдёт запись с целым 5;
     * данные из JSON и форм нормализуй до вызова.
     *
     * @param array<string, mixed> $item
     * @param array<string, scalar|null> $params
     */
    private function matches(array $item, array $params): bool
    {
        foreach ($params as $key => $value) {
            if (!array_key_exists($key, $item) || $item[$key] !== $value) {
                return false;
            }
        }

        return true;
    }
}
