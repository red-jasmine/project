<?php

namespace RedJasmine\Project\Domain\Transformers;

use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;
use RedJasmine\Project\Domain\Data\ProjectData;
use RedJasmine\Project\Domain\Models\Project;
use RedJasmine\Support\Domain\Transformer\TransformerInterface;

class ProjectTransformer implements TransformerInterface
{
    public function transform($data, $model) : Model
    {
        if (!$model instanceof Project) {
            throw new InvalidArgumentException('Model must be an instance of Project');
        }

        if ($data instanceof ProjectData) {
            $model->owner        = $data->owner;
            $model->name         = $data->name;
            $model->parent_id    = $data->parentId;
            $model->short_name   = $data->shortName;
            $model->description  = $data->description;
            $model->code         = $data->code;
            $model->project_type = $data->projectType;
            $model->status       = $data->status;
            $model->sort         = $data->sort;
            $model->config       = $data->config;
        } elseif (is_array($data)) {
            $model->fill($data);
        }

        return $model;
    }
}
