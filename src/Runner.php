<?php

namespace Raccoon\HexletPhp\Runner;

function run()
{
    $collection = collect$collection = collect(['taylor', 'abigail', 'ivan'])->map(function ($name) {
        return strtoupper($name);
    });

    return $collection;
}
