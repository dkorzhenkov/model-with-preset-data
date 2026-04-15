<?php

namespace DKorzhenkov\ModelWithPresetData\Tests\Stub;

use DKorzhenkov\ModelWithPresetData\AbstractModelWithPresetData;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

class ExtraRulesModel extends AbstractModelWithPresetData
{
    protected $a;
    protected $b;

    protected function getRules(array $data): Assert\Collection
    {
        return new Assert\Collection([
            'fields' => [
                'a' => [new Assert\Type(['type' => 'int'])],
                'b' => [new Assert\Type(['type' => 'int'])],
            ],
            'allowExtraFields' => false,
            'allowMissingFields' => false,
        ]);
    }

    protected function getExtraRules(array $data): array
    {
        return [
            new Assert\Callback(function ($value, ExecutionContextInterface $context) {
                if (!is_array($value)) {
                    return;
                }
                if (isset($value['a'], $value['b']) && $value['a'] >= $value['b']) {
                    $context->buildViolation('a must be less than b')
                        ->atPath('[a]')
                        ->setCode('A_LT_B')
                        ->addViolation();
                }
            }),
        ];
    }

    public function getA()
    {
        return $this->a;
    }

    public function getB()
    {
        return $this->b;
    }
}
