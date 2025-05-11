<?php

namespace DKorzhenkov\ModelWithPresetData\Cast;

use DKorzhenkov\ModelWithPresetData\AbstractModelWithPresetData;
use DKorzhenkov\ModelWithPresetData\Exception\InvalidArgumentException;

abstract class AbstractMixedToModelCast implements CastAttributeInterface
{
    protected $targetClassFqn;
    protected $nullable;

    /**
     * @param string $targetClassFqn
     */
    public function __construct(string $targetClassFqn, bool $nullable)
    {
        if (! is_a($targetClassFqn, AbstractModelWithPresetData::class, true)) {
            $error = sprintf(
                'Target class "%s" must be an instance of %s',
                $targetClassFqn, AbstractModelWithPresetData::class
            );
            throw new InvalidArgumentException($error);
        }

        $this->targetClassFqn = $targetClassFqn;
        $this->nullable = $nullable;
    }

    public function get(AbstractModelWithPresetData $model, string $key, $value)
    {
        if (null === $value && $this->nullable) {
            return null;
        }

        if ($value instanceof $this->targetClassFqn) {
            return $value;
        }

        return $this->makeTargetClass($model, $key, $value);
    }

    abstract protected function makeTargetClass(AbstractModelWithPresetData $model, string $key, $value);
}
