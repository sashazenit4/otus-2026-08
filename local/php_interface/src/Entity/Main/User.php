<?php

namespace Otus\Entity\Main;

class User
{
    public string $email;
    public string $name;
    public string $lastName;

    public function __toString()
    {
        return sprintf("Почта: %s;<br>Фамилия: %s;<br>Имя: %s.", $this->email, $this->lastName, $this->name);
    }
}
