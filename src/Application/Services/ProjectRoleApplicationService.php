<?php

namespace RedJasmine\Project\Application\Services;

use RedJasmine\Project\Domain\Data\ProjectRoleData;
use RedJasmine\Project\Domain\Models\ProjectRole;
use RedJasmine\Project\Domain\Repositories\ProjectRoleRepositoryInterface;
use RedJasmine\Project\Domain\Transformers\ProjectRoleTransformer;
use RedJasmine\Support\Application\ApplicationService;

/**
 * 项目角色应用服务
 *
 * @method ProjectRole create(ProjectRoleData $command)
 * @method void update(ProjectRoleData $command)
 * @method void delete(ProjectRoleData $command)
 */
class ProjectRoleApplicationService extends ApplicationService
{
    /**
     * 命令钩子前缀
     * @var string
     */
    public static string $hookNamePrefix = 'project.application.role';

    /**
     * 定义模型
     * @var string
     */
    protected static string $modelClass = ProjectRole::class;

    /**
     * 仓库和转换器
     *
     * @param  ProjectRoleRepositoryInterface  $repository
     * @param  ProjectRoleTransformer  $transformer
     */
    public function __construct(
        public ProjectRoleRepositoryInterface $repository,
        public ProjectRoleTransformer $transformer,
    ) {
    }
}
