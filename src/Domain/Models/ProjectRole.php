<?php

namespace RedJasmine\Project\Domain\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use RedJasmine\Permission\Models\Role;
use RedJasmine\Project\Domain\Models\Enums\ProjectMemberStatus;

class ProjectRole extends Role
{

    /**
     * 获取表名
     */
    public function getTable()
    {
        return 'roles';
    }

    /**
     * Boot 方法，设置默认值
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($role) {
            // 设置默认的 guard_name
            if (empty($role->guard_name)) {
                $role->guard_name = config('permission.default_guard_name', 'web');
            }
            // 如果是项目角色，设置 team_type
            if (empty($role->team_type) && isset($role->attributes['project_id'])) {
                $role->team_type = 'Project';
                $role->team_id = $role->attributes['project_id'];
                unset($role->attributes['project_id']);
            }
        });
    }

    // 关联关系
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'team_id', 'id');
    }

    /**
     * 设置项目 ID（通过 team_id 和 team_type）
     */
    public function setProjectIdAttribute($value): void
    {
        $this->attributes['team_id'] = $value;
        $this->attributes['team_type'] = 'Project';
    }

    /**
     * 获取项目 ID（从 team_id）
     */
    public function getProjectIdAttribute()
    {
        if ($this->team_type === 'Project') {
            return $this->team_id;
        }
        return null;
    }

    public function members(): HasMany
    {
        return $this->hasMany(ProjectMember::class, 'role_id');
    }

    /**
     * 获取活跃成员数量
     */
    public function getActiveMembersCount(): int
    {
        return $this->members()
            ->where('status', ProjectMemberStatus::ACTIVE)
            ->whereNull('left_at')
            ->count();
    }

    /**
     * 检查是否可以删除
     */
    public function canBeDeleted(): bool
    {
        // 有活跃成员的角色不能删除
        if ($this->getActiveMembersCount() > 0) {
            return false;
        }

        return true;
    }
}
