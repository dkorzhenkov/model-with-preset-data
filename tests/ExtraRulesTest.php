<?php

namespace DKorzhenkov\ModelWithPresetData\Tests;

use DKorzhenkov\ModelWithPresetData\Exception\InvalidDataException;
use DKorzhenkov\ModelWithPresetData\Tests\Stub\ExtraRulesModel;
use DKorzhenkov\ModelWithPresetData\Tests\Stub\SimpleModel;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

class ExtraRulesTest extends \PHPUnit\Framework\TestCase
{
    public function testExtraRulesPassed()
    {
        $m = new ExtraRulesModel(['a' => 1, 'b' => 2]);
        expect($m->getA())->equals(1);
        expect($m->getB())->equals(2);
    }

    public function testExtraRuleViolated()
    {
        $exception = null;
        try {
            new ExtraRulesModel(['a' => 5, 'b' => 2]);
        } catch (\Throwable $exception) {
        }

        expect('Throws InvalidDataException', $exception)
            ->isInstanceOf(InvalidDataException::class);
        /** @var InvalidDataException $exception */

        $violations = $exception->getViolationList();
        expect($violations->count())->equals(1);
        $v = $violations->get(0);
        expect($v->getCode())->equals('A_LT_B');
        expect($v->getPropertyPath())->equals('[a]');
    }

    public function testExtraAndCollectionViolationsCombined()
    {
        $exception = null;
        try {
            new ExtraRulesModel(['a' => 5, 'b' => 'not int']);
        } catch (\Throwable $exception) {
        }

        expect('Throws InvalidDataException', $exception)
            ->isInstanceOf(InvalidDataException::class);
        /** @var InvalidDataException $exception */

        // Both Collection's Type violation on [b] and extra Callback on [a] must be present
        $codes = [];
        foreach ($exception->getViolationList() as $v) {
            $codes[] = $v->getCode();
        }
        expect(in_array(Assert\Type::INVALID_TYPE_ERROR, $codes, true))->true();
        expect(in_array('A_LT_B', $codes, true))->true();
    }

    public function testDefaultExtraRulesIsEmptyForLegacyModels()
    {
        // SimpleModel doesn't override getExtraRules; behavior must remain unchanged.
        $m = new SimpleModel(['aIntNotNull' => 42]);
        expect($m->getAIntNotNull())->equals(42);
    }
}
