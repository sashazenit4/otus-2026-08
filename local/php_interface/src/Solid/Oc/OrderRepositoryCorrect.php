<?php

namespace Otus\Solid\Oc;

class OrderRepositoryCorrect
{
    private IOrderSource $source;

    public function setSource(IOrderSource $source)
    {
        $this->source = $source;
    }

    public function load(int $orderID)
    {
        return $this->source->load($orderID);
    }

    public function save($order)
    {/*...*/
    }

    public function update($order)
    {/*...*/
    }
}
