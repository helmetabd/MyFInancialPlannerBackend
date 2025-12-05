<?php

namespace App\Traits;


trait ModelNameTrait
{
  public function getReadableModelName()
    {
        $modelFullPath = get_class($this);
        $modelName = explode('\\', $modelFullPath);
        return $modelName[count($modelName) - 1];
    }
}
