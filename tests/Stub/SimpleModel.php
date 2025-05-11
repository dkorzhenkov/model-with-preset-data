<?php

namespace DKorzhenkov\ModelWithPresetData\Tests\Stub;

use DKorzhenkov\ModelWithPresetData\AbstractModelWithPresetData;
use DKorzhenkov\ModelWithPresetData\Traits\ToArrayExceptNullTrait;
use Symfony\Component\Validator\Constraints as Assert;

class SimpleModel extends AbstractModelWithPresetData
{
    use ToArrayExceptNullTrait;

    protected $aIntNotNull;

    protected function getRules(array $data): Assert\Collection
    {
        return new Assert\Collection([
            'fields' => [
                'aIntNotNull' => [
                    new Assert\Type(['type' => 'int']),
                    new Assert\NotNull(),
                ],
            ],
            'allowExtraFields' => false,
            'allowMissingFields' => false,
        ]);
    }

    public function getAIntNotNull(): int
    {
        return $this->aIntNotNull;
    }

    public static function makeWithRandomInt(string $path = ''): self
    {
        return new self(
            [
                'aIntNotNull' => mt_rand(0, PHP_INT_MAX),
            ],
            $path
        );
    }
}
