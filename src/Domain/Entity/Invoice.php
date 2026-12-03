<?php

namespace CleanPhp\Invoicer\Domain\Entity;

use CleanPhp\Invoicer\Domain\Entity\Order;
use DateTime;

class Invoice{

    protected Order $order;
    protected DateTime $invoiceDate;
    protected int $total = 0;

    public function setOrder(Order $order) : static{
        $this->order = $order;
        return $this;
    }

    public function getOrder() : Order{
        return $this->order;
    }

    public function setInvoiceDate(DateTime $date) : static{
        $this->invoiceDate = $date;
        return $this;
    }

    public function getInvoiceDate() : DateTime{
        return $this->invoiceDate;
    }

    public function setTotal(float $total) : static{
        $this->total = $total;
        return $this;
    }

    public function getTotal() : float{
        return $this->total;
    }
}
