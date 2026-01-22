<?php

namespace RedJasmine\Project\Application\Validators;

use RedJasmine\Project\Application\Services\ProjectApplicationService;
use RedJasmine\Support\Domain\Contracts\UserInterface;

class ProjectRoleValidator
{
    public function __construct(
        protected ProjectApplicationService $service
    ) {
    }

    /**
     * 验证项目角色创建
     */
    public function validateCreate(array $data): array
    {
        $errors = [];

        // 验证项目存在
        $project = $this->service->find($data['project_id']);
        if (!$project) {
            $errors['project_id'] = ['项目不存在'];
            return $errors;
        }

        // 验证权限
        if (!$this->service->hasPermission($project, $data['creator'], 'role.create')) {
            $errors['permission'] = ['没有权限创建角色'];
        }

        // 验证角色名称
        if (empty($data['name'])) {
            $errors['name'] = ['角色名称不能为空'];
        } elseif (strlen($data['name']) > 255) {
            $errors['name'] = ['角色名称长度不能超过255个字符'];
        }

        // 验证角色名称唯一性（在同一项目内）
        if ($this->service->roleRepository->codeExists($data['project_id'], $data['name'])) {
            $errors['name'] = ['该角色名称已存在'];
        }

        return $errors;
    }

    /**
     * 验证项目角色更新
     */
    public function validateUpdate(array $data): array
    {
        $errors = [];

        // 验证角色存在
        $role = $this->service->roleRepository->find($data['id']);
        if (!$role) {
            $errors['id'] = ['项目角色不存在'];
            return $errors;
        }

        $project = $this->service->find($role->project_id);
        if (!$project) {
            $errors['project'] = ['项目不存在'];
            return $errors;
        }

        // 验证权限
        if (!$this->service->hasPermission($project, $data['operator'], 'role.edit')) {
            $errors['permission'] = ['没有权限编辑角色'];
        }

        // 验证角色名称
        if (!empty($data['name']) && strlen($data['name']) > 255) {
            $errors['name'] = ['角色名称长度不能超过255个字符'];
        }

        // 验证角色名称唯一性（在同一项目内，排除当前角色）
        if (!empty($data['name']) && $this->service->roleRepository->codeExists($role->project_id, $data['name'], $data['id'])) {
            $errors['name'] = ['该角色名称已存在'];
        }

        return $errors;
    }

    /**
     * 验证项目角色删除
     */
    public function validateDelete(string $roleId, UserInterface $operator): array
    {
        $errors = [];

        $role = $this->service->roleRepository->find($roleId);
        if (!$role) {
            $errors['role_id'] = ['项目角色不存在'];
            return $errors;
        }

        $project = $this->service->find($role->project_id);
        if (!$project) {
            $errors['project'] = ['项目不存在'];
            return $errors;
        }

        // 验证权限
        if (!$this->service->hasPermission($project, $operator, 'role.delete')) {
            $errors['permission'] = ['没有权限删除角色'];
        }

        // 验证角色是否被使用
        $memberCount = $this->service->memberRepository->findMembersByProject($role->project_id)
            ->where('role_id', $role->id)
            ->count();
        if ($memberCount > 0) {
            $errors['in_use'] = ['角色正在被使用，不能删除'];
        }

        return $errors;
    }

}
