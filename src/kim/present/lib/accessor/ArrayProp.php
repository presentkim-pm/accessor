<?php

/**
 *
 *  ____                           _   _  ___
 * |  _ \ _ __ ___  ___  ___ _ __ | |_| |/ (_)_ __ ___
 * | |_) | '__/ _ \/ __|/ _ \ '_ \| __| ' /| | '_ ` _ \
 * |  __/| | |  __/\__ \  __/ | | | |_| . \| | | | | | |
 * |_|   |_|  \___||___/\___|_| |_|\__|_|\_\_|_| |_| |_|
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the MIT License. see <https://opensource.org/licenses/MIT>.
 *
 * @author  PresentKim (debe3721@gmail.com)
 * @link    https://github.com/PresentKim
 * @license https://opensource.org/licenses/MIT MIT License
 *
 *   (\ /)
 *  ( . .) ♥
 *  c(")(")
 *
 * @noinspection PhpMissingFieldTypeInspection
 * @noinspection PhpMissingParamTypeInspection
 */

declare(strict_types=1);

namespace kim\present\lib\accessor;

use ArrayAccess;
use ArrayIterator;
use Countable;
use IteratorAggregate;

class ArrayProp implements ArrayAccess, Countable, IteratorAggregate{
    protected Accessor $accessor;

    protected string $name;

    public function __construct(Accessor $accessor, string $name){
        $this->accessor = $accessor;
        $this->name = $name;
    }

    public function getAll() : array{
        return (array) $this->accessor->__getDirect($this->name);
    }

    public function setAll(array $values) : void{
        $this->accessor->__setDirect($this->name, $values);
    }

    public function offsetExists(mixed $offset) : bool{
        return isset($this->getAll()[$offset]);
    }

    public function offsetGet(mixed $offset) : mixed{
        return $this->getAll()[$offset];
    }

    public function offsetSet(mixed $offset, mixed $value) : void{
        $values = $this->getAll();
        if($offset === null){
            $values[] = $value;
        }else{
            $values[$offset] = $value;
        }
        $this->setAll($values);
    }

    public function offsetUnset(mixed $offset) : void{
        $values = $this->getAll();
        unset($values[$offset]);
        $this->setAll($values);
    }

    public function count() : int{
        return count($this->getAll());
    }

    public function getIterator() : ArrayIterator{
        return new ArrayIterator($this->getAll());
    }
}
