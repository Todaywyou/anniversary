<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Personalisasi Website Anniversary "OUR LOVE STORY"
    |--------------------------------------------------------------------------
    |
    | Ubah seluruh data pasangan, tanggal penting, foto kenangan, cerita
    | timeline, pertanyaan kuis, isi surat cinta, dan musik latar cukup
    | dari file konfigurasi terpusat ini tanpa mengubah kode halaman.
    |
    | Catatan: Teks di bawah ini menggunakan placeholder yang dapat langsung
    | Anda ganti dengan kisah, nama, tanggal, dan foto kalian sendiri.
    |
    */

    'site_title' => 'Our Love Story',
    'anniversary_label' => 'Anniversary Edition',

    'couple' => [
        'person_one' => [
            'name' => 'Person One', // Contoh placeholder: ganti dengan nama orang pertama
            'short_name' => 'You',
            'role' => 'The Heart',
            'photo' => '/images/memories/puzzle-couple.svg',
            'accent' => '#e85d88',
        ],
        'person_two' => [
            'name' => 'Person Two', // Contoh placeholder: ganti dengan nama orang kedua
            'short_name' => 'Me',
            'role' => 'The Soul',
            'photo' => '/images/memories/became-us.svg',
            'accent' => '#9b6bc7',
        ],
        'display_names' => 'You & Me',
        'couple_photo' => '/images/memories/puzzle-couple.svg',
    ],

    'dates' => [
        // Format ISO-8601 digunakan oleh penghitung waktu real-time (Our Time)
        'first_met' => '2023-10-14',
        'first_met_display' => '14 October 2023 (Placeholder Date)',
        'relationship_start' => '2023-12-11T19:30:00+07:00',
        'relationship_start_display' => '11 December 2023',
        'anniversary_date' => '11 December',
        'anniversary_year_label' => 'Our Anniversary',
    ],

    'music' => [
        'title' => 'Our Love Story (Waltz)',
        'subtitle' => 'Gentle Music Box',
        // Letakkan file audio Anda (mp3/wav/ogg) di folder public/audio/ lalu ubah path di bawah
        'src' => '/audio/our-love-story.wav',
    ],

    'welcome' => [
        'badge' => 'A Short Interactive Film About Us',
        'quote' => 'Every Love Story Is Beautiful, But Ours Is My Favorite',
        'cta' => 'Open Our Story',
        'subtitle' => 'Take a quiet breath, press play when you are ready, and walk with me through our favorite chapters.',
    ],

    'beginning' => [
        'title' => 'It All Started With You',
        'subtitle' => 'Before we knew how much every small moment would matter.',
        'date_badge' => 'Chapter I · The First Spark',
        'illustration' => '/images/memories/first-meeting.svg',
        'paragraphs' => [
            'Placeholder narrative: Write here about the exact atmosphere of the day you first met—where you were, what the sky looked like, and the tiny detail that made that ordinary day unforgettable.',
            'Before our paths crossed, each of us was walking along our own quiet road. Neither of us expected a simple hello to become the beginning of our favorite story.',
            'Even in that very first moment, there was a warmth that felt oddly familiar—like two stars finally drifting into the same constellation.',
        ],
        'highlights' => [
            [
                'label' => 'The Place',
                'title' => 'Where Our Paths Crossed',
                'description' => 'Placeholder: Replace with the cafe, campus, street, or corner of the world where you met.',
                'image' => '/images/memories/first-meeting.svg',
            ],
            [
                'label' => 'The First Glance',
                'title' => 'A Quiet Smile',
                'description' => 'Placeholder: Share what first caught your attention—their laugh, their eyes, or their calm presence.',
                'image' => '/images/memories/first-conversation.svg',
            ],
            [
                'label' => 'The Turning Point',
                'title' => 'A Feeling That Stayed',
                'description' => 'Placeholder: Describe the moment you realized you wanted to see them again.',
                'image' => '/images/memories/stargazing-night.svg',
            ],
        ],
    ],

    'timeline' => [
        [
            'chapter' => '01',
            'title' => 'The First Meeting',
            'date' => 'Placeholder · Day One',
            'location' => 'Where It All Began',
            'image' => '/images/memories/first-meeting.svg',
            'story' => 'Placeholder story: Two strangers standing in the same frame for the first time. A brief moment that quietly changed every tomorrow.',
        ],
        [
            'chapter' => '02',
            'title' => 'The First Conversation',
            'date' => 'Placeholder · Late Evening',
            'location' => 'Words That Flowed Effortlessly',
            'image' => '/images/memories/first-conversation.svg',
            'story' => 'Placeholder story: Hours felt like minutes as we talked about everything and nothing at all, discovering how easy it was to be ourselves.',
        ],
        [
            'chapter' => '03',
            'title' => 'The First Date',
            'date' => 'Placeholder · Golden Hour',
            'location' => 'Walking Side by Side',
            'image' => '/images/memories/first-date.svg',
            'story' => 'Placeholder story: Nervous smiles, warm lights, and the quiet magic of realizing we did not want the evening to end.',
        ],
        [
            'chapter' => '04',
            'title' => 'The Day We Became Us',
            'date' => 'Placeholder · Our Official Day',
            'location' => 'Two Hearts, One Promise',
            'image' => '/images/memories/became-us.svg',
            'story' => 'Placeholder story: The day "you" and "me" gently became "us"—a promise to walk forward together with patience, laughter, and care.',
        ],
        [
            'chapter' => '05',
            'title' => 'Our Favorite Memories',
            'date' => 'Placeholder · Sunny Days',
            'location' => 'Little Adventures Together',
            'image' => '/images/memories/favorite-memories.svg',
            'story' => 'Placeholder story: Spontaneous trips, shared playlists, silly photos, and the comfort of turning ordinary afternoons into keepsakes.',
        ],
        [
            'chapter' => '06',
            'title' => 'Through Every Little Moment',
            'date' => 'Placeholder · Rain & Shine',
            'location' => 'Always Choosing Each Other',
            'image' => '/images/memories/little-moments.svg',
            'story' => 'Placeholder story: Through busy days, quiet nights, and unexpected rain, holding each other close made every season feel softer.',
        ],
        [
            'chapter' => '07',
            'title' => 'Today, Our Anniversary',
            'date' => 'Placeholder · Right Here, Right Now',
            'location' => 'And Still My Favorite Story',
            'image' => '/images/memories/anniversary-today.svg',
            'story' => 'Placeholder story: Looking back at everything we have shared, and looking forward to every unwritten page waiting ahead of us.',
        ],
    ],

    'gallery' => [
        [
            'id' => 'mem-1',
            'title' => 'Under the First Sky',
            'date' => 'Placeholder Date #1',
            'category' => 'milestones',
            'image' => '/images/memories/first-meeting.svg',
            'caption' => 'Where our favorite story quietly opened its first page.',
            'story' => 'Placeholder caption: Replace this photo and text with one of your earliest snapshots together.',
            'tilt' => '-3deg',
        ],
        [
            'id' => 'mem-2',
            'title' => 'Warm Cups & Long Talks',
            'date' => 'Placeholder Date #2',
            'category' => 'dates',
            'image' => '/images/memories/first-conversation.svg',
            'caption' => 'Two cups, endless laughter, and losing track of time.',
            'story' => 'Placeholder caption: Add the memory of your favorite coffee or dinner date here.',
            'tilt' => '2.5deg',
        ],
        [
            'id' => 'mem-3',
            'title' => 'Sunset Walk',
            'date' => 'Placeholder Date #3',
            'category' => 'dates',
            'image' => '/images/memories/first-date.svg',
            'caption' => 'Golden skies look even softer when walking beside you.',
            'story' => 'Placeholder caption: Describe an evening walk or sunset you both still talk about.',
            'tilt' => '-2deg',
        ],
        [
            'id' => 'mem-4',
            'title' => 'Two Hearts Connected',
            'date' => 'Placeholder Date #4',
            'category' => 'milestones',
            'image' => '/images/memories/became-us.svg',
            'caption' => 'The chapter where we chose to call this ours.',
            'story' => 'Placeholder caption: Celebrate the day you officially became a couple.',
            'tilt' => '3deg',
        ],
        [
            'id' => 'mem-5',
            'title' => 'Afternoon Picnic',
            'date' => 'Placeholder Date #5',
            'category' => 'adventures',
            'image' => '/images/memories/favorite-memories.svg',
            'caption' => 'Simple afternoons that turned into forever treasures.',
            'story' => 'Placeholder caption: Share a sunny outdoor trip, picnic, or weekend getaway.',
            'tilt' => '-2.5deg',
        ],
        [
            'id' => 'mem-6',
            'title' => 'Lanterns by the Water',
            'date' => 'Placeholder Date #6',
            'category' => 'adventures',
            'image' => '/images/memories/little-moments.svg',
            'caption' => 'Quiet lights, calm water, and your hand in mine.',
            'story' => 'Placeholder caption: A quiet night memory that always makes you smile.',
            'tilt' => '1.8deg',
        ],
        [
            'id' => 'mem-7',
            'title' => 'Shared Umbrella',
            'date' => 'Placeholder Date #7',
            'category' => 'cozy',
            'image' => '/images/memories/rainy-umbrella.svg',
            'caption' => 'Even rainy days feel warm when we share the same shelter.',
            'story' => 'Placeholder caption: Write about a rainy day or cozy indoor memory together.',
            'tilt' => '-3.2deg',
        ],
        [
            'id' => 'mem-8',
            'title' => 'Beneath the Stars',
            'date' => 'Placeholder Date #8',
            'category' => 'cozy',
            'image' => '/images/memories/stargazing-night.svg',
            'caption' => 'Every wish I made under the stars had your name in it.',
            'story' => 'Placeholder caption: Replace with a night-time memory, concert, or late drive.',
            'tilt' => '2.2deg',
        ],
    ],

    'our_time' => [
        'quote' => 'Every Second With You Is Worth Remembering.',
        'subtitle' => 'Counting every heartbeat, sunrise, and quiet evening since our story began.',
    ],

    'games' => [
        'quiz' => [
            'title' => 'How Well Do You Know Me?',
            'description' => 'Jawab pertanyaan manis tentang kebiasaan, hal favorit, dan kenangan kita.',
            'questions' => [
                [
                    'question' => 'Placeholder Quiz #1: What is my absolute favorite comfort food when we go out?',
                    'options' => [
                        'Warm Ramen / Pasta',
                        'Sweet Desserts & Pastries',
                        'Street Food Favorites',
                        'Homemade Comfort Dish',
                    ],
                    'correct_index' => 0,
                    'reaction' => 'Replace this answer & note in config/anniversary.php with your real favorite food!',
                ],
                [
                    'question' => 'Placeholder Quiz #2: Which color instantly reminds you of me?',
                    'options' => [
                        'Soft Rose Pink',
                        'Dreamy Lavender',
                        'Warm Cream & Gold',
                        'Midnight Sky Blue',
                    ],
                    'correct_index' => 0,
                    'reaction' => 'Every color looks brighter when we share it together.',
                ],
                [
                    'question' => 'Placeholder Quiz #3: Where is our dream destination to visit together?',
                    'options' => [
                        'A Quiet Seaside Town at Sunset',
                        'Cherry Blossom Streets in Spring',
                        'A Cozy Mountain Cabin',
                        'Under the Northern Lights',
                    ],
                    'correct_index' => 1,
                    'reaction' => 'One day we will pack our bags and turn this dream into our next polaroid!',
                ],
                [
                    'question' => 'Placeholder Quiz #4: What little habit of mine always gives away my mood?',
                    'options' => [
                        'Humming a random song softly',
                        'Smiling when trying to stay serious',
                        'Ordering the exact same drink every time',
                        'Taking photos of the sky',
                    ],
                    'correct_index' => 1,
                    'reaction' => 'You always notice the tiny details nobody else sees.',
                ],
                [
                    'question' => 'Placeholder Quiz #5: What kind of date feels the most "us"?',
                    'options' => [
                        'Long late-night conversations over warm drinks',
                        'Getting lost exploring a new place',
                        'Cozy movie & snack marathon',
                        'Stargazing and listening to music',
                    ],
                    'correct_index' => 0,
                    'reaction' => 'Truthfully, any date is my favorite as long as you are there.',
                ],
            ],
        ],
        'memory' => [
            'title' => 'Memory Match',
            'description' => 'Temukan seluruh pasangan kartu simbol cinta dan foto kenangan kita.',
            'cards' => [
                ['id' => 'heart', 'label' => 'Our Heart', 'symbol' => 'heart', 'image' => '/images/memories/became-us.svg'],
                ['id' => 'blossom', 'label' => 'First Bloom', 'symbol' => 'flower', 'image' => '/images/memories/first-meeting.svg'],
                ['id' => 'star', 'label' => 'Starlight', 'symbol' => 'star', 'image' => '/images/memories/stargazing-night.svg'],
                ['id' => 'coffee', 'label' => 'Warm Talks', 'symbol' => 'cup', 'image' => '/images/memories/first-conversation.svg'],
                ['id' => 'sunset', 'label' => 'Golden Date', 'symbol' => 'sun', 'image' => '/images/memories/first-date.svg'],
                ['id' => 'lantern', 'label' => 'Night Glow', 'symbol' => 'moon', 'image' => '/images/memories/little-moments.svg'],
                ['id' => 'umbrella', 'label' => 'Rain Shelter', 'symbol' => 'umbrella', 'image' => '/images/memories/rainy-umbrella.svg'],
                ['id' => 'cake', 'label' => 'Anniversary', 'symbol' => 'gift', 'image' => '/images/memories/anniversary-today.svg'],
            ],
        ],
        'catch' => [
            'title' => 'Catch The Hearts',
            'description' => 'Tangkap hati-hati cinta yang berjatuhan dari langit berbintang sebelum waktu habis!',
            'duration_seconds' => 30,
        ],
        'puzzle' => [
            'title' => 'Our Love Puzzle',
            'description' => 'Susun kembali potongan foto kenangan kita hingga menjadi gambar utuh.',
            'images' => [
                [
                    'title' => 'Moonlit Promise',
                    'src' => '/images/memories/puzzle-couple.svg',
                ],
                [
                    'title' => 'The First Meeting',
                    'src' => '/images/memories/first-meeting.svg',
                ],
                [
                    'title' => 'Our Anniversary',
                    'src' => '/images/memories/anniversary-today.svg',
                ],
            ],
        ],
    ],

    'letter' => [
        'title' => 'A Letter For You',
        'envelope_label' => 'For My Favorite Person',
        'open_hint' => 'Tap the wax seal to open',
        'salutation' => 'My Dearest Love,',
        'date_label' => 'Written with all my heart · Our Anniversary',
        'paragraphs' => [
            'Placeholder paragraph 1: If I could gather every quiet smile, every gentle conversation, and every ordinary afternoon we have shared into one place, it would still only hold a fraction of how grateful I am for you.',
            'Placeholder paragraph 2: Thank you for staying patient on the days that felt heavy, for celebrating even the smallest victories beside me, and for turning simple moments into memories I never want to forget.',
            'Placeholder paragraph 3: Replace these paragraphs in config/anniversary.php with your own handwritten thoughts—everything you wish to say for today, tomorrow, and all the anniversaries yet to come.',
        ],
        'closing' => 'Always & Forever Yours,',
        'signature' => 'Your Favorite Person',
    ],

    'surprise' => [
        'pre_title' => 'We Reached The Final Chapter…',
        'pre_subtitle' => 'Before you close this story tonight, I saved one last moment just for you.',
        'button_label' => 'There Is One More Thing',
        'headline' => 'HAPPY ANNIVERSARY',
        'subheadline' => 'Thank you for being my favorite part of every single day.',
        'thank_you_message' => 'Placeholder tribute: Thank you for walking this journey beside me—for your kindness, your laughter, your warmth, and the home we have built in each other. No matter how many seasons pass, choosing you will always be my easiest decision.',
        'promises' => [
            ['title' => 'More Laughs', 'text' => 'To never stop finding silly reasons to smile together.'],
            ['title' => 'More Adventures', 'text' => 'To fill many more polaroids with places we have yet to see.'],
            ['title' => 'Always Side by Side', 'text' => 'To keep holding hands through every quiet and bright chapter ahead.'],
        ],
    ],
];
