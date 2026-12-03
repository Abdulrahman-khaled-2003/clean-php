<?php

namespace CleanPhp\Invoicer\Domain\Entity;

use CleanPhp\Invoicer\Domain\Entity\Customer;

class Order{
    protected Customer $customer;
    protected int $orderNumber;
    protected int $total = 0;
    protected string $description;

    public function setCustomer(Customer $customer) : static{
        $this->customer = $customer;
        return $this;
    }

    public function getCustomer() : Customer{
        return $this->customer;
    }

    public function setOrderNumber(int $orderNumber) : static{
        $this->orderNumber = $orderNumber;
        return $this;
    }

    public function getOrderNumber() : int{
        return $this->orderNumber;
    }

    public function setDescription(string $description) : static{
        $this->description = $description;
        return $this;
    }

    public function getDescription () : string{
        return $this->description;
    }

    public function setTotal(float $total) : static{
        $this->total = $total;
        return $this;
    }

    public function getTotal() : float{
        return $this->total;
    }

}
