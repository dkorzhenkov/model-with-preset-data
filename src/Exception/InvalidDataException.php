<?php

namespace DKorzhenkov\ModelWithPresetData\Exception;

use Symfony\Component\Validator\ConstraintViolationListInterface;

class InvalidDataException extends \Exception implements ModelWithPresetDataExceptionInterface
{
    /** @var string */
    private $class;
    /** @var ConstraintViolationListInterface  */
    protected $violationList;

    public function __construct(string $class, ConstraintViolationListInterface $violationList)
    {
        $this->class = $class;
        $this->violationList = $violationList;

        $errors = [];
        foreach ($violationList as $violation) {
            $errors[$violation->getPropertyPath()] = "{$violation->getPropertyPath()}: {$violation->getMessage()}";
        }
        $message = "$class data is invalid. Errors: " . PHP_EOL . implode(PHP_EOL, $errors);
        parent::__construct($message);
    }

    public function getClass(): string
    {
        return $this->class;
    }

    public function getViolationList(): ConstraintViolationListInterface
    {
        return $this->violationList;
    }
}
