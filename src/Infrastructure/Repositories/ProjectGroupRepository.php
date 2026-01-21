<?php

namespace RedJasmine\Project\Infrastructure\Repositories;

use RedJasmine\Project\Domain\Models\ProjectGroup;
use RedJasmine\Project\Domain\Repositories\ProjectGroupRepositoryInterface;
use RedJasmine\Support\Presets\Category\Infrastructure\Repositories\BaseCategoryRepository;

/**
 * 项目分组仓库实现
 *
 * 提供项目分组数据的读写操作统一实现
 */
class ProjectGroupRepository extends BaseCategoryRepository implements ProjectGroupRepositoryInterface
{
    protected static string $modelClass = ProjectGroup::class;
}
