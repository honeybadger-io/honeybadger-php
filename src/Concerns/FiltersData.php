<?php

namespace Honeybadger\Concerns;

use Honeybadger\Support\Arr;

trait FiltersData
{
    /**
     * @var array
     */
    protected $keysToFilter = [];

    /**
     * @param  array  $keysToFilter
     * @return mixed
     */
    public function filterKeys(array $keysToFilter): self
    {
        $this->keysToFilter = array_merge($this->keysToFilter, $keysToFilter);

        return $this;
    }

    /**
     * @param  array  $values
     * @return array
     */
    private function filter(array $values): array
    {
        return Arr::mapWithKeys($values, function ($value, $key) {
            if (is_array($value)) {
                return $this->filter($value);
            }

            // Only string keys are compared, so that the integer keys of
            // list arrays are never loosely matched against the filter keys.
            if (is_string($key) && $value !== '' && in_array($key, $this->keysToFilter)) {
                return '[FILTERED]';
            }

            return $value;
        });
    }
}
