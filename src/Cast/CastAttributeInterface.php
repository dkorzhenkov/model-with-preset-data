<?php

namespace DKorzhenkov\ModelWithPresetData\Cast;

use DKorzhenkov\ModelWithPresetData\AbstractModelWithPresetData;
use DKorzhenkov\ModelWithPresetData\Exception\InvalidDataException;

interface CastAttributeInterface
{
    /**
     * @throws InvalidDataException
     */
    public function get(AbstractModelWithPresetData $model, string $key, $value);
}
