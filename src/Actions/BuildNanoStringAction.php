<?php

declare(strict_types=1);

namespace Akira\QrCode\Actions;

use Akira\QrCode\ValueObjects\NanoData;

final class BuildNanoStringAction
{
    private const string PREFIX = 'nano:';

    public function handle(NanoData $data): string
    {
        $uri = self::PREFIX.$data->address;

        $params = $data->toArray();

        if ($params === []) {
            return $uri;
        }

        return $uri.'?'.http_build_query($params, encoding_type: PHP_QUERY_RFC3986);
    }
}
