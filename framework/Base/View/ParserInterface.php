<?php

declare(strict_types=1);

namespace Simpledynamic\Base\View;

/**
 * Парсер данных в формат, заявленный в названии парсера
 */
interface ParserInterface
{
    /**
     * Сериализовать данные в формат, заявленный в названии парсера
     *
     * @param array $data Данные, которые нужно сериализовать
     * @return object|array|string|false Результат сериализации; false — сериализовать не удалось
     */
    public function serialize(array $data): object|array|string|false;

    /**
     * Десериализовать данные из формата, заявленного в названии парсера
     *
     * @param mixed $data Данные, которые нужно десериализовать
     * @return array|null Десериализованные данные; null — данные не соответствуют формату
     */
    public function deserialize(mixed $data): ?array;

    /**
     * Добавить данные ресурса, требующие десериализации, в переданные данные
     *
     * @param mixed $resourceData Данные ресурса в формате парсера или иные данные
     * @param array $data Данные, в которые нужно добавить данные ресурса
     * @return array Данные с добавленными данными ресурса; без изменений, если ресурс не соответствует формату
     */
    public function embed(mixed $resourceData, array $data): array;
}
