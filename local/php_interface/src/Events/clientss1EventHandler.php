<?php

namespace Otus\Events;

class clientss1EventHandler implements EventHandlerInterface
{
    public function onBeforeAdd(array $fields): array
    {
        $fields['NAME'] = 'Клиент: ' . $fields['NAME'];
        $allIblockHandler = new AllIblockEventHandler();
        $fields = $allIblockHandler->onBeforeAdd($fields);
        return $fields;
    }

    public function onBeforeUpdate(array $fields): array
    {
        return $fields;
    }
}
