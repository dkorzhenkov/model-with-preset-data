<?php

namespace DKorzhenkov\ModelWithPresetData\Tests\Cast;

use DKorzhenkov\ModelWithPresetData\Tests\Stub\ParentSimpleModel;
use DKorzhenkov\ModelWithPresetData\Tests\Stub\SimpleModel;

class CastsTest extends \PHPUnit\Framework\TestCase
{
    public function testCastFromArray()
    {
        $simpleModelNotNull = SimpleModel::makeWithRandomInt('[simpleModelNotNull]');
        $model = new ParentSimpleModel([
            'simpleModelNotNull' => $simpleModelNotNull->toArray(),
        ]);

        expect($model->getSimpleModelNotNull())->equals($simpleModelNotNull);
    }
}
