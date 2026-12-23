<?php

namespace Otus\Controller;

class BestController
{
    public function __construct(private DBSourceInterface $source) {}

    public function handleRequest()
    {
        return $this->source->read();
    }
}
