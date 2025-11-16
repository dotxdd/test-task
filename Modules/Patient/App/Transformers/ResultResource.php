<?php

namespace Modules\Patient\App\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;

class ResultResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'name' => $this->test_name,
            'value' => $this->test_value,
            'reference' => $this->test_reference,
        ];
    }
}