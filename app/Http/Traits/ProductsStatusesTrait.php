<?php
namespace App\Http\Traits;
use App\Http\Enums\StatusEnums;
use App\Models\Status;

trait ProductsStatusesTrait
{
    public function DeActiveStatus()
    {
        return Status::all()->firstWhere('name', StatusEnums::DEACTIVE->value);

    }
    public function ActiveStatus()
    {
        return Status::all()->firstWhere('name', StatusEnums::ACTIVE->value);

    }
}
