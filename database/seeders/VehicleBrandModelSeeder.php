<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Brand;
use App\Models\BrandModel;

class VehicleBrandModelSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('🚙 Vasıta Marka ve Modelleri Yükleniyor... (Bu işlem biraz sürebilir)');

        // ====================================================================
        // 3. MARKA VE MODELLER HARİTASI - ORİJİNAL KOD
        // ====================================================================
        $markaModelHaritasi = [
            'Otomobil' => [
                'Abarth' => ['500e', 'Cabrio'],
                'Acura' => ['ILX'],
                'Aion' => ['S', '580'],
                'Alfa Romeo' => ['Giulia', 'Giulia Quadrifoglio', 'Giulietta', '145', '146', '147', '156', '159', '166', '33', '75', 'Brera', 'GT', 'GTV', 'MiTo', 'Spider'],
                'Alpine' => ['A290', 'GT', 'GT Performance', 'GTS'],
                'Anadol' => ['A', 'A2', 'A2 SL'],
                'Arora' => ['S1'],
                'Aston Martin' => ['Cygnet', 'DB11', 'DB12', 'DB7', 'DB9', 'DBS', 'Rapide', 'Vanquish', 'Vantage'],
                'Audi' => ['A1', 'A2', 'A3', 'A4', 'A5', 'A6', 'A6 E-Tron', 'A7', 'A8', 'E-Tron GT', 'R8', 'RS', 'S Serisi', 'TT', 'TTS', '80 Serisi', '90 Serisi', '100 Serisi', '200 Serisi'],
                'Bentley' => ['Continental', 'Flying Spur', 'Mulsanne'],
                'BMW' => ['1 Serisi', '2 Serisi', '3 Serisi', '4 Serisi', '5 Serisi', '6 Serisi', '7 Serisi', '8 Serisi', 'i Serisi', 'M Serisi', 'Z Serisi'],
                'Buick' => ['Le Sabre', 'Park Avenue', 'Regal', 'Riviera', 'Roadmaster'],
                'BYD' => ['Dolphin', 'F3', 'Han', 'Seal'],
                'Cadillac' => ['CTS', 'BLS', 'Brougham', 'DeVille', 'Eldorado', 'Fleetwood', 'Seville', 'STS'],
                'Chery' => ['Alia', 'Chance', 'Kimo', 'Niche'],
                'Chevrolet' => ['Aveo', 'Camaro', 'Caprice', 'Celebrity', 'Corvette', 'Cruze', 'Epica', 'Evanda', 'Impala', 'Kalos', 'Lacetti', 'Rezzo', 'Spark'],
                'Chrysler' => ['300 C', '300 M', 'Concorde', 'Crossfire', 'LHS', 'Neon', 'PT Cruiser', 'Sebring', 'Stratus'],
                'Citroen' => ['AMI', 'C-Elysée', 'C1', 'C2', 'C3', 'e-C3', 'C3 Picasso', 'C4', 'C4 Grand Picasso', 'C4 Picasso', 'C4 X', 'e-C4', 'e-C4 X', 'C5', 'C6', 'C8', 'Saxo', 'Xsara', 'BX', 'Xantia', 'XM', 'ZX'],
                'Cupra' => ['Born', 'Leon'],
                'Dacia' => ['Jogger', 'Lodgy', 'Logan', 'Sandero', 'Solenza'],
                'Daewoo' => ['Nexia', 'Nubira', 'Espero', 'Lanos', 'Leganza', 'Matiz', 'Racer', 'Tico'],
                'Daihatsu' => ['Cuore', 'Materia', 'Sirion', 'Applause', 'Charade', 'Copen', 'YRV'],
                'Dodge' => ['Avenger', 'Challenger', 'Charger', 'Magnum'],
                'DS Automobiles' => ['DS 3', 'DS 4', 'DS 5', 'DS 9'],
                'Eagle' => ['Talon'],
                'Ferrari' => ['296', '360', '430', '458', '488', '575', '599', '812', 'California', '12Cilindri', 'F12', 'F355', 'F8', 'FF', 'Portofino', 'Roma', 'SF90'],
                'Fiat' => ['124 Spider', 'Albea', 'Brava', 'Bravo', '126 Bis', 'Coupe', 'Croma', '500 Ailesi', 'Egea', 'Idea', 'Linea', 'Marea', 'Mirafiori', 'Palio', 'Panda', 'Punto', 'Siena', 'Stilo', 'Tempra', 'Tipo', 'Topolino', 'Ulysse', 'UNO'],
                'Ford' => ['B-Max', 'C-Max', 'Escort', 'Fiesta', 'Focus', 'Fusion', 'Galaxy', 'Grand C-Max', 'Ka', 'Mondeo', 'Mustang', 'S-Max', 'Taurus', 'Cougar', 'Festiva', 'Granada', 'Orion', 'Probe', 'Scorpio', 'Sierra', 'Taunus', 'Thunderbird'],
                'Geely' => ['Echo', 'Emgrand', 'Familia', 'FC'],
                'Honda' => ['Accord', 'City', 'Civic', 'CR-Z', 'CRX', 'E', 'Integra', 'Jazz', 'Legend', 'Logo', 'Prelude', 'S2000', 'Shuttle', 'Odyssey'],
                'Hyundai' => ['Accent', 'Accent Blue', 'Accent Era', 'Atos', 'Centennial', 'Coupe', 'Elantra', 'Excel', 'Genesis', 'Getz', 'Grandeur', 'i10', 'i20', 'i20 Active', 'i20 N', 'i20 Troy', 'i30', 'i40', 'Ioniq', 'Ioniq 6', 'iX20', 'Matrix', 'S-Coupe', 'Sonata', 'Trajet'],
                'I-GO' => ['J4'],
                'Ikco' => ['Samand'],
                'Infiniti' => ['Q30', 'Q50', 'Q60', 'G', 'I30', 'M'],
                'Jaguar' => ['Daimler', 'F-Type', 'S-Type', 'Sovereign', 'X-Type', 'XE', 'XF', 'XJ', 'XJR', 'XJS', 'XK8', 'XKR'],
                'Jiayuan' => ['Eidola'],
                'Joyce' => ['One'],
                'Kia' => ['Cadenza', 'Capital', 'Carens', 'Carnival', 'Ceed', 'Cerato', 'Clarus', 'Magentis', 'Opirus', 'Optima', 'Picanto', 'Pride', 'Pro Ceed', 'Rio', 'Sephia', 'Shuma', 'Stinger', 'Venga'],
                'Kuba' => ['City', 'M5'],
                'Lada' => ['Kalina', 'Nova', 'Priora', 'Samara', 'VAZ', 'Vega'],
                'Lamborghini' => ['Aventador', 'Gallardo', 'Huracan', 'Revuelto', 'Temerario'],
                'Lancia' => ['Delta', 'Thema', 'Y (Ypsilon)', 'Kappa', 'Phedra', 'Thesis'],
                'Leapmotor' => ['T03'],
                'Lexus' => ['CT', 'ES', 'GS', 'IS', 'LC', 'LM', 'LS', 'RC'],
                'Lincoln' => ['Town Car'],
                'Lotus' => ['Elise', 'Emira', 'Esprit'],
                'Luqi' => ['EV300'],
                'Marcos' => ['Mantis'],
                'Maserati' => ['Cambiocorsa', 'Ghibli', 'GranCabrio', 'GranCabrio E', 'GranSport', 'GranTurismo', 'GranTurismo E', 'MC20', 'Spyder', 'Quattroporte', '2.24v', '4 Serisi'],
                'Mazda' => ['2', '3', '5', '6', 'MPV', 'MX', 'Premacy', '121', '323', '626', '929', 'Lantis', 'RX', 'Xedos'],
                'McLaren' => ['720S', 'Artura'],
                'Mercedes-Benz' => ['A Serisi', 'AMG GT', 'B Serisi', 'C Serisi', 'CL', 'CLA', 'CLE', 'CLC', 'CLK', 'CLS', 'E Serisi', 'EQE', 'EQS', 'Maybach S', 'R Serisi', 'S Serisi', 'SL', 'SLC', 'SLK', 'SLS AMG', '190', '200', '220', '230', '240', '250', '260', '280', '300', '380', '400', '420', '500', '560', '600'],
                'MG' => ['F', 'MG4', 'MG7', 'ZR', 'ZT'],
                'Micro' => ['Microlino'],
                'Mini' => ['Cooper', 'Cooper Clubman', 'Cooper Electric', 'John Cooper', 'One', 'Cooper S'],
                'Mitsubishi' => ['Attrage', 'Colt', 'Galant', 'Lancer', 'Lancer Evolution', '3000GT', 'Airtrek', 'Carisma', 'Diamante', 'Eclipse', 'Grandis', 'Sigma', 'Space Star', 'Space Wagon', 'Space Runner'],
                'Morgan' => ['Plus Four', 'Supersport'],
                'Nieve' => ['Evzoom'],
                'Nissan' => ['200 SX', '350 Z', 'Almera', 'Altima', 'Bluebird', 'GT-R', 'Laurel Altima', 'Maxima', 'Micra', 'Note', 'NX Coupe', 'Primera', 'Pulsar', 'Sentra', 'Skyline', 'Sunny', 'Teana', 'Z'],
                'Opel' => ['Adam', 'Agila', 'Ascona', 'Astra', 'Astra-e', 'Calibra', 'Cascada', 'Corsa', 'Corsa-e', 'GT (Roadster)', 'Insignia', 'Kadett', 'Manta', 'Meriva', 'Omega', 'Rekord', 'Signum', 'Tigra', 'Vectra', 'Zafira'],
                'Ortimobil' => ['Alexa'],
                'Peugeot' => ['106', '107', '205', '206', '206 +', '207', '208', 'e-208', '301', '305', '306', '307', '308', 'e-308', '405', '406', '407', '508', '605', '607', '807', 'Pars', 'RCZ', '1007'],
                'Plymouth' => ['Laser'],
                'Polestar' => ['Polestar 2 Long Range'],
                'Pontiac' => ['Firebird', 'Grand Am', 'Sunbird'],
                'Porsche' => ['718', '911', 'Boxster', 'Cayman', 'Panamera', 'Taycan Elektrik'],
                'Proton' => ['Gen-2', 'Saga', 'Savvy', 'Waja', '218', '315', '415', '416', '418', '420'],
                'Rainwoll' => ['RW 10'],
                'Reeder' => ['Reev Fancy'],
                'Regal Raptor' => ['K3 KLS', 'K4', 'K5', 'K5 Long', 'K5 Pro'],
                'Relive' => ['Baw1', 'EZI', 'N1'],
                'Renault' => ['Clio', 'Espace', 'Fluence', 'Fluence Z.E.', 'Grand Scenic', 'Grand Modüs', 'Laguna', 'Latitude', 'Megane', 'Megane E-Tech', 'Modus', 'Safrane', 'Scenic', 'Symbol', 'Taliant', 'Talisman', 'Twingo', 'Twizy', 'Vel Satis', 'ZOE', 'R5 E-Tech', 'R 5', 'R 9', 'R 11', 'R 12', 'R 19', 'R 21', 'R 25'],
                'RKS' => ['A1', 'D2', 'M5', 'R3'],
                'Rolls-Royce' => ['Ghost', 'Phantom', 'Wraith', 'Spectre'],
                'Rover' => ['25', '45', '75', '200', '214', '216', '220', '414', '416', '420', '620', '820', 'Streetwise'],
                'Saab' => ['9-3', '9-5', '900', '9000'],
                'Saipa' => ['Saba'],
                'Seat' => ['Alhambra', 'Altea', 'Cordoba', 'Exeo', 'Ibiza', 'Leon', 'Marbella', 'Toledo'],
                'Skoda' => ['Citigo', 'Fabia', 'Favorit', 'Felicia', 'Forman', 'Octavia', 'Rapid', 'Roomster', 'Scala', 'Superb'],
                'Smart' => ['Fortwo', 'Forfour', 'Roadster'],
                'Suzuki' => ['Alto', 'Baleno', 'Splash', 'Swift', 'SX4', 'Wagon R', 'Liana', 'Maruti'],
                'Tata' => ['Indica', 'Indigo', 'Marina', 'Vista', 'Manza'],
                'Tesla' => ['Model 3', 'Model S', 'Model X', 'Model Y'],
                'The London Taxi' => ['TX4'],
                'Tofaş' => ['Doğan', 'Kartal', 'Murat', 'Şahin', 'Serçe'],
                'TOGG' => ['T10F'],
                'Toyota' => ['Auris', 'Avensis', 'Camry', 'Carina', 'Celica', 'Corolla', 'Corona', 'Cressida', 'GT86', 'MR2', 'Prius', 'Scion TC', 'Starlet', 'Supra', 'Tercel', 'Urban Cruiser', 'Verso', 'Yaris'],
                'Vanderhall' => ['Carmel GTS', 'Venice GTS'],
                'Volkswagen' => ['Arteon', 'Beetle', 'Bora', 'EOS', 'FOX', 'Golf', 'ID.3', 'ID.7', 'Jetta', 'Lupo', 'Passat', 'Passat Alltrack', 'Passat Variant', 'Phaeton', 'Polo', 'Scirocco', 'Sharan', 'Touran', 'Up Club', 'VW CC', 'Vento'],
                'Volta' => ['EV1', 'EV2'],
                'XEV' => ['Yoyo'],
                'Yuki' => ['Amy', 'Hector Pro'],
                'ZAZ' => ['Chance']
            ],
            
            'Arazi, SUV & Pickup' => [
                'Acura' => [], 'Alfa Romeo' => [], 'Aston Martin' => [], 'Audi' => [], 'Bentley' => [], 'BMW' => [], 
                'BYD' => [], 'Cadillac' => [], 'Chery' => [], 'Chevrolet' => [], 'Chrysler' => [], 'Citroen' => [], 
                'Cupra' => [], 'Dacia' => [], 'Daewoo' => [], 'Daihatsu' => [], 'DFM' => [], 'DFSK' => [], 'Dodge' => [], 
                'DS Automobiles' => [], 'Ferrari' => [], 'Fiat' => [], 'Ford' => [], 'Forthing' => [], 'Foton' => [], 
                'GMC' => [], 'Haima' => [], 'Honda' => [], 'Hongqi' => [], 'Hummer' => [], 'Hyundai' => [], 'Infiniti' => [], 
                'Isuzu' => [], 'Jaecoo' => [], 'Jaguar' => [], 'Jeep' => [], 'KGM SsangYong' => [], 'Kia' => [], 
                'Lada' => [], 'Lamborghini' => [], 'Land Rover' => [], 'Lexus' => [], 'Lincoln' => [], 'Lynk & Co' => [], 
                'Mahindra' => [], 'Maserati' => [], 'Mazda' => [], 'Mercedes-Benz' => [], 'MG' => [], 'Mini' => [], 
                'Mitsubishi' => [], 'Nissan' => [], 'Opel' => [], 'Peugeot' => [], 'Porsche' => [], 'Renault' => [], 
                'Rolls-Royce' => [], 'Santana' => [], 'Seat' => [], 'Seres' => [], 'Skoda' => [], 'Skywell' => [], 
                'Subaru' => [], 'Suzuki' => [], 'SWM' => [], 'Tata' => [], 'TOGG' => [], 'Toyota' => [], 'Volkswagen' => [], 
                'Volvo' => [], 'Voyah' => []
            ],

            'Elektrikli Araçlar' => [
                'Elektrikli Otomobil' => [], 'Elektrikli SUV & Pickup' => [], 'Elektrikli Minivan & Panelvan' => [], 
                'Elektrikli Motosiklet' => [], 'Elektrikli ATV' => [], 'Elektrikli UTV' => [], 'Elektrikli Kickscooter' => [], 
                'Elektrikli Hizmet Araçları' => []
            ],

            'Motosiklet' => [
                'Abush' => [], 'AJP' => [], 'Altai' => [], 'Apachi' => [], 'Apec' => [], 'Aprilia' => [], 'Ariic' => [], 
                'Arora' => [], 'Asya' => [], 'Bajaj' => [], 'Barossa' => [], 'Belderia' => [], 'Benda Motor' => [], 
                'Benelli' => [], 'Beta' => [], 'Better' => [], 'Bisan' => [], 'BMW' => [], 'Boom' => [], 'Borelli Ledow' => [], 
                'Brixton' => [], 'BSA' => [], 'BuMoto/Jinling' => [], 'Can-Am' => [], 'CFmoto' => [], 'Cheeta' => [], 
                'Cosmopolitan' => [], 'CRN' => [], 'CSN Motor' => [], 'Çelik Motor' => [], 'Daelim' => [], 'Delta Motorcycle' => [], 
                'Derbi' => [], 'Dofern' => [], 'Doohan' => [], 'Dorado' => [], 'Ducati' => [], 'Enbest' => [], 'Falcon' => [], 
                'Fantic' => [], 'FCM' => [], 'Flamingo' => [], 'FYM' => [], 'GasGas' => [], 'Gilera' => [], 'Haojin' => [], 
                'Haojue' => [], 'Harley-Davidson' => [], 'Hero' => [], 'Honda' => [], 'Husaberg' => [], 'Husqvarna' => [], 
                'Hyosung' => [], 'Indian' => [], 'Işıldar' => [], 'Italjet' => [], 'IZH' => [], 'Jawa' => [], 'Jaxin' => [], 
                'Jinding' => [], 'Jinlun' => [], 'Jonway' => [], 'JPN Motor' => [], 'Kadırga' => [], 'Kamax' => [], 'Kangda' => [], 
                'Kanuni' => [], 'Kawasaki' => [], 'Kayo Moto' => [], 'Keeway' => [], 'Kimmi' => [], 'Kinetic' => [], 
                'Kinroad' => [], 'Kove' => [], 'Kral Motor' => [], 'KTM' => [], 'Kuba' => [], 'Kymco' => [], 'Lambretta' => [], 
                'Leksas' => [], 'Lifan' => [], 'LML' => [], 'Malaguti' => [], 'Maranta' => [], 'Megelli' => [], 'Meka Motor' => [], 
                'Memnun' => [], 'Minsk' => [], 'Mobylette' => [], 'Modenas' => [], 'Mondial' => [], 'Monero' => [], 'Moto Guzzi' => [], 
                'Motolux' => [], 'Moto Morini' => [], 'Motoran' => [], 'Motosan' => [], 'Motozeus' => [], 'Musatti' => [], 
                'Mutt' => [], 'MV Agusta' => [], 'MZ' => [], 'Nanok' => [], 'Ningbo Longjia' => [], 'Peugeot' => [], 'Piaggio' => [], 
                'Pioneer' => [], 'Polaris' => [], 'Puch' => [], 'QJ' => [], 'Qooder' => [], 'Ramzey' => [], 'Regal Raptor' => [], 
                'Revolt' => [], 'Rialli' => [], 'Rieju' => [], 'RKN' => [], 'RKS' => [], 'RMG Moto Gusto' => [], 'Royal Alloy' => [], 
                'Royal Enfield' => [], 'Rutec' => [], 'Salcano' => [], 'Seger' => [], 'SFM' => [], 'Shenke' => [], 'Sherco' => [], 
                'Shinari' => [], 'Ski-doo' => [], 'Skygo' => [], 'Skyjet' => [], 'Skyteam' => [], 'Spada' => [], 'Stmax' => [], 
                'Suzuki' => [], 'SWM' => [], 'SYM' => [], 'Taktas Motor' => [], 'Telstar' => [], 'TGB' => [], 'TM Racing' => [], 
                'Togo' => [], 'Triumph' => [], 'Truva' => [], 'TT' => [], 'TVS' => [], 'UğurSam' => [], 'UM' => [], 'Vespa' => [], 
                'Victory' => [], 'Vitello' => [], 'Voge' => [], 'Volta' => [], 'Wuxi' => [], 'Xingyue' => [], 'Yamaha' => [], 
                'Yiben' => [], 'Yiying' => [], 'Yuan' => [], 'Yuki' => [], 'Zealsun' => [], 'Zelsun' => [], 'Zongshen' => [], 
                'Zontes' => [], 'Zorro' => []
            ],

            'Minivan & Panelvan' => [
                'Askam' => [], 'BMC' => [], 'Chery' => [], 'Chevrolet' => [], 'Chrysler' => [], 'Citroen' => [], 'Dacia' => [], 
                'Daewoo' => [], 'Daihatsu' => [], 'DFM' => [], 'DFSK' => [], 'Dodge' => [], 'FAW' => [], 'Fiat' => [], 
                'Ford' => [], 'GAZ' => [], 'GMC' => [], 'HFKanuni' => [], 'Hyundai' => [], 'Iveco' => [], 'Kia' => [], 
                'Lancia' => [], 'MAN' => [], 'Maxus' => [], 'Mazda' => [], 'Mercedes-Benz' => [], 'Mitsubishi' => [], 
                'Nissan' => [], 'Opel' => [], 'Peugeot' => [], 'Piaggio' => [], 'Pontiac' => [], 'Regal Raptor' => [], 
                'Renault' => [], 'Seat' => [], 'Skoda' => [], 'Suzuki' => [], 'SWM' => [], 'Tenax' => [], 'Toyota' => [], 'Volkswagen' => []
            ],

            'Ticari Araçlar' => [
                'Minibüs & Midibüs' => [], 'Otobüs' => [], 'Kamyon & Kamyonet' => [], 'Çekici' => [], 'Dorse' => [], 
                'Römork' => [], 'Karoser & Üst Yapı' => [], 'Oto Kurtarıcı & Taşıyıcı' => [], 'Ticari Hat & Ticari Plaka' => []
            ],

            'Kiralık Araçlar' => [
                'Otomobil' => [], 'Arazi, SUV & Pick-up' => [], 'Minivan & Panelvan' => [], 'Motosiklet & ATV' => [], 
                'Klasik Araç' => [], 'Otobüs & Minibüs' => [], 'Kamyon, Kamyonet & Çekici' => [], 'Oto Kurtarıcı & Taşıyıcı' => [], 
                'Hava Aracı' => [], 'Karavan' => [], 'Elektrikli Araç' => []
            ],

            'Deniz Araçları' => [
                'Motoryat' => [], 'Yelkenli' => [], 'Katamaran' => [], 'Sürat Teknesi' => [], 'Bot' => [], 'Jet Ski' => [], 
                'Güverte Teknesi (Deck Boat)' => [], 'Sandal' => [], 'Tur Teknesi' => [], 'Gulet' => [], 'Balıkçı Teknesi' => [], 
                'Yolcu Gemisi' => [], 'Yük Gemisi / Tanker' => [], 'Hizmet Teknesi' => []
            ],

            'Hasarlı Araçlar' => [
                'Otomobil' => [], 'Arazi, SUV & Pickup' => [], 'Motosiklet' => [], 'Minivan & Panelvan' => [], 'Ticari Araçlar' => []
            ],

            'Karavan' => [
                'Çekme Karavan' => [], 'Motokaravan' => []
            ],

            'Klasik Araçlar' => [
                'Klasik Otomobiller' => [], 'Klasik Arazi Araçları' => [], 'Klasik Motosikletler' => [], 'Klasik Ticari Araçlar' => []
            ],

            'Hava Araçları' => [
                'Deniz Uçağı' => [], 'Helikopter' => [], 'Paramotor' => [], 'Uçak' => [], 'Yelken Kanat & Microlight' => []
            ],

            'ATV' => [
                'Aeon' => [], 'Altai' => [], 'Aodes' => [], 'Apachi' => [], 'Arctic Cat' => [], 'Arora' => [], 'Asya Motor' => [], 
                'Bashan' => [], 'BuMoto/Jinling' => [], 'Can-Am' => [], 'Cectek' => [], 'CFmoto' => [], 'Falcon' => [], 
                'Goes' => [], 'Honda' => [], 'Kanuni' => [], 'Kawasaki' => [], 'Kayo' => [], 'Kral Motor' => [], 'Kuba' => [], 
                'Kymco' => [], 'Linhai' => [], 'Loncin' => [], 'Mondial' => [], 'Motoran' => [], 'Polaris' => [], 'Pumarex' => [], 
                'QJ Motor' => [], 'Regal Raptor' => [], 'Regnum' => [], 'RKS' => [], 'Segway' => [], 'Skyjet' => [], 'SMC' => [], 
                'Suzuki' => [], 'SYM' => [], 'TGB' => [], 'Volta' => [], 'Wawasaky' => [], 'Yamaha' => [], 'Yuki' => [], 'Diğer Markalar' => []
            ],

            'UTV' => [
                'Aodes' => [], 'Buggy' => [], 'Can-Am' => [], 'CFmoto' => [], 'John Deere' => [], 'Kanuni' => [], 'Kawasaki' => [], 
                'Kuba' => [], 'Mondial' => [], 'Motolux' => [], 'Polaris' => [], 'Segway' => [], 'X&Y' => [], 'Yuki' => []
            ],

            'Engelli Plakalı Araçlar' => [
                'Otomobil' => [], 'Arazi Aracı & SUV' => [], 'Minivan & Panelvan' => [], 'Motosiklet' => []
            ]
        ];

        foreach ($markaModelHaritasi as $kategoriAdi => $markalar) {
            $kategori = Category::where('name', $kategoriAdi)->first();

            if ($kategori) {
                foreach ($markalar as $markaAdi => $modeller) {
                    $brand = Brand::firstOrCreate(['name' => $markaAdi]);
                    $brand->categories()->syncWithoutDetaching([$kategori->id]);

                    foreach ($modeller as $modelAdi) {
                        BrandModel::firstOrCreate([
                            'brand_id'    => $brand->id,
                            'category_id' => $kategori->id,
                            'parent_id'   => null,
                            'name'        => $modelAdi
                        ]);
                    }
                }
            }
        }
    }
}