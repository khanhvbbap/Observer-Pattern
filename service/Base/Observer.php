<?php

abstract class Observer
{
    abstract public function update(Subject $subject): void;
}
