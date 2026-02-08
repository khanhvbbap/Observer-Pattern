<?php
require_once __DIR__ . '/../Base/Observer.php';
require_once __DIR__ . '/../../controller/VideoData.php';

class FacebookNotify extends Observer
{
    public function update(Subject $subject): void
    {
        if ($subject instanceof VideoData) {
            echo "New Video Uploaded on Facebook!" . PHP_EOL;
            echo "Title: " . $subject->getTitle() . PHP_EOL;
            echo "Description: " . $subject->getDescription() . PHP_EOL;
            echo "Uploaded by: " . $subject->getName() . PHP_EOL;
            echo "---------------------------------" . PHP_EOL;
        }
    }
}
