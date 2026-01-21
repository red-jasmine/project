<?php

namespace RedJasmine\Project\Domain\Policies;

use Illuminate\Auth\Access\HandlesAuthorization;
use RedJasmine\Support\Domain\Policies\HasDefaultPolicy;
use RedJasmine\Project\Domain\Models\ProjectGroup as Model;

class ProjectGroupPolicy
{
    use HandlesAuthorization;

    public static function getModel() : string
    {
        return Model::class;
    }

    use HasDefaultPolicy;
}
