<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use RedJasmine\Project\Domain\Models\Enums\ProjectMemberStatus;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up() : void
    {
        Schema::create('project_members', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('project_id');
            $table->string('member_type', 32); // 多态关联：成员类型
            $table->string('member_id', 64); // 多态关联：成员ID
            $table->string('status', 32)->default(ProjectMemberStatus::PENDING->value);
            $table->boolean('is_admin')->default(false)->comment('是否为管理员');
            $table->timestamp('joined_at')->nullable();
            $table->timestamp('left_at')->nullable();
            $table->operator();

            // 索引
            $table->unique(['project_id', 'member_type', 'member_id', 'left_at'], 'uk_project_member_active');
            $table->index(['member_type', 'member_id', 'project_id'], 'idx_member_project');
            $table->index(['project_id', 'status'], 'idx_project_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down() : void
    {
        Schema::dropIfExists('project_members');
    }
};
