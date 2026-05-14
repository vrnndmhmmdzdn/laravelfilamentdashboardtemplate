<?php

namespace Modules\MembershipGym\Filament\Resources\Pages;

use Modules\MembershipGym\Filament\Resources\MemberResource;
use Filament\Resources\Pages\CreateRecord;

class CreateMember extends CreateRecord
{
    protected static string $resource = MemberResource::class;
}
