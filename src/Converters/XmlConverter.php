<?php

declare(strict_types=1);

namespace LaravelPlus\Toon\Converters;

use LaravelPlus\Toon\Contracts\FormatConverterInterface;
use LaravelPlus\Toon\Toon;

/**
 * Converter between TOON and XML formats.
 */
final class XmlConverter implements FormatConverterInterface
{
    public function __construct(
        private readonly string $rootElement = 'root',
        private readonly string $version = '1.0',
        private readonly string $encoding = 'UTF-8'
    ) {
    }

    /**
     * Convert TOON to XML.
     *
     * @param  string  $rootElement
     * @param  string  $version
     * @param  string  $encoding
     * @return string
     */
    public static function toXml(
        string $toon,
        string $rootElement = 'root',
        string $version = '1.0',
        string $encoding = 'UTF-8'
    ): string {
        $converter = new self($rootElement, $version, $encoding);

        return $converter->toFormat($toon);
    }

    /**
     * Convert XML to TOON.
     *
     * @return string
     */
    public static function fromXml(string $xml): string
    {
        $converter = new self();

        return $converter->fromFormat($xml);
    }

    /**
     * Convert TOON to the target format.
     */
    #[\Override]
    public function toFormat(string $toon): string
    {
        $data = Toon::decode($toon);

        return self::arrayToXml($data, $this->rootElement, $this->version, $this->encoding);
    }

    /**
     * Convert from the source format to TOON.
     */
    #[\Override]
    public function fromFormat(string $data): string
    {
        $array = self::xmlToArray($data);

        return Toon::encode($array);
    }

    /**
     * Convert array to XML.
     *
     * @param  array<mixed>  $data
     * @param  string  $rootElement
     * @param  string  $version
     * @param  string  $encoding
     * @return string
     */
    public static function arrayToXml(
        array $data,
        string $rootElement = 'root',
        string $version = '1.0',
        string $encoding = 'UTF-8'
    ): string {
        $xml = new \SimpleXMLElement("<?xml version=\"{$version}\" encoding=\"{$encoding}\"?><{$rootElement}></{$rootElement}>");
        self::arrayToXmlRecursive($data, $xml);

        return $xml->asXML() ?: '';
    }

    /**
     * Convert XML to array.
     *
     * @return array<mixed>
     */
    public static function xmlToArray(string $xml): array
    {
        libxml_use_internal_errors(true);
        $xmlObject = simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOCDATA);

        if ($xmlObject === false) {
            $errors = libxml_get_errors();
            libxml_clear_errors();
            throw new \InvalidArgumentException('Invalid XML: '.($errors[0]->message ?? 'Unknown error'));
        }

        return self::xmlObjectToArray($xmlObject);
    }

    /**
     * Recursively convert array to XML.
     *
     * @param  array<mixed>  $data
     */
    private static function arrayToXmlRecursive(array $data, \SimpleXMLElement $xml): void
    {
        foreach ($data as $key => $value) {
            // Handle numeric keys
            if (is_numeric($key)) {
                $key = 'item_'.$key;
            }

            // Sanitize key for XML
            $key = self::sanitizeXmlKey($key);

            if (is_array($value)) {
                // Check if it's an associative array or indexed array
                if (self::isAssociativeArray($value)) {
                    $subnode = $xml->addChild($key);
                    self::arrayToXmlRecursive($value, $subnode);
                } else {
                    // Indexed array - create multiple elements
                    foreach ($value as $item) {
                        if (is_array($item)) {
                            $subnode = $xml->addChild($key);
                            self::arrayToXmlRecursive($item, $subnode);
                        } else {
                            $xml->addChild($key, self::escapeXmlValue((string) $item));
                        }
                    }
                }
            } else {
                $xml->addChild($key, self::escapeXmlValue((string) $value));
            }
        }
    }

    /**
     * Convert XML object to array.
     *
     * @return array<mixed>
     */
    private static function xmlObjectToArray(\SimpleXMLElement $xmlObject): array
    {
        $array = [];

        // Get attributes
        $attributes = $xmlObject->attributes();
        if ($attributes) {
            foreach ($attributes as $key => $value) {
                $array['@'.$key] = (string) $value;
            }
        }

        // Get children
        $children = $xmlObject->children();
        if (count($children) > 0) {
            foreach ($children as $key => $child) {
                $childArray = self::xmlObjectToArray($child);

                // Handle multiple children with same name
                if (isset($array[$key])) {
                    if (! is_array($array[$key]) || ! isset($array[$key][0])) {
                        $array[$key] = [$array[$key]];
                    }
                    $array[$key][] = $childArray;
                } else {
                    $array[$key] = $childArray;
                }
            }
        } else {
            // Leaf node
            $value = (string) $xmlObject;
            if ($value !== '') {
                if (count($attributes) > 0) {
                    $array['@value'] = $value;
                } else {
                    // Return as array with value for consistency
                    return ['@value' => $value];
                }
            }
        }

        return $array;
    }

    /**
     * Check if array is associative.
     *
     * @param  array<mixed>  $array
     */
    private static function isAssociativeArray(array $array): bool
    {
        if (empty($array)) {
            return false;
        }

        return array_keys($array) !== range(0, count($array) - 1);
    }

    /**
     * Sanitize key for XML element name.
     */
    private static function sanitizeXmlKey(string $key): string
    {
        // Remove invalid XML characters
        $key = preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', $key);

        // Ensure it starts with a letter or underscore
        if (! preg_match('/^[a-zA-Z_]/', $key)) {
            $key = 'item_'.$key;
        }

        return $key;
    }

    /**
     * Escape XML value.
     */
    private static function escapeXmlValue(string $value): string
    {
        return htmlspecialchars($value, ENT_XML1, 'UTF-8');
    }
}

