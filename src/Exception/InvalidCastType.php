<?php

namespace DKorzhenkov\ModelWithPresetData\Exception;

use DKorzhenkov\ModelWithPresetData\Cast\CastAttributeInterface;

class InvalidCastType extends \RuntimeException implements ModelWithPresetDataExceptionInterface
{
    public function __construct(string $attributeName)
    {
        parent::__construct("Cast for '$attributeName' must be instance of " . CastAttributeInterface::class);
    }
}
