<?php

use CleanPhp\Invoicer\Domain\Entity\Invoice;
use CleanPhp\Invoicer\Domain\Entity\Order;
use CleanPhp\Invoicer\Domain\Factory\InvoiceFactory;
use CleanPhp\Invoicer\Domain\Repository\OrderRepositoryInterface;
use CleanPhp\Invoicer\Domain\Service\InvoiceService;

beforeEach(function () {
    $this->orderRepository = $this->prophesize(
        OrderRepositoryInterface::class
    );

    $this->invoiceFactory = $this->prophesize(
        InvoiceFactory::class
    );
});

it('gets uninvoiced orders from the repository', function () {
    $this->orderRepository
        ->getUninvoicedOrders()
        ->shouldBeCalled()
        ->willReturn([]);

    $service = new InvoiceService(
        $this->orderRepository->reveal(),
        $this->invoiceFactory->reveal()
    );

    $service->generateInvoices();
});

it('generates an invoice for each uninvoiced order', function () {
    $orders = [
        (new Order())->setTotal(400),
    ];

    $invoices = [
        (new Invoice())->setTotal(400),
    ];

    $this->orderRepository
        ->getUninvoicedOrders()
        ->willReturn($orders);

    $this->invoiceFactory
        ->createFromOrder($orders[0])
        ->willReturn($invoices[0]);

    $service = new InvoiceService(
        $this->orderRepository->reveal(),
        $this->invoiceFactory->reveal()
    );

    $result = $service->generateInvoices();

    expect($result)
        ->toBeArray()
        ->toHaveCount(count($orders));
});
