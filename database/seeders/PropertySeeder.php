<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Property;
use App\Models\PropertyImage;

class PropertySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer des utilisateurs courtiers si ils n'existent pas
        $courtiers = User::where('role', 'courtier')->get();
        
        if ($courtiers->isEmpty()) {
            $courtiers = collect([
                User::create([
                    'name' => 'Marie Dupont',
                    'email' => 'marie.dupont@immoplus.com',
                    'password' => bcrypt('password'),
                    'role' => 'courtier',
                    'phone' => '01 23 45 67 89',
                    'bio' => 'Spécialiste en immobilier résidentiel avec 10 ans d\'expérience.',
                    'license_number' => 'CPI1234567890'
                ]),
                User::create([
                    'name' => 'Pierre Martin',
                    'email' => 'pierre.martin@immoplus.com',
                    'password' => bcrypt('password'),
                    'role' => 'courtier',
                    'phone' => '01 98 76 54 32',
                    'bio' => 'Expert en immobilier commercial et investissement.',
                    'license_number' => 'CPI0987654321'
                ])
            ]);
        }

        // Créer des propriétés de test
        $properties = [
            [
                'title' => 'Magnifique appartement 3 pièces avec balcon',
                'description' => 'Superbe appartement de 3 pièces situé dans un quartier calme et résidentiel. Il dispose d\'une belle exposition sud avec un balcon donnant sur un jardin arboré. L\'appartement comprend une entrée avec placard, un séjour lumineux, une cuisine équipée, deux chambres et une salle de bain avec WC. Proche des transports et commerces.',
                'type' => 'appartement',
                'transaction_type' => 'vente',
                'price' => 285000.00,
                'address' => '15 rue des Lilas',
                'city' => 'Lyon',
                'postal_code' => '69003',
                'surface_area' => 68,
                'bedrooms' => 2,
                'bathrooms' => 1,
                'year_built' => 2010,
                'garage' => false,
                'garden' => false,
                'status' => 'disponible',
                'user_id' => $courtiers->first()->id
            ],
            [
                'title' => 'Maison familiale avec jardin - 4 chambres',
                'description' => 'Belle maison familiale de 120m² habitables avec un jardin de 400m². Elle se compose au rez-de-chaussée d\'une entrée, d\'un séjour-salon avec cheminée, d\'une cuisine aménagée ouverte sur la terrasse, d\'une chambre et d\'une salle d\'eau. À l\'étage : 3 chambres, une salle de bain et des combles aménageables. Garage et dépendances.',
                'type' => 'maison',
                'transaction_type' => 'vente',
                'price' => 450000.00,
                'address' => '8 impasse du Soleil',
                'city' => 'Villeurbanne',
                'postal_code' => '69100',
                'surface_area' => 120,
                'bedrooms' => 4,
                'bathrooms' => 2,
                'year_built' => 1995,
                'garage' => true,
                'garden' => true,
                'status' => 'disponible',
                'user_id' => $courtiers->last()->id
            ],
            [
                'title' => 'Studio meublé centre-ville',
                'description' => 'Studio entièrement meublé et équipé en centre-ville. Idéal pour étudiant ou jeune actif. Comprend un coin nuit, un espace salon, une kitchenette équipée et une salle d\'eau. Immeuble sécurisé avec digicode. Proche universités et transports.',
                'type' => 'appartement',
                'transaction_type' => 'location',
                'price' => 650.00,
                'address' => '25 rue de la République',
                'city' => 'Lyon',
                'postal_code' => '69002',
                'surface_area' => 25,
                'bedrooms' => 0,
                'bathrooms' => 1,
                'year_built' => 2005,
                'garage' => false,
                'garden' => false,
                'status' => 'disponible',
                'user_id' => $courtiers->first()->id
            ],
            [
                'title' => 'Local commercial - Emplacement premium',
                'description' => 'Local commercial de 80m² dans rue piétonne très passante. Vitrine sur rue, réserve, bureau et sanitaires. Climatisation. Idéal pour commerce de détail, restauration rapide ou services. Disponible immédiatement.',
                'type' => 'commercial',
                'transaction_type' => 'location',
                'price' => 2500.00,
                'address' => '12 rue Mercière',
                'city' => 'Lyon',
                'postal_code' => '69002',
                'surface_area' => 80,
                'bedrooms' => null,
                'bathrooms' => 1,
                'year_built' => 1980,
                'garage' => false,
                'garden' => false,
                'status' => 'disponible',
                'user_id' => $courtiers->last()->id
            ],
            [
                'title' => 'Terrain constructible - Vue dégagée',
                'description' => 'Terrain constructible de 1200m² avec vue dégagée sur la campagne. Exposition sud, légèrement en pente. Viabilités en bordure de terrain. Possibilité de construire une maison de 150m² environ. Quartier résidentiel calme.',
                'type' => 'terrain',
                'transaction_type' => 'vente',
                'price' => 180000.00,
                'address' => 'Chemin des Vignes',
                'city' => 'Caluire-et-Cuire',
                'postal_code' => '69300',
                'surface_area' => 1200,
                'bedrooms' => null,
                'bathrooms' => null,
                'year_built' => null,
                'garage' => false,
                'garden' => false,
                'status' => 'disponible',
                'user_id' => $courtiers->first()->id
            ],
            [
                'title' => 'Appartement T2 rénové avec terrasse',
                'description' => 'Bel appartement T2 entièrement rénové avec goût. Situé au 3ème étage avec ascenseur. Comprend une entrée, un séjour avec cuisine ouverte équipée, une chambre avec dressing, une salle de bain moderne et une belle terrasse de 15m². Parking privé inclus.',
                'type' => 'appartement',
                'transaction_type' => 'vente',
                'price' => 220000.00,
                'address' => '42 avenue Jean Jaurès',
                'city' => 'Bron',
                'postal_code' => '69500',
                'surface_area' => 52,
                'bedrooms' => 1,
                'bathrooms' => 1,
                'year_built' => 1985,
                'garage' => true,
                'garden' => false,
                'status' => 'sous_offre',
                'user_id' => $courtiers->last()->id
            ]
        ];

        foreach ($properties as $propertyData) {
            Property::create($propertyData);
        }
    }
}
