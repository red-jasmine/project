<?php

namespace RedJasmine\Project\Domain\Repositories;

use RedJasmine\Support\Presets\Category\Domain\Repositories\BaseCategoryRepositoryInterface;

/**
 * 项目分组仓库接口
 *
 * 提供项目分组数据的读写操作统一接口
 */
interface ProjectGroupRepositoryInterface extends BaseCategoryRepositoryInterface
{
    // 继承基础的项目分组仓库方法
    // 可根据需要扩展项目分组特定的业务方法
}
