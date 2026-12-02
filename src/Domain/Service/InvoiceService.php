<?php

namespace CleanPhp\Invoicer\Domain\Service;

use CleanPhp\Invoicer\Domain\Factory\InvoiceFactory;
use CleanPhp\Invoicer\Domain\Repository\OrderRepositoryInterface;

class InvoiceService{

    public function __construct(protected OrderRepositoryInterface $orderRepository,protected InvoiceFactory $invoiceFactory)
    {
        //
    }

    public function generateInvoices(){
        $orders = $this->orderRepository->getUninvoicedOrders();
        $invoices = [];
        foreach($orders as $order){
            $invoices[] = $this->invoiceFactory->createFromOrder($order);
        }
        return $invoices;
    }
}
