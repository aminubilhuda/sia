<?php

namespace App\Http\Traits;

trait TrimsInput
{
    protected function prepareForValidation(): void
    {
        $data = $this->all();
        array_walk_recursive($data, function (&$value) {
            if (is_string($value)) {
                $value = trim($value);
            }
        });
        $this->merge($data);
    }
}
