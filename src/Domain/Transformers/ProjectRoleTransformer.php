<?php

namespace RedJasmine\Project\Domain\Transformers;

use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;
use RedJasmine\Project\Domain\Data\ProjectRoleData;
use RedJasmine\Project\Domain\Models\ProjectRole;
use RedJasmine\Support\Domain\Transformer\TransformerInterface;

class ProjectRoleTransformer implements TransformerInterface
{
    public function transform($data, $model) : Model
    {
        if (!$model instanceof ProjectRole) {
            throw new InvalidArgumentException('Model must be an instance of ProjectRole');
        }

        if ($data instanceof ProjectRoleData) {
            $model->setProjectIdAttribute($data->projectId);
            $model->fill([
                'name'       => $data->name,
                'guard_name' => $data->guardName ?? config('permission.default_guard_name', 'web'),
            ]);
        } elseif (is_array($data)) {
            $model->fill($data);
        }

        return $model;
    }
}
