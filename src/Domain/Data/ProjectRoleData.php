<?php

namespace RedJasmine\Project\Domain\Data;

use RedJasmine\Support\Foundation\Data\Data;

class ProjectRoleData extends Data
{
    public int    $projectId;
    public string $name;
    public ?string $guardName = null;
}
