<?php

namespace App\Services;

use App\Models\Product;

class Cart
{
    private const KEY = 'cart';

    /** Lines keyed by "productId" or "productId-option-option", so one battery can sit in the cart with different services. */
    public static function items(): array
    {
        $items = session(self::KEY, []);

        // Lines saved before service options existed carry no key or options.
        foreach ($items as $key => $item) {
            $items[$key]['key'] ??= (string) $key;
            $items[$key]['options'] ??= [];
            $items[$key]['keys'] ??= [];
            $items[$key]['acid'] ??= null;
        }

        return $items;
    }

    public static function count(): int
    {
        return array_sum(array_column(self::items(), 'qty'));
    }

    public static function subtotal(): float
    {
        return array_sum(array_map(fn ($i) => $i['price'] * $i['qty'], self::items()));
    }

    /**
     * Subtotal split the way the client prices a battery: battery, electrolyte, technician and the old
     * battery credit (negative). Lines saved before this split count fully as battery price.
     *
     * @return array{battery: float, fill: float, install: float, exchange: float}
     */
    public static function breakdown(): array
    {
        $totals = ['battery' => 0.0, 'fill' => 0.0, 'install' => 0.0, 'exchange' => 0.0];
        foreach (self::items() as $item) {
            foreach ($item['parts'] ?? ['battery' => $item['price']] as $part => $amount) {
                $totals[$part] += $amount * $item['qty'];
            }
        }

        return $totals;
    }

    /** $options are service keys (exchange, fill, install); only the ones the product offers are kept and priced. */
    public static function add(Product $product, int $qty = 1, array $options = []): void
    {
        $offered = $product->serviceOptions();
        $options = array_values(array_intersect(array_keys($offered), $options));
        $key = implode('-', [$product->id, ...$options]);

        $items = self::items();
        if (isset($items[$key])) {
            $items[$key]['qty'] += $qty;
        } else {
            $items[$key] = [
                'key' => $key,
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'price' => $product->priceWithOptions($options),
                'image' => $product->image_url,
                'qty' => $qty,
                'options' => self::labels($offered, $options),
                'keys' => $options,
                // null: the battery has no electrolyte choice; false: ships without electrolyte.
                'acid' => isset($offered['fill']) ? in_array('fill', $options, true) : null,
                'fill_price' => $offered['fill'][2] ?? null,
                // Unit amounts behind 'price', for the price breakdown: battery plus each chosen service (exchange is negative).
                'parts' => ['battery' => (float) $product->price] + array_map(fn ($k) => $offered[$k][2], array_combine($options, $options)),
            ];
        }
        session([self::KEY => $items]);
    }

    /** Switch a line between "with electrolyte" and "without electrolyte", keeping its quantity and other services. */
    public static function setAcid(string $key, bool $with): void
    {
        $item = self::items()[$key] ?? null;
        $product = $item ? Product::find($item['id']) : null;
        if (! $item || ! $product) {
            return;
        }

        $keys = array_values(array_diff($item['keys'] ?? [], ['fill']));
        if ($with) {
            $keys[] = 'fill';
        }

        self::remove($key);
        self::add($product, (int) $item['qty'], $keys);
    }

    /** Readable service names for a line; a battery with the option says "Without electrolyte" when it is not chosen. */
    private static function labels(array $offered, array $options): array
    {
        $labels = array_map(fn ($k) => $offered[$k][0], $options);
        if (isset($offered['fill']) && ! in_array('fill', $options, true)) {
            $labels[] = 'Without electrolyte';
        }

        return $labels;
    }

    public static function update(string $key, int $qty): void
    {
        $items = self::items();
        if (isset($items[$key])) {
            if ($qty <= 0) {
                unset($items[$key]);
            } else {
                $items[$key]['qty'] = $qty;
            }
            session([self::KEY => $items]);
        }
    }

    public static function remove(string $key): void
    {
        $items = self::items();
        unset($items[$key]);
        session([self::KEY => $items]);
    }

    /** Line name as stored on the order, with the chosen services. */
    public static function lineName(array $item): string
    {
        return $item['options'] ? $item['name'].' ('.implode(', ', $item['options']).')' : $item['name'];
    }

    public static function clear(): void
    {
        session()->forget([self::KEY, 'coupon']);
    }
}
