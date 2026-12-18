<?php

namespace EducationEventsManager\Modifiers;

use Closure;
use EducationEventsManager\HooksRegistrar\Hookable;
use WpService\Contracts\AddFilter;

/**
 * Leaves out fields that the form hides from the REST output.
 *
 * A field hidden by conditional logic keeps the value it had before it was
 * hidden, e.g. occasions on an offering that was later changed to on demand.
 * The form shows the field as gone, so the API sets it to null as well. The
 * conditions are read from the ACF field, so the API follows the form.
 */
class HideConditionalFieldsInRest implements Hookable
{
    private Closure $getField;

    public function __construct(
        private AddFilter $wpService,
        private string $postType,
        ?Closure $getField = null
    ) {
        $this->getField = $getField ?? static fn (string $key): mixed => function_exists('acf_get_field') ? acf_get_field($key) : false;
    }

    public function addHooks(): void
    {
        $this->wpService->addFilter('rest_prepare_' . $this->postType, array($this, 'hideFields'), 20, 1);
    }

    public function hideFields(mixed $response): mixed
    {
        if (!$response instanceof \WP_HTTP_Response || !is_array($response->data['acf'] ?? null)) {
            return $response;
        }

        $values = $response->data['acf'];

        foreach (array_keys($values) as $name) {
            $field = ($this->getField)($name);

            if (is_array($field) && !$this->isShown($field, $values)) {
                $response->data['acf'][$name] = null;
            }
        }

        return $response;
    }

    /**
     * A field is shown when it has no conditions, or when all rules in any
     * condition group match, as in ACF.
     */
    private function isShown(array $field, array $values): bool
    {
        $groups = $field['conditional_logic'] ?? null;

        if (!is_array($groups) || $groups === array()) {
            return true;
        }

        foreach ($groups as $rules) {
            if (is_array($rules) && $this->rulesMatch($rules, $values)) {
                return true;
            }
        }

        return false;
    }

    private function rulesMatch(array $rules, array $values): bool
    {
        foreach ($rules as $rule) {
            $target = ($this->getField)((string) ($rule['field'] ?? ''));
            $value  = is_array($target) ? $values[$target['name'] ?? ''] ?? null : null;

            if (!$this->ruleMatches((string) ($rule['operator'] ?? ''), $value, (string) ($rule['value'] ?? ''))) {
                return false;
            }
        }

        return true;
    }

    private function ruleMatches(string $operator, mixed $value, string $expected): bool
    {
        $equals = in_array($expected, $this->toStrings($value), true);

        return match ($operator) {
            '==', '===' => $equals,
            '!=', '!==' => !$equals,
            default     => true,
        };
    }

    /**
     * The field value as strings, compared the way the form does: true is "1",
     * and a list of terms matches if any of them does.
     *
     * @return string[]
     */
    private function toStrings(mixed $value): array
    {
        if (is_array($value)) {
            $strings = array();

            foreach ($value as $item) {
                $strings = array_merge($strings, $this->toStrings($item));
            }

            return $strings;
        }

        if (is_bool($value)) {
            return array($value ? '1' : '0');
        }

        return is_scalar($value) ? array((string) $value) : array();
    }
}
