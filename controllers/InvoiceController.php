<?php
declare(strict_types=1);

require_once __DIR__ . '/../models/Invoice.php';

class InvoiceController
{
    // GET /invoices — return all invoices or filter by status
    public function index(Request $request): void
    {
        if (!empty($request->query['status'])) {
            $status   = $request->query['status'];
            $invoices = Invoice::findByStatus($status);
        } else {
            $invoices = Invoice::all();
        }
        Response::json($invoices);
    }

    // GET /invoices/{id} — return one invoice
    public function show(Request $request, string $id): void
    {
        $invoice = Invoice::find((int) $id);
        if (!$invoice) {
            Response::notFound('Invoice not found');
            return;
        }
        Response::json($invoice);
    }

    // POST /invoices — create a new invoice
    public function store(Request $request): void
    {
        $body = $request->body;

        // Validate required fields
        $errors = [];
        if (empty($body['customer_name'])) {
            $errors[] = 'customer_name is required';
        }
        if (empty($body['amount'])) {
            $errors[] = 'amount is required';
        }
        if (empty($body['token'])) {
            $errors[] = 'token is required';
        }

        if (!empty($errors)) {
            Response::error(implode(', ', $errors), 422);
            return;
        }

        $data = [
            'customer_name' => $body['customer_name'],
            'amount'        => (float) $body['amount'],
            'tax_rate'      => (float) ($body['tax_rate'] ?? 20.00),
            'discount_rate' => (float) ($body['discount_rate'] ?? 0.00),
            'status'        => 'draft',
            'token'         => $body['token']
        ];

        $invoice = Invoice::create($data);
        Response::json($invoice, 201);
    }

    // PUT /invoices/{id} — update an invoice
    public function update(Request $request, string $id): void
    {
        $invoice = Invoice::find((int) $id);
        if (!$invoice) {
            Response::notFound('Invoice not found');
            return;
        }

        $body = $request->body;
        $allowedStatuses = ['draft', 'sent', 'paid', 'cancelled'];

        if (isset($body['status']) && !in_array($body['status'], $allowedStatuses, true)) {
            Response::error('Invalid status', 400);
            return;
        }

        $data = [];
        if (isset($body['status']))        $data['status']        = $body['status'];
        if (isset($body['discount_rate'])) $data['discount_rate'] = (float) $body['discount_rate'];
        if (isset($body['tax_rate']))      $data['tax_rate']      = (float) $body['tax_rate'];

        if (empty($data)) {
            Response::error('No valid fields to update', 400);
            return;
        }

        $updated = Invoice::update((int) $id, $data);
        Response::json($updated);
    }

    // DELETE /invoices/{id} — delete an invoice
    public function destroy(Request $request, string $id): void
    {
        $invoice = Invoice::find((int) $id);
        if (!$invoice) {
            Response::notFound('Invoice not found');
            return;
        }

        Invoice::delete((int) $id);
        Response::json(['message' => 'Invoice deleted successfully']);
    }

    // GET /invoices/{id}/total — calculate total for one invoice
    public function total(Request $request, string $id): void
    {
        $invoice = Invoice::find((int) $id);
        if (!$invoice) {
            Response::notFound('Invoice not found');
            return;
        }

        $result = Invoice::calculateTotal($invoice);
        Response::json($result);
    }

    // GET /stats — return global statistics
    public function stats(Request $request): void
    {
        $invoices      = Invoice::all();
        $count         = count($invoices);
        $totalAmount   = 0;
        $totalTax      = 0;
        $totalDiscount = 0;
        $grandTotal    = 0;

        foreach ($invoices as $invoice) {
            $calc           = Invoice::calculateTotal($invoice);
            $totalAmount   += $calc['amount'];
            $totalTax      += $calc['tax_amount'];
            $totalDiscount += $calc['discount_amount'];
            $grandTotal    += $calc['total'];
        }

        Response::json([
            'invoice_count'   => $count,
            'total_amount'    => $totalAmount,
            'total_tax'       => $totalTax,
            'total_discount'  => $totalDiscount,
            'grand_total'     => $grandTotal
        ]);
    }
}