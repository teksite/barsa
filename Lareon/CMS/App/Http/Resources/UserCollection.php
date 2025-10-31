<?php

namespace Lareon\CMS\App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class UserCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        $paginated = $this->resource->toArray();
        return [
            'total_items' => $paginated['total'],
            'total_pages' => $paginated['last_page'],
            'per_page' => $paginated['per_page'],
            'current_page' => $paginated['current_page'],
            'prev' => isset($paginated['prev_page_url']),
            'next' => isset($paginated['next_page_url']),
            'path'=>$paginated['path'],
            'query'=>'page'
        ];
    }
}
