<?php

namespace App\Http\Resources\Workflow\Template;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Lang;

class DevelopmentRules extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->transformName($this->name),
            'attached_to' => $this->attached_to,
            'type' => $this->type ?? 'workflow_detail'
        ];
    }

    /**
     * Transform the name of the development rule.
     * this is used to transform the name of the development rule
     * using the transalation file
     * resources\lang\en\wf_template_development_rule.php
     *
     * @param  string  $name
     * @return string
     */
    private function transformName($name)
    {
        $key = 'wf_template_development_rule.'.$name;
        if(Lang::has($key)){
            return trans($key);
        }
        return $name;
    }
}
