<?php

namespace Lareon\Modules\Craft\App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PortfolioResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {

        return [
            'id'             => $this->id,
            'title'          => $this->title,
            'body'          => $this->body,
            'featured_image' => $this->featured_image,
            'first_image'    => $this->first_image,
            'second_image'   => $this->second_image,
            'type'           => $this->type,
            'video'          => $this->video,
            'gallery'        => $this->gallery ,
            'user' => $this->whenLoaded('user', function () {
                return [
                    'name' => $this->user->name,
                    'path' => $this->user->path(),
                ];
            }),
        ];
    }
}
