<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
       return [
           'id' => $this->id,
           'productName' => $this->name,
           'productPrice' => '$' . $this->price,
           'discountedPrice' => '$' . $this->price * 0.9,
           'discount' => '$' . $this->price * 0.1,
           'links' => [
               'self'   => route('api.v1.products.show', $this->id),
               'update' => route('api.v1.products.update', $this->id),
               'delete' => route('api.v1.products.destroy', $this->id),
           ],
       ];
    }
}
