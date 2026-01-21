<?php

namespace RedJasmine\Project\Domain\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use RedJasmine\Support\Domain\Contracts\OwnerInterface;
use RedJasmine\Support\Domain\Models\Traits\HasOwner;
use RedJasmine\Support\Presets\Category\Domain\Models\BaseCategoryModel;

class ProjectGroup extends BaseCategoryModel implements OwnerInterface
{
    use HasOwner;

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class, 'group_id');
    }
}
