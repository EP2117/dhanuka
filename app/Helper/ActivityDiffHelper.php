<?php

    namespace App\Helper;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class ActivityDiffHelper
{
    protected $ignored = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $old = [
        'attributes' => [],
        'relations'  => [],
    ];

    protected $new = [
        'attributes' => [],
        'relations'  => [],
    ];
    /**
     * Diff model attributes (fillable only)
     */
    public function attributes(Model $model, array $original)
    {
        $changes = $model->getChanges();
        $original = $original;
        $ignore = $this->ignored;

        $old = [];
        $new = [];

        foreach ($changes as $key => $value) {
            if (in_array($key, $ignore, true)) {
                continue;
            }
            $this->old['attributes'][$key] = $original[$key] ?? null;
            $this->new['attributes'][$key] = $value;
        }

        return $this;

        //return compact('old', 'new');
    }

    public function belongsToMany(string $relationName, array $before, array $after)
    {
        $old = [];
        $new = [];

        /*// Added & Updated
        foreach ($after as $key => $newValues) {

            // Newly attached
            if (!isset($before[$key])) {
                $this->new['relations'][$relationName][$key][$column] = $newValues;
                continue;
            }

            // Attribute-level diff
            foreach ($newValues as $column => $value) {
                $oldValue = $before[$key][$column] ?? null;

                if ($oldValue !== $value) {
                    $this->old['relations'][$relationName][$key][$column] = $oldValue;
                    $this->new['relations'][$relationName][$key][$column] = $value;
                }
            }
        }

        // Removed
        foreach ($before as $key => $oldValues) {
            if (!isset($after[$key])) {
                $this->old['relations'][$relationName][$key] = $oldValues;
                continue;

            }
        }*/
        foreach ($after as $key => $newRow) {
            // NEW pivot row
            if (!isset($before[$key])) {
                $this->new['relations'][$relationName][$key] = $newRow;
                continue;
            }

                foreach ($newRow as $col => $newVal) {
                    if(isset($before[$key])) {
                        if ($before[$key][$col] !== $newVal) {
                            $this->old['relations'][$relationName][$key][$col] = $before[$key][$col];
                            $this->new['relations'][$relationName][$key][$col] = $newVal;
                        }
                    }
                }

        }

        foreach ($before as $key => $oldRow) {
            if (!isset($after[$key])) {
                $this->old['relations'][$relationName][$key]['_deleted'] = $oldRow;
            }
        }

        return $this;

        //return compact('old', 'new');
    }


    public function build(): array
    {
        return [
            'old' => $this->clean($this->old),
            'new' => $this->clean($this->new),
        ];
    }

    protected function clean(array $data): array
    {
        return array_filter($data, function ($value) {
            if (is_array($value)) {
                return !empty(array_filter($value));
            }
            return !empty($value);
        });
    }
}
