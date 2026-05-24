<?php

declare(strict_types=1);

namespace App\Http\Resources\Api\V1;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @property-read User $resource */
final class UserResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'name'   => $this->resource->name,
            'email'  => $this->resource->email,
            'locale' => [
                'code' => $this->resource->locale,
                'flag' => $this->resource->locale_flag,
                'name' => $this->resource->locale_name,
            ],
        ];
    }
}
