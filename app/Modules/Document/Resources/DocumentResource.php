<?php

namespace App\Modules\Document\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DocumentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->resource['id'] ?? $this->id,
            'document_code'   => $this->resource['document_code'] ?? $this->document_code,
            'title'           => $this->resource['title'] ?? $this->title,
            'type'            => $this->resource['type'] ?? $this->type,
            'department'      => $this->resource['department'] ?? $this->department,
            'factory'         => $this->resource['factory'] ?? $this->factory,
            'version'         => $this->resource['current_version'] ?? $this->current_version,
            'status'          => $this->resource['status'] ?? $this->status,
            'effective_date'  => $this->resource['effective_date'] ?? $this->effective_date,
            'review_date'     => $this->resource['review_date'] ?? $this->review_date,
            'confidentiality' => $this->resource['confidentiality'] ?? $this->confidentiality,
            'file_name'       => $this->resource['file_name'] ?? $this->file_name,
            'file_size'       => $this->resource['file_size'] ?? $this->file_size,
            'owner'           => $this->resource['owner'] ?? $this->owner,
        ];
    }
}
