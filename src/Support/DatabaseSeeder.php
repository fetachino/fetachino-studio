<?php

declare(strict_types=1);

namespace App\Support;

use App\Core\Database;

final class DatabaseSeeder
{
    public function __construct(private readonly Database $db)
    {
    }

    public function run(): void
    {
        if ((int) $this->db->value('SELECT COUNT(*) FROM users') > 0) {
            return;
        }

        $now = date('Y-m-d H:i:s');
        $studioPassword = Env::get('STUDIO_PASSWORD', 'atelier-2026') ?: 'atelier-2026';
        $collectorPassword = Env::get('DEMO_CUSTOMER_PASSWORD', 'collector-2026') ?: 'collector-2026';
        $studioEmail = Env::get('STUDIO_EMAIL', 'studio@fetachino.com') ?: 'studio@fetachino.com';
        $collectorEmail = Env::get('DEMO_CUSTOMER_EMAIL', 'collector@fetachino.com') ?: 'collector@fetachino.com';

        $studioId = $this->db->insert('users', [
            'name' => 'Ahmed Balde',
            'email' => $studioEmail,
            'password_hash' => password_hash($studioPassword, PASSWORD_DEFAULT),
            'role' => 'admin',
            'created_at' => $now,
        ]);

        $collectorId = $this->db->insert('users', [
            'name' => 'Mina Okafor',
            'email' => $collectorEmail,
            'password_hash' => password_hash($collectorPassword, PASSWORD_DEFAULT),
            'role' => 'customer',
            'created_at' => date('Y-m-d H:i:s', strtotime('-38 days')),
        ]);

        $products = [
            [
                'slug' => 'chromatic-drift',
                'title' => 'Chromatic Drift',
                'subtitle' => 'Colour as a slow-moving weather system.',
                'description' => "A field of pigment caught mid-collapse. Chromatic Drift began as a generative study of how two incompatible colour temperatures behave when they are forced to share an edge.\n\nThe final plate is printed on 310gsm cotton rag with a matte finish. Each copy is numbered and embossed with the studio seal. The image is designed to change character across the day: cool at dawn, almost electric under warm light.",
                'price_cents' => 18000,
                'edition_size' => 40,
                'medium' => 'Giclée print',
                'dimensions' => '50 × 70 cm',
                'image' => 'assets/art/chromatic-drift.svg',
                'accent' => '#2B3BFF',
                'status' => 'published',
                'featured' => 1,
                'stock' => 12,
                'sort_order' => 1,
                'created_at' => date('Y-m-d H:i:s', strtotime('-48 days')),
            ],
            [
                'slug' => 'signal-noise',
                'title' => 'Signal / Noise',
                'subtitle' => 'A transmission from the space between stations.',
                'description' => "A risograph edition built from twenty-four scans of dead air, shortwave static, and a single green circle. Printed in fluorescent green and black on recycled stock.\n\nThe registration is intentionally imperfect. Every sheet carries a different grain and a slightly different pulse.",
                'price_cents' => 12000,
                'edition_size' => 80,
                'medium' => 'Risograph print',
                'dimensions' => '42 × 59.4 cm',
                'image' => 'assets/art/signal-noise.svg',
                'accent' => '#D8FF3E',
                'status' => 'published',
                'featured' => 1,
                'stock' => 26,
                'sort_order' => 2,
                'created_at' => date('Y-m-d H:i:s', strtotime('-41 days')),
            ],
            [
                'slug' => 'soft-machine',
                'title' => 'Soft Machine',
                'subtitle' => 'Chrome, cobalt, and the shape of a thought.',
                'description' => "A study of the moment a tool becomes an aesthetic. Soft Machine samples the highlights from a decade of product photography, folds them into a single impossible object, and prints the result at architectural scale.\n\nArchival pigment on 300gsm baryta paper. The surface has a quiet sheen that catches light from the side. Edition of 25.",
                'price_cents' => 24000,
                'edition_size' => 25,
                'medium' => 'Archival pigment',
                'dimensions' => '70 × 100 cm',
                'image' => 'assets/art/soft-machine.svg',
                'accent' => '#8E7BFF',
                'status' => 'published',
                'featured' => 1,
                'stock' => 18,
                'sort_order' => 3,
                'created_at' => date('Y-m-d H:i:s', strtotime('-32 days')),
            ],
            [
                'slug' => 'afterimage',
                'title' => 'Afterimage',
                'subtitle' => 'What remains when you close your eyes.',
                'description' => "Three circles, one impossible overlap, and a red that refuses to sit still. Afterimage is a screenprint in four passes, built to make the eye complete a shape that is not there.\n\nPrinted by hand in a small run. Slight shifts in registration are part of the edition.",
                'price_cents' => 15000,
                'edition_size' => 50,
                'medium' => 'Screenprint',
                'dimensions' => '50 × 70 cm',
                'image' => 'assets/art/afterimage.svg',
                'accent' => '#FF4B23',
                'status' => 'published',
                'featured' => 1,
                'stock' => 9,
                'sort_order' => 4,
                'created_at' => date('Y-m-d H:i:s', strtotime('-26 days')),
            ],
            [
                'slug' => 'tension-study',
                'title' => 'Tension Study',
                'subtitle' => 'A grid that has learned to bend.',
                'description' => "An offset print for the wall above the desk. Tension Study takes the studio's working grid and applies pressure until it gives.\n\nPrinted in dense black and one warm red on uncoated stock. An open edition, signed and stamped by the studio.",
                'price_cents' => 9500,
                'edition_size' => 100,
                'medium' => 'Digital offset',
                'dimensions' => '30 × 40 cm',
                'image' => 'assets/art/tension-study.svg',
                'accent' => '#FF4B23',
                'status' => 'published',
                'featured' => 0,
                'stock' => 34,
                'sort_order' => 5,
                'created_at' => date('Y-m-d H:i:s', strtotime('-19 days')),
            ],
            [
                'slug' => 'night-garden',
                'title' => 'Night Garden',
                'subtitle' => 'Botany for rooms without windows.',
                'description' => "A dark botanical study drawn with a single line and interrupted by a constellation of silver ink. Night Garden is the first edition in the studio's At Night series.\n\nPigment on cotton paper, hand-finished with two metallic passes. Edition of 30. Ships flat in a museum-grade sleeve.",
                'price_cents' => 21000,
                'edition_size' => 30,
                'medium' => 'Pigment on cotton',
                'dimensions' => '60 × 80 cm',
                'image' => 'assets/art/night-garden.svg',
                'accent' => '#9DDBB8',
                'status' => 'published',
                'featured' => 0,
                'stock' => 4,
                'sort_order' => 6,
                'created_at' => date('Y-m-d H:i:s', strtotime('-12 days')),
            ],
        ];

        foreach ($products as $product) {
            $this->db->insert('products', $product);
        }

        $posts = [
            [
                'slug' => 'the-edition-is-a-promise',
                'title' => 'The edition is a promise',
                'excerpt' => 'On scarcity, care, and why a number written in pencil still matters in a world that can duplicate anything.',
                'body' => "## The object is a promise\n\nAn edition is not a limit invented to make a thing expensive. It is a promise about attention: this image will be made carefully, this many times, and then the studio will stop.\n\nIn a feed, an image is infinite and weightless. On paper, it has a body. It can be damaged. It can be held.\n\n> The edition is a small argument for the value of an ending.\n\n## What gets counted\n\nWe number every print by hand. The number is not a ranking. It is a record of a specific afternoon, a specific run of ink, a specific person standing over the drying rack.\n\n- 310gsm cotton rag, acid-free\n- Signed and embossed on the reverse\n- A lifetime exchange if the work arrives damaged\n\n## A slower kind of distribution\n\nWe release work in small chapters rather than endless drops. When a chapter closes, the plates are retired. The archive remains, but the object does not. This is not a marketing tactic. It is how we keep the work honest.",
                'category' => 'Field notes',
                'accent' => '#D8FF3E',
                'read_minutes' => 5,
                'status' => 'published',
                'featured' => 1,
                'author_id' => $studioId,
                'published_at' => date('Y-m-d H:i:s', strtotime('-8 days')),
                'created_at' => date('Y-m-d H:i:s', strtotime('-8 days')),
            ],
            [
                'slug' => 'notes-on-a-softer-machine',
                'title' => 'Notes on a softer machine',
                'excerpt' => 'A working note on generative systems, restraint, and designing the rules instead of the result.',
                'body' => "## Rules, not pictures\n\nThe most useful thing a generative system can do is surprise its author without embarrassing them. That means constrained randomness: a narrow palette, a fixed grid, one variable allowed to move.\n\nFor Chromatic Drift, the system had three rules:\n\n1. Two colour fields must overlap.\n2. Neither field may fully contain the other.\n3. The edge must remain unresolved.\n\n## The machine is a collaborator, not an author\n\nWe run hundreds of studies and keep very few. The process is closer to editing than to generating. The algorithm expands the range of accidents; the studio decides which accident deserves paper.\n\n> A good system produces a family resemblance, not a signature.\n\n## Software as material\n\nA print is a compression of decisions: colour, scale, stock, registration, proofing. Code is simply one more material in that chain. The goal is not to hide the machine. It is to make the machine worth looking at.",
                'category' => 'Process',
                'accent' => '#2B3BFF',
                'read_minutes' => 4,
                'status' => 'published',
                'featured' => 0,
                'author_id' => $studioId,
                'published_at' => date('Y-m-d H:i:s', strtotime('-20 days')),
                'created_at' => date('Y-m-d H:i:s', strtotime('-20 days')),
            ],
            [
                'slug' => 'what-the-screen-cannot-hold',
                'title' => 'What the screen cannot hold',
                'excerpt' => 'Texture, scale, and the small failures that make a physical object feel alive.',
                'body' => "## The missing dimension\n\nA screen can show you colour. It can show you composition. It cannot show you what happens when light rakes across a sheet of cotton paper at four in the afternoon.\n\nThat is not a defect of digital work. It is a difference in medium. The mistake is pretending the difference does not exist.\n\n## Scale changes the sentence\n\nA 30cm print is a sentence. A 100cm print is an argument. The same image can be intimate or architectural depending on the distance it asks you to stand.\n\n> We design each edition at its final size, not at the size of a preview window.\n\n## Touch is information\n\nThe deckled edge, the weight of the tube, the smell of the ink: these are not extras. They are how the object tells you it is real.\n\nWe ship every print flat, wrapped in glassine, with a numbered certificate. Not because the certificate is precious, but because the ritual is.",
                'category' => 'Essay',
                'accent' => '#FF4B23',
                'read_minutes' => 6,
                'status' => 'published',
                'featured' => 0,
                'author_id' => $studioId,
                'published_at' => date('Y-m-d H:i:s', strtotime('-35 days')),
                'created_at' => date('Y-m-d H:i:s', strtotime('-35 days')),
            ],
            [
                'slug' => 'a-grid-is-a-kind-of-weather',
                'title' => 'A grid is a kind of weather',
                'excerpt' => 'The studio grid as a living system: how structure gives improvisation somewhere to land.',
                'body' => "## Structure as atmosphere\n\nA grid is usually described as a cage. We prefer to think of it as weather: a set of conditions that makes a certain kind of growth possible.\n\nEvery project begins with a field. The field has a rhythm, a margin, a set of permitted breaks. The interesting work happens when something leans against the rule.\n\n## The useful tension\n\nToo much structure and the page becomes furniture. Too little and it becomes noise. The studio is happiest in the narrow band where the system is legible but the outcome is not obvious.\n\n> Design the room; leave a window open.\n\n## A note on tools\n\nWe use a small stack on purpose. A text editor, a browser, a printer, a ruler. Constraint is not nostalgia. It is a way to keep the decision close to the hand.",
                'category' => 'Field notes',
                'accent' => '#8E7BFF',
                'read_minutes' => 3,
                'status' => 'published',
                'featured' => 0,
                'author_id' => $studioId,
                'published_at' => date('Y-m-d H:i:s', strtotime('-51 days')),
                'created_at' => date('Y-m-d H:i:s', strtotime('-51 days')),
            ],
        ];

        foreach ($posts as $post) {
            $this->db->insert('posts', $post);
        }

        $names = ['Mina Okafor', 'Jonas Reed', 'Amara Diallo', 'Sofia Lind', 'Theo Marchand', 'Nia Bennett', 'Elias Voss'];
        $cities = [
            ['Brooklyn', '11201', 'United States'],
            ['London', 'E2 7DD', 'United Kingdom'],
            ['Dakar', '11500', 'Senegal'],
            ['Stockholm', '118 20', 'Sweden'],
            ['Paris', '75011', 'France'],
            ['Toronto', 'M6J 1A1', 'Canada'],
        ];

        $statuses = ['paid', 'shipped', 'fulfilled', 'paid', 'fulfilled', 'shipped', 'paid', 'fulfilled', 'pending', 'paid', 'fulfilled', 'shipped'];
        for ($i = 0; $i < 12; $i++) {
            $dayOffset = 13 - $i;
            $createdAt = date('Y-m-d H:i:s', strtotime('-' . $dayOffset . ' days +' . (9 + $i) . ' hours'));
            $city = $cities[$i % count($cities)];
            $productA = $products[$i % count($products)];
            $productB = $products[($i + 2) % count($products)];
            $quantityA = 1;
            $quantityB = $i % 3 === 0 ? 1 : 0;
            $subtotal = $productA['price_cents'] * $quantityA + $productB['price_cents'] * $quantityB;
            $shipping = $subtotal >= 25000 ? 0 : 1200;
            $id = $this->db->insert('orders', [
                'user_id' => $i % 4 === 0 ? $collectorId : null,
                'number' => 'F-' . date('y') . '-' . str_pad((string) (100 + $i), 4, '0', STR_PAD_LEFT),
                'email' => $i % 4 === 0 ? $collectorEmail : strtolower(str_replace(' ', '.', $names[$i % count($names)])) . '@example.com',
                'name' => $i % 4 === 0 ? 'Mina Okafor' : $names[$i % count($names)],
                'address_line1' => (string) (12 + $i) . ' ' . ['Orchard', 'Mercer', 'Rue de Charonne', 'Hantverkargatan', 'Atlantic'][$i % 5] . ' Street',
                'address_line2' => '',
                'city' => $city[0],
                'postal_code' => $city[1],
                'country' => $city[2],
                'subtotal_cents' => $subtotal,
                'shipping_cents' => $shipping,
                'total_cents' => $subtotal + $shipping,
                'status' => $statuses[$i],
                'public_token' => bin2hex(random_bytes(18)),
                'notes' => '',
                'created_at' => $createdAt,
            ]);

            $this->db->insert('order_items', [
                'order_id' => $id,
                'product_id' => null,
                'title' => $productA['title'],
                'price_cents' => $productA['price_cents'],
                'quantity' => $quantityA,
            ]);

            if ($quantityB > 0) {
                $this->db->insert('order_items', [
                    'order_id' => $id,
                    'product_id' => null,
                    'title' => $productB['title'],
                    'price_cents' => $productB['price_cents'],
                    'quantity' => $quantityB,
                ]);
            }
        }

        foreach (['ada@studio.example', 'hello@formandfield.example', 'marcus@example.com', 'yuki@example.com', 'noor@example.com', 'sam@example.com', 'lea@example.com', 'ines@example.com'] as $index => $email) {
            $this->db->insert('subscribers', [
                'email' => $email,
                'created_at' => date('Y-m-d H:i:s', strtotime('-' . ($index * 3 + 1) . ' days')),
            ]);
        }

        $this->db->insert('audit_log', [
            'actor_id' => $studioId,
            'action' => 'seeded the studio archive',
            'entity' => 'studio',
            'entity_id' => null,
            'meta' => json_encode(['products' => count($products), 'posts' => count($posts), 'orders' => 12]),
            'created_at' => $now,
        ]);
    }
}