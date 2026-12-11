<?php

declare(strict_types=1);

namespace Simpledynamic\Services\Parsers;

use Simpledynamic\Base\View\ParserInterface;

/**
 * Парсер YAML
 */
final class YamlParser implements ParserInterface
{
    #[\Override]
    public function serialize(array $data): string|false
    {
        return yaml_emit($data);
    }

    #[\Override]
    public function deserialize(mixed $data): ?array
    {
        if (!is_string($data)) {
            return null;
        }

        $previous = libxml_use_internal_errors(true);
        /** @var mixed $parsed */
        $parsed = yaml_parse($data);
        libxml_use_internal_errors($previous);

        if (!is_array($parsed)) {
            return null;
        }

        return $parsed;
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
