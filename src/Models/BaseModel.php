<?php

declare(strict_types=1);

namespace Administrate\Models;

use Administrate\ArrayOf;

abstract class BaseModel implements \JsonSerializable
{
    /** @var array<string, mixed> */
    public readonly array $extra;

    public function __construct(array $data = [])
    {
        $ref = new \ReflectionClass(static::class);
        $extra = $data;

        foreach ($ref->getProperties(\ReflectionProperty::IS_PUBLIC) as $prop) {
            if ($prop->getName() === 'extra') {
                continue;
            }

            $name = $prop->getName();
            $value = $data[$name] ?? null;
            unset($extra[$name]);

            if ($value !== null) {
                $value = $this->hydrateValue($prop, $value);
            }

            $prop->setValue($this, $value);
        }

        $ref->getProperty('extra')->setValue($this, $extra);
    }

    public function jsonSerialize(): array
    {
        $ref = new \ReflectionClass(static::class);
        $result = [];

        foreach ($ref->getProperties(\ReflectionProperty::IS_PUBLIC) as $prop) {
            if ($prop->getName() === 'extra') {
                continue;
            }

            $value = $prop->getValue($this);
            $result[$prop->getName()] = $this->serializeValue($value);
        }

        return array_merge($result, $this->extra);
    }

    private function hydrateValue(\ReflectionProperty $prop, mixed $value): mixed
    {
        // Check for #[ArrayOf] attribute
        $arrayOfAttrs = $prop->getAttributes(ArrayOf::class);
        if ($arrayOfAttrs && is_array($value)) {
            $class = $arrayOfAttrs[0]->newInstance()->class;
            return array_map(
                fn($item) => is_array($item) ? new $class($item) : $item,
                $value,
            );
        }

        // Check for nested BaseModel type
        $type = $prop->getType();
        if ($type instanceof \ReflectionNamedType && !$type->isBuiltin() && is_array($value)) {
            $class = $type->getName();
            if (is_subclass_of($class, BaseModel::class)) {
                return new $class($value);
            }
        }

        return $value;
    }

    private function serializeValue(mixed $value): mixed
    {
        if ($value instanceof BaseModel) {
            return $value->jsonSerialize();
        }

        if (is_array($value)) {
            return array_map(fn($item) => $this->serializeValue($item), $value);
        }

        return $value;
    }
}
