<?php

namespace CleanPhp\Invoicer\Domain\Entity;

class Customer extends AbstractEntity{
    protected string $name;
    protected string $email;

    public function setName(string $name): static
    {
        $this->name = $name;
        return $this;
    }

    public function getName() : string{
        return $this->name;
    }

    public function setEmail(string $email) : static{
        $this->email = $email;
        return $this;
    }

    public function getEmail() : string{
        return $this->email;
    }
}
