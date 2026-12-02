<?php

namespace App\Http\Requests;

class UpdatePlaceRequest extends StorePlaceRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('place'));
    }
}
