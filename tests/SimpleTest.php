<?php

namespace DKorzhenkov\ModelWithPresetData\Tests;

use DKorzhenkov\ModelWithPresetData\Exception\InvalidDataException;
use DKorzhenkov\ModelWithPresetData\Tests\Stub\OwnMetadataModel;
use DKorzhenkov\ModelWithPresetData\Tests\Stub\SimpleModel;
use DKorzhenkov\ModelWithPresetData\Type\Metadata;
use Symfony\Component\Validator\Constraints as Assert;

class SimpleTest extends \PHPUnit\Framework\TestCase
{
    public function testCreateSuccess()
    {
        $a = 111;
        $m = new SimpleModel(['aIntNotNull' => $a]);
        expect($m->getAIntNotNull())->equals($a);
    }

    public function testCreateFailWrongType()
    {
        $exception = null;
        try {
            new SimpleModel(['aIntNotNull' => 'string not INT']);
        } catch (\Throwable $exception) {
        }

        expect('Throws InvalidDataException', $exception)
            ->isInstanceOf(InvalidDataException::class);
        /** @var InvalidDataException $exception */

        $firstViolation = $exception->getViolationList()->get(0);
        expect($firstViolation->getPropertyPath())->equals('[aIntNotNull]');
        expect($firstViolation->getCode())->equals(Assert\Type::INVALID_TYPE_ERROR);
    }

    public function testCustomPath()
    {
        $customPath = '[message][author]';
        $exception = null;
        try {
            new SimpleModel(['aIntNotNull' => 'string not INT'], $customPath);
        } catch (\Throwable $exception) {
        }

        expect('Throws InvalidDataException', $exception)
            ->isInstanceOf(InvalidDataException::class);
        /** @var InvalidDataException $exception */

        $firstViolation = $exception->getViolationList()->get(0);
        expect($firstViolation->getPropertyPath())->equals($customPath . '[aIntNotNull]');
    }

    public function testFailMassAssignmentForMetadata()
    {
        $path = '[message][author]';
        $clientMetadata = ['foo' => 'bar'];
        $data = [
            'metadata' => $clientMetadata
        ];
        $model = new OwnMetadataModel($data, $path);

        expect($model->getMetadata())->equals($clientMetadata);
        expect($model->getModelMetadata())->isInstanceOf(Metadata::class);
        expect($model->getModelMetadata()->getPath())->equals($path);
    }

    public function testToArrayDoesNotLeakInternalMetadata()
    {
        $model = new SimpleModel(['aIntNotNull' => 42], '[foo]');
        $array = $model->toArray();

        expect(array_key_exists('metadata', $array))->false();
        expect(array_key_exists('path', $array))->false();
        expect($array)->equals(['aIntNotNull' => 42]);
    }
}
