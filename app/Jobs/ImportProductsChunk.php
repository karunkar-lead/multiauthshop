<?php

namespace App\Jobs;

use App\Models\Product;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ImportProductsChunk implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected array $rows;

    public function __construct(array $rows)
    {
        $this->rows = $rows;
    }

    public function handle(): void
    {
        foreach ($this->rows as $row) {
            Product::updateOrCreate(
                ['name' => $row['name'] ?? null], // unique condition
                [
                    'description' => $row['description'] ?? null,
                    'price'       => $row['price'] ?? null,
                    'stock'       => $row['stock'] ?? null,
                    'image'       => $row['image'] ?? null,   // make sure fillable + CSV header match
                    'category'    => $row['category'] ?? null // make sure fillable + CSV header match
                ]
            );
        }
    }
}
