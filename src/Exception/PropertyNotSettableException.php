<?php

namespace DKorzhenkov\ModelWithPresetData\Exception;

class PropertyNotSettableException extends \RuntimeException implements ModelWithPresetDataExceptionInterface
{
    private $propertyName;

    public function __construct(string $propertyName)
    {
        parent::__construct("Property \"$propertyName\" is not settable.");

        $this->propertyName = $propertyName;

    }

    public function getPropertyName(): string
    {
        return $this->propertyName;
    }
}
