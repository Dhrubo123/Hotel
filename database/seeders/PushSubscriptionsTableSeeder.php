<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PushSubscriptionsTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('push_subscriptions')->insert([
            [
                'id' => 2,
                'subscribable_type' => 'App\\Models\\Guest',
                'subscribable_id' => 3,
                'endpoint' => 'https://wns2-sg2p.notify.windows.com/w/?token=BQYAAAB7rTbLWkP3IbWzITU8oFaJ4CbKlWDnZspZymK4vGxFAgFcO3B%2bDiQEzF8ZCEwG0fN9GpKT%2fO%2fj8X5AAw9Z%2baWN6jx1ogONRbKp7qdmhDEg5rcRBMrjJj9u690LwD1Dq13KGX95%2fwry7qqCxsLSOF5srRZ0ai4hGg%2bzsrtA1wkI7tqYaRizfE4JtcYxYfOd6h5JIFtMzgCMIStPxsrpSQ5O%2fo8WQ7RFoBPQp0RxgojQeaqBD45Xk6Yt2a9lb%2b8TajoBevTbTrV3bYmo%2blXe9ap67aZP0BZpJ4GrHGu51iHmGaTktkWAztBf1YgedOXMWyk%3d',
                'public_key' => 'BNfCPEGpKXz_N07yzDLgHjYlgJCVKMdUt68UHf3X-8rav4Vuxmk8Nm1a6FhxJc2c_1LqWI5usNijLYNjQbYQZbQ',
                'auth_token' => 'OpxAnJXNVBVUEGGeaqlIQg',
                'content_encoding' => null,
                'created_at' => '2022-04-27 21:59:46',
                'updated_at' => '2022-04-27 21:59:46'
            ],
            [
                'id' => 3,
                'subscribable_type' => 'App\\Models\\Guest',
                'subscribable_id' => 4,
                'endpoint' => 'https://wns2-sg2p.notify.windows.com/w/?token=BQYAAADd0kJ3ZLRZRLhTLtbrQY5pyhqdrYibNVHt%2bt1QTyr757R0%2fJxilzE6JUUpslszLXFkf%2fU1dXZ2omRAuVRXLseLj6nGiinZ%2fGz3ZOmKJpGT%2bgyHWhay0C7Vs4bH0duSxO06A%2fnv4zq%2bvHGzqBmiu1NATdpJPbapF42vQqlIIkfuK6x%2fRL58fwK8Qm3G8nSCr8SHfY2mMgQ8O5EaHLqQocWvxJhedBoOAAJEv4mlbROXGKZK5wi8YtfXKt%2byeOG10I0bFf9f1sNDHi66OnhX2iuUenpLkanJbCFQPXvREn0EzV%2f0gw2EC1qSvEhP%2fP%2ffkp8%3d',
                'public_key' => 'BPZN3JVUEd1KNpAFrr89mVzn7C8vDM-3ag1Q9u0VuU9nLvlpf_MZH_NliJ-g2Ks_ntz7eP5jhJRJCOOCX_ogtQg',
                'auth_token' => 'dloqTnQAIY7CcQMtF2S5hg',
                'content_encoding' => null,
                'created_at' => '2022-04-27 22:00:12',
                'updated_at' => '2022-04-27 22:00:12'
            ],
            [
                'id' => 4,
                'subscribable_type' => 'App\\Models\\Guest',
                'subscribable_id' => 5,
                'endpoint' => 'https://wns2-sg2p.notify.windows.com/w/?token=BQYAAABvvTwRKBolXdzZzPhpLIX9nw3fPA%2blWdmGGK84FZJSbT1%2bkiNf7YjIfYHVr0XPijdQD7o4R%2fxz%2bjKWV3rDMFjyp2uNE6AbLpG%2bWW%2bbZKXDS%2fFbpbTDhnkZKhIcRVqAW0SLeZa0z%2bwLK14MUtAEm1GQWKdrs%2bLh4TEZLBSIbnydJNzTYE55M%2fN%2f58AWtcPX5JaQe4gZGZ7sSBSWD4mcv%2fJX%2fg%2fSm3q8pFsTgETW%2f5KTGh1pY7Icie1qIhjjChtD%2bkcUnMN9FgCxz3EvU%2fvCZBRqqu3X5GHZj%2fTUbYMPMuNyPPX5kWhIEyQXkF6ogmVQvZA%3d',
                'public_key' => 'BKKY3hQwqA9MvCJZQS8eHsOkdXIoyBgUzw1SPYlrzghMlzbS9wRAg3PPtcclqIatHcy8TKdvH2AU3X7wQDlWmtI',
                'auth_token' => 'XETR2AeFZQCW0YtPnEALvA',
                'content_encoding' => null,
                'created_at' => '2022-04-29 21:45:21',
                'updated_at' => '2022-04-29 21:45:21'
            ],
            [
                'id' => 5,
                'subscribable_type' => 'App\\Models\\Guest',
                'subscribable_id' => 6,
                'endpoint' => 'https://fcm.googleapis.com/fcm/send/fbH_YZ6GP1k:APA91bEuZdBhdC9CU3po7i5x9DuvmlvczIYT-wafSuqNboLTZHf9C1N-KxQSTQqaqxVKFz-BjCilhvePp91ehg_W3j11KsLuuZWCNFZKh_UQJkCCzU2f2rQu9q0bfqhbnKoqPy_Y0sVr',
                'public_key' => 'BD_tc2YIBdCKX14--WoEeUzDYwgIVANLJLmY1-HCd7rwer5fJWZWVU8NAxbkfn28n4u83mwebjhD21YZgrq6f90',
                'auth_token' => 'AXWwYxndje-CvVbxpXuPhQ',
                'content_encoding' => null,
                'created_at' => '2022-06-29 01:22:16',
                'updated_at' => '2022-06-29 01:22:16'
            ],
            [
                'id' => 6,
                'subscribable_type' => 'App\\Models\\Guest',
                'subscribable_id' => 7,
                'endpoint' => 'https://wns2-sg2p.notify.windows.com/w/?token=BQYAAAAr8iHytZptw7T%2bvQnS0zSEuAxrPYmXfBYXx%2bXbfiN2hvgl8Lf8YPXGw9gy7l6Gyk4IbpvaEmE5WCL7amKBvolkc%2b%2fZPk2xEkHgARXufqliq%2fYKthtICEFn4itXBVG0LhyKEQftJXU5RuAvEMkQeuzRqhlj6WtWUXTPJactOot9pB7y19bZ5DwygvDGkj21XhiGW3fBffSSmKWUlpZGYLg5hfK%2ba7uWw6fc9VgxVUunn5b4FiwSvkeB6hJnCoUsPYP8YNnYHvjO3xzn%2f7YN85l%2fnzu2I3vduki48D0x4kDi150G0Yy3MqmVavtKAjaMh30%3d',
                'public_key' => 'BJYMwSUwIyOvysNZyiUnjmrY-S56k7fivpO6xYPvHCmTE9VOji1cE3v0k02T7veIn1wKNNCLlHUtbKg64Rcsh1o',
                'auth_token' => 'D-8_KXgcTsqhUFJIthPSqg',
                'content_encoding' => null,
                'created_at' => '2022-06-29 22:18:38',
                'updated_at' => '2022-06-29 22:18:38'
            ],
        ]);
    }
}