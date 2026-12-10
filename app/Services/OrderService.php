<?php

namespace App\Services;

use App\Models\Item;
use App\Models\Order;
use App\Models\OrderDetail;
use Carbon\Carbon;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function __construct(
        protected InvoiceService $invoiceService,
        protected StockService $stockService
    ) {}

    /**
     * Create order atomically with database transaction & stock validation
     *
     * @param  array  $itemsArray  Array of ['item_id' => int, 'qty' => float]
     *
     * @throws ValidationException
     */
    public function createOrder(array $itemsArray, int $paymentMethodId, int $userId): Order
    {
        if (empty($itemsArray)) {
            throw ValidationException::withMessages(['items' => 'Order harus memiliki minimal 1 item.']);
        }

        // Two cashiers at the same moment can draw the same invoice number: retry with a fresh one
        for ($attempt = 1; ; $attempt++) {
            try {
                return DB::transaction(fn () => $this->createOrderOnce($itemsArray, $paymentMethodId, $userId));
            } catch (UniqueConstraintViolationException $e) {
                if ($attempt >= 3) {
                    throw $e;
                }
            }
        }
    }

    private function createOrderOnce(array $itemsArray, int $paymentMethodId, int $userId): Order
    {
        $subtotal = 0;
        $orderItems = [];

        // 1. Validate items, prices, and pre-calculate subtotal
        foreach ($itemsArray as $entry) {
            $itemId = (int) $entry['item_id'];
            $qty = (float) $entry['qty'];

            if ($qty <= 0) {
                throw ValidationException::withMessages(['items' => 'Jumlah item harus lebih besar dari 0.']);
            }

            $item = Item::with(['price', 'stock'])->find($itemId);

            if (! $item) {
                throw ValidationException::withMessages(['items' => "Item ID {$itemId} tidak ditemukan."]);
            }

            $priceObj = $item->price;
            if (! $priceObj) {
                throw ValidationException::withMessages(['items' => "Item '{$item->name}' belum memiliki harga jual."]);
            }

            $price = (float) $priceObj->selling_price;
            $itemSubtotal = round($price * $qty, 2);
            $subtotal += $itemSubtotal;

            $orderItems[] = [
                'item' => $item,
                'qty' => $qty,
                'price' => $price,
                'subtotal' => $itemSubtotal,
            ];
        }

        $tax = round($subtotal * 0.11, 2);
        $total = $subtotal + $tax;

        // 2. Create Order Header
        $order = Order::create([
            'invoice_number' => $this->invoiceService->generateInvoiceNumber(),
            'user_id' => $userId,
            'payment_method_id' => $paymentMethodId,
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $total,
            'transaction_date' => Carbon::now(),
        ]);

        // 3. Create Details and Deduct Stock with locking
        foreach ($orderItems as $itemData) {
            OrderDetail::create([
                'order_id' => $order->id,
                'item_id' => $itemData['item']->id,
                'qty' => $itemData['qty'],
                'price' => $itemData['price'],
                'subtotal' => $itemData['subtotal'],
            ]);

            // Throws (and rolls back the whole order) when stock is insufficient
            $this->stockService->deductStock(
                itemId: $itemData['item']->id,
                quantity: $itemData['qty'],
                userId: $userId,
                orderId: $order->id,
                note: "Penjualan Order #{$order->invoice_number}"
            );
        }

        return $order->load(['orderDetails.item.uom', 'paymentMethod', 'user']);
    }
}
