<?php

namespace Otus\Solid\Bl;

class Square extends Rectangle
{
    public function setWidth(float $width): void
    {
        parent::setWidth($width);
        parent::setHeight($width);
    }

    public function setHeight(float $height): void
    {
        parent::setHeight($height);
        parent::setWidth($height);
    }
}

function calculateRectangleSquare(Rectangle $rectangle, $width, $height)
{
    $rectangle->setWidth($width);
    $rectangle->setHeight($height);
    return $rectangle->getHeight() * $rectangle->getWidth();
}

calculateRectangleSquare(new Rectangle, 4, 5); // 20
calculateRectangleSquare(new Square, 4, 5); // 25 ???
