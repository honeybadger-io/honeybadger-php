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
        // In a list the keys are positions, not field names: leave its scalar
        // items alone and only recurse into its arrays.
        $isList = ! Arr::isAssociative($values);

        return Arr::mapWithKeys($values, function ($value, $key) use ($isList) {
            if (is_array($value)) {
                return $this->filter($value);
            }

            // PHP turns digit-only keys into integers, so compare the key as a string.
            if (! $isList && $value !== '' && in_array((string) $key, $this->keysToFilter)) {
                return '[FILTERED]';
            }

            return $value;
        });
    }
}
