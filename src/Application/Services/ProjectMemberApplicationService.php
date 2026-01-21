<?php

namespace RedJasmine\Project\Application\Services;

use RedJasmine\Project\Domain\Data\ProjectMemberData;
use RedJasmine\Project\Domain\Models\ProjectMember;
use RedJasmine\Project\Domain\Repositories\ProjectMemberRepositoryInterface;
use RedJasmine\Project\Domain\Transformers\ProjectMemberTransformer;
use RedJasmine\Support\Application\ApplicationService;

/**
 * 项目成员应用服务
 *
 * @method ProjectMember create(ProjectMemberData $command)
 * @method void update(ProjectMemberData $command)
 * @method void delete(ProjectMemberData $command)
 */
class ProjectMemberApplicationService extends ApplicationService
{
    /**
     * 命令钩子前缀
     * @var string
     */
    public static string $hookNamePrefix = 'project.application.member';

    /**
     * 定义模型
     * @var string
     */
    protected static string $modelClass = ProjectMember::class;

    /**
     * 仓库和转换器
     *
     * @param  ProjectMemberRepositoryInterface  $repository
     * @param  ProjectMemberTransformer  $transformer
     */
    public function __construct(
        public ProjectMemberRepositoryInterface $repository,
        public ProjectMemberTransformer $transformer,
    ) {
    }
}
