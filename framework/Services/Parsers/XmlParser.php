<?php

declare(strict_types=1);

namespace Simpledynamic\Services\Parsers;

use Simpledynamic\Base\View\ParserInterface;
use SimpleXMLElement;

/**
 * Парсер XML
 */
final class XmlParser implements ParserInterface
{
    #[\Override]
    public function serialize(array $data): SimpleXMLElement|false
    {
        try {
            $xml = new SimpleXMLElement('<root/>');

            /** @var mixed $value */
            foreach ($data as $key => $value) {
                $xml->addChild((string) $key, (string) $value);
            }

            return $xml;
        } catch (\Throwable) {
            return false;
        }
    }

    #[\Override]
    public function deserialize(mixed $data): ?array
    {
        if (!is_string($data)) {
            return null;
        }

        $previous = libxml_use_internal_errors(true);
        $xml = simplexml_load_string($data);
        libxml_use_internal_errors($previous);

        if ($xml === false) {
            return null;
        }

        $result = [];

        /** @var mixed $value */
        foreach (get_object_vars($xml) as $key => $value) {
            $result[$key] = (string) $value;
        }

        return $result;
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
