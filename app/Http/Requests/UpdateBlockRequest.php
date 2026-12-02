<?php

namespace App\Http\Requests;

class UpdateBlockRequest extends StoreBlockRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('block'));
    }
}
