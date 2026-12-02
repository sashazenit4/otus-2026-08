<?php

namespace Otus\Solid\Bl;

class Square
{
    protected float $size;

    public function setSize($size)
    {
        $this->size = $size;
    }

    public function getSize()
    {
        return $this->size;
    }
}
