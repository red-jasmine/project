<?php

namespace RedJasmine\Project\Infrastructure\Repositories;

use Illuminate\Database\Eloquent\Collection;
use RedJasmine\Project\Domain\Models\Project;
use RedJasmine\Project\Domain\Models\ProjectRole;
use RedJasmine\Project\Domain\Repositories\ProjectRoleRepositoryInterface;
use RedJasmine\Support\Domain\Queries\Query;
use RedJasmine\Support\Infrastructure\Repositories\Repository;

class ProjectRoleRepository extends Repository implements ProjectRoleRepositoryInterface
{
    protected static string $modelClass = ProjectRole::class;

    public function findByProjectAndCode(string $projectId, string $code): ?ProjectRole
    {
        // code 字段已移除，通过 name 查找（假设 code 和 name 相同或通过配置映射）
        return ProjectRole::where('team_type', Project::class)
            ->where('team_id', $projectId)
            ->where('name', $code)
            ->first();
    }

    public function findRolesByProject(string $projectId): Collection
    {
        return ProjectRole::where('team_type', Project::class)
            ->where('team_id', $projectId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function findSystemRoles(): Collection
    {
        $systemRoleNames = array_column(config('project.system_roles', []), 'name');
        return ProjectRole::where('team_type', Project::class)
            ->whereIn('name', $systemRoleNames)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function findRolesByStatus(string $projectId, string $status): Collection
    {
        // 状态字段已移除，此方法保留以兼容旧代码，但不再按状态过滤
        return ProjectRole::where('team_type', Project::class)
            ->where('team_id', $projectId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function codeExists(string $projectId, string $code, ?string $excludeId = null): bool
    {
        // code 字段已移除，通过 name 检查（假设 code 和 name 相同或通过配置映射）
        $query = ProjectRole::where('team_type', Project::class)
            ->where('team_id', $projectId)
            ->where('name', $code);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }

    public function getRolesCount(string $projectId): int
    {
        return ProjectRole::where('team_type', Project::class)
            ->where('team_id', $projectId)
            ->count();
    }

    /**
     * 应用过滤器，处理 project_id 到 team_id 的映射
     */
    protected function applyFilters($query, ?Query $queryObject = null)
    {
        $filters = parent::applyFilters($query, $queryObject);
        
        // 如果使用了 project_id 过滤器，映射到 team_id 和 team_type
        if (isset($filters['project_id'])) {
            $filters['team_id'] = $filters['project_id'];
            $filters['team_type'] = Project::class;
            unset($filters['project_id']);
        }
        
        return $filters;
    }

    protected function allowedFilters(?Query $query = null): array
    {
        return [
            'team_type',
            'team_id',
            'project_id', // 兼容旧代码，会自动映射到 team_id
            'name',
            'guard_name',
        ];
    }

    protected function allowedSorts(?Query $query = null): array
    {
        return [
            'id',
            'name',
            'guard_name',
            'created_at',
            'updated_at',
        ];
    }

    protected function allowedIncludes(?Query $query = null): array
    {
        return [
            'project',
        ];
    }
}
