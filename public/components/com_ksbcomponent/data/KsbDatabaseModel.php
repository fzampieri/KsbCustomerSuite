<?php

trait KsbDatabaseModel {

    public function getFields(): array {
        $propsStrs = [];
        $props = (new ReflectionClass($this))->getProperties();
        foreach ($props as $prop) {
            $name = $prop->getName();
            if ($name == "_initialValues") {
                continue;
            }
            if (!$prop->isPublic()) {
                continue;
            }
            $propsStrs[] = $name;
        }
        return $propsStrs;
    }
}