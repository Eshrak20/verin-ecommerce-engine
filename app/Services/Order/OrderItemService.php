<?php

namespace App\Services\Order;

use App\Models\Order;

class OrderItemService
{
    public function createItems(Order $order, array $preparedItems): void
    {
        foreach ($preparedItems as $item) {
            $variant = $item['variant'];

            $order->items()->create([
                'product_id' => $variant->product_id,
                'variant_id' => $variant->id,
                'product_name' => $variant->product->name,
                'variant_name' => $item['variant_name'],
                'sku' => $variant->sku,
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'discount_amount' => 0,
                'line_total' => $item['line_total'],
                'product_snapshot' => [
                    'product_id' => $variant->product_id,
                    'product_name' => $variant->product->name,
                    'variant_id' => $variant->id,
                    'variant_name' => $item['variant_name'],
                    'sku' => $variant->sku,
                    'attributes' => $item['attribute_values'],
                    'unit_price' => $item['unit_price'],
                ],
            ]);
        }
    }
}