<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentLink extends Model
{
    protected $guarded = [];

    /**
     * Create a link between two documents.
     */
    public static function link(
        Model  $from,
        Model  $to,
        string $linkType = 'source',
        ?string $notes = null
    ): static {
        return static::firstOrCreate([
            'from_type' => get_class($from),
            'from_id'   => $from->id,
            'to_type'   => get_class($to),
            'to_id'     => $to->id,
            'link_type' => $linkType,
        ], ['notes' => $notes]);
    }

    /**
     * Get all documents linked FROM the given document.
     */
    public static function getLinkedFrom(Model $document): \Illuminate\Database\Eloquent\Collection
    {
        return static::where('from_type', get_class($document))
            ->where('from_id', $document->id)
            ->get();
    }

    /**
     * Get all documents linked TO the given document (upstream chain).
     */
    public static function getLinkedTo(Model $document): \Illuminate\Database\Eloquent\Collection
    {
        return static::where('to_type', get_class($document))
            ->where('to_id', $document->id)
            ->get();
    }

    /**
     * Resolve the "from" document model instance.
     */
    public function fromDocument(): ?Model
    {
        try {
            return ($this->from_type)::find($this->from_id);
        } catch (\Exception) {
            return null;
        }
    }

    /**
     * Resolve the "to" document model instance.
     */
    public function toDocument(): ?Model
    {
        try {
            return ($this->to_type)::find($this->to_id);
        } catch (\Exception) {
            return null;
        }
    }

    /**
     * Get a human-readable document type name.
     */
    public function getFromTypeLabel(): string
    {
        return class_basename($this->from_type);
    }

    public function getToTypeLabel(): string
    {
        return class_basename($this->to_type);
    }
}
