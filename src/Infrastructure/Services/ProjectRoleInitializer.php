<?php

namespace RedJasmine\Project\Infrastructure\Services;

use RedJasmine\Project\Domain\Models\Project;
use RedJasmine\Project\Domain\Models\ProjectRole;
use RedJasmine\Project\Domain\Repositories\ProjectRoleRepositoryInterface;

class ProjectRoleInitializer
{
    public function __construct(
        protected ProjectRoleRepositoryInterface $roleRepository
    ) {
    }

    /**
     * 为项目初始化系统角色
     */
    public function initializeSystemRoles(Project $project): void
    {
        $systemRoles = config('project.system_roles', []);

        foreach ($systemRoles as $roleConfig) {
            $this->createSystemRole($project, $roleConfig);
        }
    }

    /**
     * 创建系统角色
     */
    protected function createSystemRole(Project $project, array $roleConfig): ProjectRole
    {
        $role = ProjectRole::create([
            'project_id' => $project->id,
            'name' => $roleConfig['name'],
            'guard_name' => $roleConfig['guard_name'] ?? config('permission.default_guard_name', 'web'),
        ]);

        // 如果配置中有权限，则分配权限
        if (isset($roleConfig['permissions']) && is_array($roleConfig['permissions'])) {
            $role->syncPermissions($roleConfig['permissions']);
        }

        return $role;
    }

    /**
     * 检查项目是否有系统角色（通过名称前缀判断）
     */
    public function hasSystemRoles(Project $project): bool
    {
        $systemRoleNames = array_column(config('project.system_roles', []), 'name');
        return $this->roleRepository->findRolesByProject($project->id)
            ->whereIn('name', $systemRoleNames)
            ->isNotEmpty();
    }

    /**
     * 获取项目的系统角色（通过名称前缀判断）
     */
    public function getSystemRoles(Project $project): \Illuminate\Database\Eloquent\Collection
    {
        $systemRoleNames = array_column(config('project.system_roles', []), 'name');
        return $this->roleRepository->findRolesByProject($project->id)
            ->whereIn('name', $systemRoleNames);
    }
}
