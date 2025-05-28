CHANGELOG
===================

## 3.0.0 (2025-05-28)

No changes since 3.0.0-BETA1

## 3.0.0-BETA1 (2025-05-25)

* Make `ArrayToModelCast` to nullable by default
* Rework fill model method
* Make `AbstractModelWithPresetData::getSettableProperties()` return `\ReflectionProperty[]` instead of `string[]`
* Remove `AbstractModelWithPresetData::getPath()`
* Add `AbstractModelWithPresetData::getModelMetadata()`

## 2.2.0 (2025-05-11)
### Added
* Casts
* Model path of the context
* ToArrayExceptNullTrait
* ToArrayExceptNullWithJsonSerializeTrait
* Support for "symfony/validator": ">=3.0.0 <8.0.0"
* Makefile
* ModelWithPresetDataExceptionInterface

## 2.1.0 (2025-04-10)
### Changed
* Message of InvalidDataException changed to "$class data is invalid. Errors: ..."
### Added
* InvalidDataException::getClass() Fully qualified class name where errors occurred 

## 2.0.0 (2025-04-10)
 ### Changed
 * Pass $data to AbstractModelWithPresetData::getRules()
