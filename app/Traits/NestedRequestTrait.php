<?php

namespace App\Traits;

trait NestedRequestTrait
{
    protected function nested($prefix, $rules)
    {
        $nested_rules = [];
        foreach ($rules as $key => $value) {
            $nested_rules["$prefix.$key"] = $value;
        }
        return $nested_rules;
    }
}