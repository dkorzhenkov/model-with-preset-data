<?php

namespace DKorzhenkov\ModelWithPresetData\Tests\Cast;

use DKorzhenkov\ModelWithPresetData\AbstractModelWithPresetData;
use DKorzhenkov\ModelWithPresetData\Cast\ArrayToModelCast;
use DKorzhenkov\ModelWithPresetData\Exception\InvalidArgumentException;
use DKorzhenkov\ModelWithPresetData\Exception\InvalidDataException;
use DKorzhenkov\ModelWithPresetData\Tests\Stub\SimpleModel;

class ArrayToModelCastTest extends \PHPUnit\Framework\TestCase
{
    public function testCastFromArray()
    {
        $exampleModel = SimpleModel::makeWithRandomInt('[foo][bar]');
        $cast = new ArrayToModelCast(SimpleModel::class, false);
        $result = $cast->get(SimpleModel::makeWithRandomInt('[foo]'), 'bar', $exampleModel->toArray());
        expect($result)->equals($exampleModel);
    }

    public function testInvalidTargetClass()
    {
        $className = get_class(new \stdClass());
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(sprintf(
            'Target class "%s" must be an instance of %s',
            $className, AbstractModelWithPresetData::class
        ));

        new ArrayToModelCast($className, true);
    }

    public function testNullOnNullable()
    {
        $cast = new ArrayToModelCast(SimpleModel::class, true);
        $result = $cast->get(SimpleModel::makeWithRandomInt(), 'test', null);
        expect($result)->null();
    }

    public function testInvalidDataOnNotNullable()
    {
        $this->expectException(InvalidDataException::class);

        $cast = new ArrayToModelCast(SimpleModel::class, false);
        $cast->get(SimpleModel::makeWithRandomInt(), 'test', null);
    }

    public function testAlreadyModel()
    {
        $model = SimpleModel::makeWithRandomInt();
        $cast = new ArrayToModelCast(SimpleModel::class, false);
        $result = $cast->get(SimpleModel::makeWithRandomInt(), 'test', $model);
        expect($result)->equals($model);
    }
}
