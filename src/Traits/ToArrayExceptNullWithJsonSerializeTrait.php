<?php

namespace DKorzhenkov\ModelWithPresetData\Traits;

trait ToArrayExceptNullWithJsonSerializeTrait
{
    use ToArrayExceptNullTrait;

    public function jsonSerialize()
    {
        return $this->toArray();
    }
}
