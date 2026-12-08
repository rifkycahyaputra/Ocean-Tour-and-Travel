<?php

return [
    'media_disk' => env('REVIEW_MEDIA_DISK', 'public'),
    'ffmpeg_binary' => env('FFMPEG_BINARY', 'ffmpeg'),
    'ffprobe_binary' => env('FFPROBE_BINARY', 'ffprobe'),
    'max_video_seconds' => 30,
    'max_image_pixels' => 24000000,
];
