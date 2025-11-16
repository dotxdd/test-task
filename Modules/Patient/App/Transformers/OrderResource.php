<?php

namespace Modules\Patient\App\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Patient\App\Transformers\ResultResource;

class OrderResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'orderId' => $this->external_order_id,
            'results' => ResultResource::collection($this->whenLoaded('results')),
        ];
    }
}