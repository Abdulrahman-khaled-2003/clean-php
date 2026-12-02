<?php

namespace Tests\Feature;

use CleanPhp\Invoicer\Domain\Entity\Invoice;
use CleanPhp\Invoicer\Domain\Entity\Order;
use CleanPhp\Invoicer\Domain\Factory\InvoiceFactory;

it('should return an invoice object', function () {
        $order = new Order();
        $factory = new InvoiceFactory();
        $invoice = $factory->createFromOrder($order);
        expect($invoice)->toBeInstanceOf(Invoice::class);
});


it('should set the total of the invoice' , function(){
        $order = new Order();
        $order->setTotal(500);
        $factory = new InvoiceFactory;
        $invoice = $factory->createFromOrder($order);
        expect($invoice->getTotal())->toBe(500);
});


it('should associate the Order to the Invoice', function () {
        $order = new Order();
        $factory = new InvoiceFactory();
        $invoice = $factory->createFromOrder($order);
        expect($invoice->getOrder())->toBe($order);
});
