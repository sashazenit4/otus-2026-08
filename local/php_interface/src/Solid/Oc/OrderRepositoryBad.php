<?php

namespace Otus\Sold\Sr;

use PDO;

class OrderRepositoryBad
{
    public object $config;

    public function load(int $orderId)
    {
        $pdo = new PDO($this->config->getDsn(), $this->config->getDBUser(), $this->config->getDBUserPassword());
        $statement = $pdo->prepare('SELECT * FROM `b_order` WHERE id=:id');

        $query = $statement->execute([
            ':id' => $orderId,
        ]);

        return $query->fetchObject('Order');
    }

    public function save()
    {/*...*/
    }

    public function update()
    {/*...*/
    }

    public function delete()
    {/*...*/
    }
}
