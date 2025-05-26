<?php

namespace DKorzhenkov\ModelWithPresetData;

use DKorzhenkov\ModelWithPresetData\Cast\CastAttributeInterface;
use DKorzhenkov\ModelWithPresetData\Exception\InvalidCastType;
use DKorzhenkov\ModelWithPresetData\Exception\InvalidDataException;
use DKorzhenkov\ModelWithPresetData\Exception\ModelWithPresetDataExceptionInterface;
use DKorzhenkov\ModelWithPresetData\Exception\PropertyNotSettableException;
use DKorzhenkov\ModelWithPresetData\Type\Metadata;
use Symfony\Component\Validator\Validation;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Component\Validator\Constraints as Assert;

abstract class AbstractModelWithPresetData
{
    /** @var Metadata */
    private $metadata;

    /**
     * @param array $data
     * @param string $path Model path of the context. Example: "[message][0][author]".
     * @throws InvalidDataException if [[data]] is invalid.
     * @throws ModelWithPresetDataExceptionInterface
     */
    public function __construct(array $data, string $path = '')
    {
        $this->metadata = new Metadata($path);
        $this->castAttributes($data);

        $this->fillModel($this->validateData($data));
    }

    protected function fillModel(array $data)
    {
        $props = $this->getSettableProperties();
        foreach ($data as $propertyName => $propertyValue) {
            if (array_key_exists($propertyName, $props)) {
                $props[$propertyName]->setValue($this, $propertyValue);
            } else {
                throw new PropertyNotSettableException($propertyName);
            }
        }
    }

    /**
     * @deprecated {@see getModelMetadata()}
     */
    public function getPath(): string
    {
        return $this->metadata->getPath();
    }

    public function getModelMetadata(): Metadata
    {
        return $this->metadata;
    }

    protected function getValidator(): ValidatorInterface
    {
        return Validation::createValidator();
    }

    abstract protected function getRules(array $data): Assert\Collection;

    /**
     * @return CastAttributeInterface[] Key as attribute name
     */
    protected function getCasts(): array
    {
        return [];
    }

    /**
     * @throws InvalidDataException
     */
    protected function castAttributes(array &$data): void
    {
        foreach ($this->getCasts() as $attribute => $cast) {
            if (! ($cast instanceof CastAttributeInterface)) {
                throw new InvalidCastType($attribute);
            }

            if (! array_key_exists($attribute, $data)) {
                continue;
            }

            $data[$attribute] = $cast->get($this, $attribute, $data[$attribute]);
        }
    }

    /**
     * @return \ReflectionProperty[] Properties names, index by name
     */
    final protected function getSettableProperties(): array
    {
        $reflect = new \ReflectionClass($this);
        $props = $reflect->getProperties(\ReflectionProperty::IS_PUBLIC | \ReflectionProperty::IS_PROTECTED);
        $result = [];
        foreach ($props as $prop) {
            if ($prop->isStatic()) {
                continue;
            }

            $result[$prop->getName()] = $prop;
            $prop->setAccessible(true);
        }

        return $result;
    }

    /**
     * @param array $data
     * @return array Attributes and values that were validated.
     * @throws InvalidDataException
     */
    protected function validateData(array $data): array
    {
        $rules = $this->getRules($data);
        $violations =  $this->getValidator()->startContext($data)
            ->atPath($this->metadata->getPath())
            ->validate($data, $rules)
            ->getViolations();

        if ($violations->count()) {
            throw new InvalidDataException(get_class($this), $violations);
        }

        return array_intersect_key($data, array_flip(array_keys($rules->fields)));
    }
}
