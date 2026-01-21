<?php

namespace RedJasmine\Project\Domain\Data;

use RedJasmine\Project\Domain\Models\Enums\ProjectRoleStatus;
use RedJasmine\Support\Foundation\Data\Data;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Casts\EnumCast;

class ProjectRoleData extends Data
{

    public int    $projectId;
    public string $name;
    public string $code;
    public ?string $description = null;
    public bool   $isSystem = false;
    public int    $sort     = 0;

    #[WithCast(EnumCast::class, ProjectRoleStatus::class)]
    public ProjectRoleStatus $status = ProjectRoleStatus::ACTIVE;
}
