<?php
require_once __DIR__ . '/Observer.php';

class Subject
{
    private array $observers = [];

    public function attach(Observer $observer): void
    {
        $this->observers[] = $observer;
    }

    public function detach(Observer $observer): void
    {
        $key = array_search($observer, $this->observers, true);
        if ($key !== false) {
            unset($this->observers[$key]);
        }
    }

    protected function notify(): void
    {
        foreach ($this->observers as $observer) {
            /** @var Observer $observer */
            $observer->update($this);
        }
    }
}
