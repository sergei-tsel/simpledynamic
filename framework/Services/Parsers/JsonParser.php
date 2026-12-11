<?php

declare(strict_types=1);

namespace Simpledynamic\Services\Parsers;

use Simpledynamic\Base\View\ParserInterface;

/**
 * Парсер JSON
 */
final class JsonParser implements ParserInterface
{
    #[\Override]
    public function serialize(array $data): string|false
    {
        return json_encode($data);
    }

    #[\Override]
    public function deserialize(mixed $data): ?array
    {
        if (!is_string($data)) {
            return null;
        }

        if (!json_validate($data)) {
            return null;
        }

        /** @var mixed $decoded */
        $decoded = json_decode($data, true);

        if (!is_array($decoded)) {
            return null;
        }

        return $decoded;
    }

    #[\Override]
    public function embed(mixed $resourceData, array $data): array
    {
        $decoded = $this->deserialize($resourceData);

        if ($decoded === null) {
            return $data;
        }

        return array_merge($data, $decoded);
    }
}
