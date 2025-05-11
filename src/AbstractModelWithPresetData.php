<?php

namespace DKorzhenkov\ModelWithPresetData;

use DKorzhenkov\ModelWithPresetData\Cast\CastAttributeInterface;
use DKorzhenkov\ModelWithPresetData\Exception\InvalidCastType;
use DKorzhenkov\ModelWithPresetData\Exception\InvalidDataException;
use DKorzhenkov\ModelWithPresetData\Exception\ModelWithPresetDataExceptionInterface;
use DKorzhenkov\ModelWithPresetData\Exception\PropertyNotSettableException;
use Symfony\Component\Validator\Validation;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Component\Validator\Constraints as Assert;

abstract class AbstractModelWithPresetData
{
    /** @var string */
    private $path;

    /**
     * @param array $data
     * @param string $path Model path of the context. Example: "[message][author]".
     * @throws InvalidDataException if [[data]] is invalid.
     * @throws ModelWithPresetDataExceptionInterface
     */
    public function __construct(array $data, string $path = '')
    {
        $this->path = $path;
        $this->castAttributes($data);

        $props = array_flip($this->getSettableProperties());
        foreach ($this->validateData($data) as $propertyName => $propertyValue) {
            if (array_key_exists($propertyName, $props)) {
                $this->{$propertyName} = $propertyValue;
            } else {
                throw new PropertyNotSettableException($propertyName);
            }
        }
    }

    public function getPath(): string
    {
        return $this->path;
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
     * @return string[] Properties names.
     */
    final protected function getSettableProperties(): array
    {
        $reflect = new \ReflectionClass($this);
        $props = $reflect->getProperties(\ReflectionProperty::IS_PUBLIC | \ReflectionProperty::IS_PROTECTED);
        $propsNames = [];
        foreach ($props as $prop) {
            if ($prop->isStatic()) {
                continue;
            }

            $propsNames[] = $prop->getName();
        }

        return $propsNames;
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
            ->atPath($this->path)
            ->validate($data, $rules)
            ->getViolations();

        if ($violations->count()) {
            throw new InvalidDataException(get_class($this), $violations);
        }

        return array_intersect_key($data, array_flip(array_keys($rules->fields)));
    }
}
