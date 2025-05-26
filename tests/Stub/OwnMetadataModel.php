<?php

namespace DKorzhenkov\ModelWithPresetData\Tests\Stub;

use DKorzhenkov\ModelWithPresetData\AbstractModelWithPresetData;
use DKorzhenkov\ModelWithPresetData\Traits\ToArrayExceptNullTrait;
use Symfony\Component\Validator\Constraints as Assert;

class OwnMetadataModel extends AbstractModelWithPresetData
{
    use ToArrayExceptNullTrait;

    /** @var array */
    protected $metadata;

    protected function getRules(array $data): Assert\Collection
    {
        return new Assert\Collection([
            'fields' => [
                'metadata' => [
                    new Assert\Type(['type' => 'array']),
                    new Assert\NotNull(),
                ],
            ],
            'allowExtraFields' => false,
            'allowMissingFields' => false,
        ]);
    }

    public function getMetadata(): array
    {
        return $this->metadata;
    }
}
