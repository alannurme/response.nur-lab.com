<?php
/**
 * ক্যাশ কনফিগারেশন (Redis)
 *
 * লাইভ সার্ভারে Redis-এর ঠিকানা/পাসওয়ার্ড এখানে বসান।
 * এই ফাইল না থাকলেও ডিফল্ট 127.0.0.1:6379 ব্যবহার হবে।
 *
 * 'driver' => 'auto'  → Redis থাকলে Redis, না থাকলে ফাইল ক্যাশ
 * 'driver' => 'redis' → শুধু Redis (ব্যর্থ হলে ফাইল ক্যাশে ফলব্যাক)
 * 'driver' => 'file'  → Redis একেবারে বন্ধ
 */
return [
    'host'     => getenv('REDIS_HOST') ?: '127.0.0.1',
    'port'     => getenv('REDIS_PORT') ?: 6379,
    'socket'   => getenv('REDIS_SOCKET') ?: '',      // যেমন: /var/run/redis/redis.sock
    'password' => getenv('REDIS_PASSWORD') ?: '',    // পাসওয়ার্ড থাকলে দিন
    'db'       => getenv('REDIS_DB') ?: 0,           // ০–১৫ এর মধ্যে
    'prefix'   => getenv('REDIS_PREFIX') ?: 'nurlab:', // অন্য অ্যাপের সাথে সংঘর্ষ এড়াতে
    'timeout'  => 1.5,
    'driver'   => getenv('CACHE_DRIVER') ?: 'auto',
];
