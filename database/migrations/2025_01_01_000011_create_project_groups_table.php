<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() : void
    {
        Schema::create('project_groups', function (Blueprint $table) {
            $table->string('owner_type',32); // 多态关联：组织类型
            $table->string('owner_id',64); // 多态关联：组织ID
            $table->category('项目-分组表');

        });
    }

    public function down() : void
    {
        Schema::dropIfExists('project_groups');
    }
};
