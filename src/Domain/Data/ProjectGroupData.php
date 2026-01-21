<?php

namespace RedJasmine\Project\Domain\Data;

use RedJasmine\Support\Domain\Contracts\UserInterface;
use RedJasmine\Support\Presets\Category\Domain\Data\BaseCategoryData;

/**
 * 项目分组数据传输对象
 *
 * @property UserInterface $owner 所属者
 */
class ProjectGroupData extends BaseCategoryData
{
    public UserInterface $owner;
}
