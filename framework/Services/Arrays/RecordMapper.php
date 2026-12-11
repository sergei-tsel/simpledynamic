<?php

declare(strict_types=1);

namespace Simpledynamic\Services\Arrays;

use stdClass;

/**
 * Маппер записи в объект
 */
final class RecordMapper
{
    /**
     * Записать в объект
     */
    /** @param array<string, mixed> $item */
    public function toObject(array $item): stdClass
    {
        $object = new stdClass();

        foreach ($item as $key => $value) {
            /** @var mixed $value */
            $object->{$key} = $value;
        }

        return $object;
    }
}
