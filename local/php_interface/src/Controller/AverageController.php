<?php

namespace Otus\Controller;

class BadController
{
    private DataBaseSource $dbSource;
    private BitrixSmartProcessSource $bitrixSpSource;
    private External1CSource $_1cSource;
    private DBSourceInterface $source;

    public function handleRequest($rule)
    {
        if ($rule === '1') {
            $this->source = $this->dbSource;
        } elseif ($rule === '2') {
            $this->source = $this->bitrixSpSource;
        } else {
            $this->source = $this->_1cSource;
        }

        return $this->source->read();
    }
}
