<?php

namespace RedJasmine\Project\Application\Services;

use RedJasmine\Project\Domain\Models\ProjectGroup;
use RedJasmine\Project\Domain\Repositories\ProjectGroupRepositoryInterface;
use RedJasmine\Project\Domain\Transformers\ProjectGroupTransformer;
use RedJasmine\Support\Presets\Category\Application\Services\BaseCategoryApplicationService;

/**
 * 项目分组应用服务
 *
 * 提供项目分组相关的业务逻辑操作
 */
class ProjectGroupApplicationService extends BaseCategoryApplicationService
{
    public function __construct(
        public ProjectGroupRepositoryInterface $repository,
        public ProjectGroupTransformer $transformer
    ) {
    }

    protected static string $modelClass = ProjectGroup::class;
}
