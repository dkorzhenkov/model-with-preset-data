<?php

namespace DKorzhenkov\ModelWithPresetData\Tests\Stub;

use DKorzhenkov\ModelWithPresetData\AbstractModelWithPresetData;
use DKorzhenkov\ModelWithPresetData\Cast\ArrayToModelCast;
use Symfony\Component\Validator\Constraints as Assert;

class ParentSimpleModel extends AbstractModelWithPresetData
{
    protected $simpleModelNotNull;
    protected $simpleModelNullable = null;

    protected function getCasts(): array
    {
        return [
            'simpleModelNotNull' => new ArrayToModelCast(SimpleModel::class, false),
            'simpleModelNullable' => new ArrayToModelCast(SimpleModel::class, true),
        ];
    }

    protected function getRules(array $data): Assert\Collection
    {
        return new Assert\Collection([
            'fields' => [
                'simpleModelNotNull' => [
                    new Assert\Type(['type' => SimpleModel::class]),
                    new Assert\NotNull(),
                ],
                'simpleModelNullable' => new Assert\Optional([
                    new Assert\Type(['type' => SimpleModel::class]),
                ]),
            ],
            'allowExtraFields' => false,
            'allowMissingFields' => false,
        ]);
    }

    public function getSimpleModelNotNull(): SimpleModel
    {
        return $this->simpleModelNotNull;
    }

    public function getSimpleModelNullable(): ?SimpleModel
    {
        return $this->simpleModelNullable;
    }
}
