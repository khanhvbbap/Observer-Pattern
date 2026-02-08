<?php
require_once __DIR__ . '/controller/VideoData.php';
require_once __DIR__ . '/service/Notifies/YoutubeNotify.php';
require_once __DIR__ . '/service/Notifies/FacebookNotify.php';
require_once __DIR__ . '/service/Notifies/InstaNotify.php';

// Create subject
$videoData = new VideoData();

// Create observers
$youtubeNotify = new YoutubeNotify();
$facebookNotify = new FacebookNotify();
$instaNotify = new InstaNotify();

// Attach observers to subject
$videoData->attach($youtubeNotify);
$videoData->attach($facebookNotify);
$videoData->attach($instaNotify);

// Detach Facebook observer
$videoData->detach($facebookNotify);

// Change state - will notify all attached observers
$videoData->setTitle("Đây là tiêu đề");
$videoData->setDescription("Đây là mô tả video");
$videoData->setName("Nguyễn Văn A");
