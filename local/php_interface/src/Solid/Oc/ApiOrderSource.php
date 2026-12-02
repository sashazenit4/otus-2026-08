<?php

namespace Otus\Solid\Oc;

class ApiOrderSource implements IOrderSource
{
    public function load(int $orderID);
    public function save($order);
    public function update($order);
    public function delete($order);
}
