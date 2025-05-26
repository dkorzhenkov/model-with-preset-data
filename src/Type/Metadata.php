<?php

namespace DKorzhenkov\ModelWithPresetData\Type;

class Metadata
{
    private $path;

    public function __construct(string $path)
    {
        $this->path = $path;
    }

    /**
     * @return string Model path of the context. Example: "[message][0][author]".
     */
    public function getPath(): string
    {
        return $this->path;
    }
}
