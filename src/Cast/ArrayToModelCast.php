<?php

namespace DKorzhenkov\ModelWithPresetData\Cast;

use DKorzhenkov\ModelWithPresetData\AbstractModelWithPresetData;

class ArrayToModelCast extends AbstractMixedToModelCast
{
    public function __construct(string $targetClassFqn)
    {
        parent::__construct($targetClassFqn, true);
    }

    protected function makeTargetClass(AbstractModelWithPresetData $model, string $key, $value)
    {
        $normalizedValue = is_array($value) || ($value instanceof \ArrayAccess) ? $value : [];

        return new $this->targetClassFqn((array) $normalizedValue, $model->getModelMetadata()->getPath() . "[$key]");
    }
}
