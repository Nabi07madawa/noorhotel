<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Room;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::truncate();
        Room::truncate();

        User::create([
            'name'     => 'Admin Hôtel',
            'email'    => 'admin@hotelroyal.fr',
            'password' => Hash::make('Admin@2025'),
            'is_admin' => true,
        ]);

        User::create([
            'name'     => 'Jean Dupont',
            'email'    => 'client@test.fr',
            'password' => Hash::make('Client@2025'),
            'is_admin' => false,
        ]);

        $rooms = [
            ['name' => 'Chambre Standard Jardin',      'type' => 'standard', 'description' => 'Chambre confortable avec vue sur le jardin intérieur. Literie haut de gamme et salle de bain privée.',             'price_per_night' => 89,  'capacity' => 2, 'surface' => 22,  'image_url' => 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800&q=80'],
            ['name' => 'Chambre Standard Vue Ville',   'type' => 'standard', 'description' => 'Chambre standard avec vue sur la ville. Bureau de travail et Wi-Fi haut débit.',                                    'price_per_night' => 99,  'capacity' => 2, 'surface' => 24,  'image_url' => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=800&q=80'],
            ['name' => 'Chambre Standard Twin',        'type' => 'standard', 'description' => 'Chambre standard avec deux lits simples, idéale pour deux voyageurs. Climatisation et Wi-Fi inclus.',              'price_per_night' => 95,  'capacity' => 2, 'surface' => 23,  'image_url' => 'https://images.unsplash.com/photo-1505692952047-1a78307da8f2?w=800&q=80'],
            ['name' => 'Chambre Standard Cosy',        'type' => 'standard', 'description' => 'Chambre douillette avec décoration chaleureuse, parfaite pour un séjour romantique en solo.',                       'price_per_night' => 85,  'capacity' => 1, 'surface' => 20,  'image_url' => 'https://images.unsplash.com/photo-1586105251261-72a756497a11?w=800&q=80'],
            ['name' => 'Chambre Standard Supérieure',  'type' => 'standard', 'description' => 'Version améliorée de notre chambre standard avec literie premium et vue dégagée.',                                  'price_per_night' => 110, 'capacity' => 2, 'surface' => 26,  'image_url' => 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=800&q=80'],
            ['name' => 'Chambre Deluxe Balcon',        'type' => 'deluxe',   'description' => 'Spacieuse chambre Deluxe avec balcon privatif et vue panoramique. Bain à remous et minibar inclus.',               'price_per_night' => 149, 'capacity' => 2, 'surface' => 35,  'image_url' => 'https://images.unsplash.com/photo-1618773928121-c32242e63f39?w=800&q=80'],
            ['name' => 'Chambre Deluxe Familiale',     'type' => 'deluxe',   'description' => 'Grande chambre Deluxe pour les familles. Deux lits doubles et salle de bain avec baignoire.',                       'price_per_night' => 179, 'capacity' => 4, 'surface' => 45,  'image_url' => 'https://images.unsplash.com/photo-1540518614846-7eded433c457?w=800&q=80'],
            ['name' => 'Chambre Deluxe Vue Mer',       'type' => 'deluxe',   'description' => 'Chambre Deluxe avec vue imprenable sur la mer. Terrasse privée et service petit-déjeuner inclus.',                  'price_per_night' => 189, 'capacity' => 2, 'surface' => 38,  'image_url' => 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?w=800&q=80'],
            ['name' => 'Chambre Deluxe Business',      'type' => 'deluxe',   'description' => 'Chambre Deluxe équipée pour les voyageurs d\'affaires. Bureau spacieux, écran TV et accès lounge.',                'price_per_night' => 165, 'capacity' => 2, 'surface' => 40,  'image_url' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?w=800&q=80'],
            ['name' => 'Chambre Deluxe Junior Suite',  'type' => 'deluxe',   'description' => 'Entre la Deluxe et la Suite, avec coin salon séparé et baignoire balnéo.',                                          'price_per_night' => 210, 'capacity' => 3, 'surface' => 52,  'image_url' => 'https://images.unsplash.com/photo-1561501900-3701fa6a0864?w=800&q=80'],
            ['name' => 'Suite Royale',                 'type' => 'suite',    'description' => 'Suite avec salon privatif, jacuzzi et terrasse privée vue sur la ville. Service de majordome inclus.',              'price_per_night' => 299, 'capacity' => 2, 'surface' => 75,  'image_url' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&q=80'],
            ['name' => 'Suite Présidentielle',         'type' => 'suite',    'description' => 'Deux chambres, grand salon, salle à manger privée et terrasse panoramique. Service 24h/24.',                        'price_per_night' => 499, 'capacity' => 4, 'surface' => 120, 'image_url' => 'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=800&q=80'],
            ['name' => 'Suite Lune de Miel',           'type' => 'suite',    'description' => 'Suite romantique avec pétales de roses, champagne à l\'arrivée, baignoire XXL et vue coucher de soleil.',           'price_per_night' => 349, 'capacity' => 2, 'surface' => 80,  'image_url' => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=800&q=80'],
            ['name' => 'Suite Familiale Prestige',     'type' => 'suite',    'description' => 'Suite spacieuse pour les familles avec deux chambres, salon et cuisine équipée. Parfaite pour un long séjour.',      'price_per_night' => 420, 'capacity' => 6, 'surface' => 110, 'image_url' => 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=800&q=80'],
            ['name' => 'Suite Panoramique',            'type' => 'suite',    'description' => 'Suite au dernier étage avec vue 360° sur la ville. Terrasse privée, bar personnel et accès spa prioritaire.',       'price_per_night' => 599, 'capacity' => 2, 'surface' => 95,  'image_url' => 'https://images.unsplash.com/photo-1564501049412-61c2a3083791?w=800&q=80'],
        ];

        foreach ($rooms as $room) {
            Room::create(array_merge($room, ['is_available' => true, 'has_wifi' => true]));
        }
    }
}
