<?php

namespace DKorzhenkov\ModelWithPresetData\Traits;

trait ToArrayExceptNullTrait
{
    /**
     * @return array Except null values
     */
    public function toArray(): array
    {
        return array_filter(get_object_vars($this), function($v) {
            return !is_null($v);
        });
    }
}
