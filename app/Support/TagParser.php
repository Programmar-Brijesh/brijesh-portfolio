<?php

namespace App\Support;

class TagParser
{
    /**
     * Parse any string, JSON string, or array into a clean, normalized,
     * case-insensitively deduplicated list of individual tags.
     *
     * @param mixed $input
     * @return array<int, string>
     */
    public static function parse(mixed $input): array
    {
        if ($input === null || $input === '') {
            return [];
        }

        // If it's a JSON encoded array, decode it
        if (is_string($input)) {
            $trimmed = trim($input);
            if (str_starts_with($trimmed, '[') && str_ends_with($trimmed, ']')) {
                $decoded = json_decode($trimmed, true);
                if (is_array($decoded)) {
                    $input = $decoded;
                }
            }
        }

        // Prepare iterable items
        $rawItems = is_array($input) ? $input : explode(',', (string) $input);

        $result = [];
        $seen = [];

        foreach ($rawItems as $item) {
            if ($item === null || $item === '') {
                continue;
            }

            // If an array element is itself an array, parse recursively
            if (is_array($item)) {
                $subItems = self::parse($item);
                foreach ($subItems as $sub) {
                    $lower = mb_strtolower($sub);
                    if (!isset($seen[$lower])) {
                        $seen[$lower] = true;
                        $result[] = $sub;
                    }
                }
                continue;
            }

            // String item: split by comma to support comma-separated values
            $stringItem = (string) $item;
            $parts = explode(',', $stringItem);

            foreach ($parts as $part) {
                $cleaned = trim($part);
                if ($cleaned === '') {
                    continue;
                }

                $lower = mb_strtolower($cleaned);
                if (!isset($seen[$lower])) {
                    $seen[$lower] = true;
                    $result[] = $cleaned;
                }
            }
        }

        return array_values($result);
    }
}

