<?php

namespace Modules\Patient\App\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Patient\App\Transformers\OrderResource;

class PatientResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'patient' => [
                'id' => $this->id,
                'name' => $this->name,
                'surname' => $this->surname,
                'sex' => $this->sex,
                'birthDate' => $this->birth_date,
            ],
            'orders' => OrderResource::collection($this->whenLoaded('orders')),
        ];
    }
}