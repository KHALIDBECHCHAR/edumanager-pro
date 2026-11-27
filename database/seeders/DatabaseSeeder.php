<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Administrator;
use App\Models\Book;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(UserSeeder::class);

        $students = [
            ['name' => 'Youssef El Idrissi',      'email' => 'youssef.elidrissi1@ecole.ma',   'phone' => '0612345601', 'section' => 'Informatique'],
            ['name' => 'Amina Benali',             'email' => 'amina.benali2@ecole.ma',         'phone' => '0612345602', 'section' => 'Math'],
            ['name' => 'Amine El Amrani',          'email' => 'amine.elamrani3@ecole.ma',       'phone' => '0612345603', 'section' => 'Physique'],
            ['name' => 'Khadija Cherkaoui',        'email' => 'khadija.cherkaoui4@ecole.ma',   'phone' => '0612345604', 'section' => 'SVT'],
            ['name' => 'Fatima El Alaoui',         'email' => 'fatima.elalaoui5@ecole.ma',      'phone' => '0612345605', 'section' => 'Littéraire'],
            ['name' => 'Hamza Benhaddou',          'email' => 'hamza.benhaddou6@ecole.ma',      'phone' => '0612345606', 'section' => 'Math'],
            ['name' => 'Zineb El Fassi',           'email' => 'zineb.elfassi7@ecole.ma',        'phone' => '0612345607', 'section' => 'Informatique'],
            ['name' => 'Mehdi Tazi',               'email' => 'mehdi.tazi8@ecole.ma',           'phone' => '0612345608', 'section' => 'Physique'],
            ['name' => 'Meryem El Mansouri',       'email' => 'meryem.elmansouri9@ecole.ma',    'phone' => '0612345609', 'section' => 'SVT'],
            ['name' => 'Karim Berrada',            'email' => 'karim.berrada10@ecole.ma',       'phone' => '0612345610', 'section' => 'Math'],
            ['name' => 'Hajar El Ouazzani',        'email' => 'hajar.elouazzani11@ecole.ma',    'phone' => '0612345611', 'section' => 'Littéraire'],
            ['name' => 'Rachid Lahlou',            'email' => 'rachid.lahlou12@ecole.ma',       'phone' => '0612345612', 'section' => 'Informatique'],
            ['name' => 'Nadia El Khatib',          'email' => 'nadia.elkhatib13@ecole.ma',      'phone' => '0612345613', 'section' => 'Physique'],
            ['name' => 'Tariq Benkirane',          'email' => 'tariq.benkirane14@ecole.ma',     'phone' => '0612345614', 'section' => 'Math'],
            ['name' => 'Sanaa El Harti',           'email' => 'sanaa.elharti15@ecole.ma',       'phone' => '0612345615', 'section' => 'SVT'],
            ['name' => 'Bilal Ziani',              'email' => 'bilal.ziani16@ecole.ma',         'phone' => '0612345616', 'section' => 'Informatique'],
            ['name' => 'Loubna El Filali',         'email' => 'loubna.elfilali17@ecole.ma',     'phone' => '0612345617', 'section' => 'Littéraire'],
            ['name' => 'Soufiane Bakkali',         'email' => 'soufiane.bakkali18@ecole.ma',    'phone' => '0612345618', 'section' => 'Math'],
            ['name' => 'Imane El Moudden',         'email' => 'imane.elmoudden19@ecole.ma',     'phone' => '0612345619', 'section' => 'Physique'],
            ['name' => 'Ilyas Naciri',             'email' => 'ilyas.naciri20@ecole.ma',        'phone' => '0612345620', 'section' => 'SVT'],
            ['name' => 'Salma El Ghazi',           'email' => 'salma.elghazi21@ecole.ma',       'phone' => '0612345621', 'section' => 'Informatique'],
            ['name' => 'Omar Tahiri',              'email' => 'omar.tahiri22@ecole.ma',         'phone' => '0612345622', 'section' => 'Math'],
            ['name' => 'Houda El Moussaoui',       'email' => 'houda.elmoussaoui23@ecole.ma',   'phone' => '0612345623', 'section' => 'Littéraire'],
            ['name' => 'Khalid Benomar',           'email' => 'khalid.benomar24@ecole.ma',      'phone' => '0612345624', 'section' => 'Physique'],
            ['name' => 'Widad El Yazidi',          'email' => 'widad.elyazidi25@ecole.ma',      'phone' => '0612345625', 'section' => 'SVT'],
            ['name' => 'Saad Chraibi',             'email' => 'saad.chraibi26@ecole.ma',        'phone' => '0612345626', 'section' => 'Informatique'],
            ['name' => 'Ghita El Hassani',         'email' => 'ghita.elhassani27@ecole.ma',     'phone' => '0612345627', 'section' => 'Math'],
            ['name' => 'Nabil Bouazza',            'email' => 'nabil.bouazza28@ecole.ma',       'phone' => '0612345628', 'section' => 'Physique'],
            ['name' => 'Layla El Kadiri',          'email' => 'layla.elkadiri29@ecole.ma',      'phone' => '0612345629', 'section' => 'Littéraire'],
            ['name' => 'Hicham El Idrissi',        'email' => 'hicham.elidrissi30@ecole.ma',    'phone' => '0612345630', 'section' => 'SVT'],
            ['name' => 'Nour Benali',              'email' => 'nour.benali31@ecole.ma',         'phone' => '0612345631', 'section' => 'Informatique'],
            ['name' => 'Ayoub El Amrani',          'email' => 'ayoub.elamrani32@ecole.ma',      'phone' => '0612345632', 'section' => 'Math'],
            ['name' => 'Rim Cherkaoui',            'email' => 'rim.cherkaoui33@ecole.ma',       'phone' => '0612345633', 'section' => 'Physique'],
            ['name' => 'Zakaria El Alaoui',        'email' => 'zakaria.elalaoui34@ecole.ma',    'phone' => '0612345634', 'section' => 'SVT'],
            ['name' => 'Sara Benhaddou',           'email' => 'sara.benhaddou35@ecole.ma',      'phone' => '0612345635', 'section' => 'Littéraire'],
            ['name' => 'Mouad El Fassi',           'email' => 'mouad.elfassi36@ecole.ma',       'phone' => '0612345636', 'section' => 'Informatique'],
            ['name' => 'Dounia Tazi',              'email' => 'dounia.tazi37@ecole.ma',         'phone' => '0612345637', 'section' => 'Math'],
            ['name' => 'Reda El Mansouri',         'email' => 'reda.elmansouri38@ecole.ma',     'phone' => '0612345638', 'section' => 'Physique'],
            ['name' => 'Yasmine Berrada',          'email' => 'yasmine.berrada39@ecole.ma',     'phone' => '0612345639', 'section' => 'SVT'],
            ['name' => 'Othmane El Ouazzani',      'email' => 'othmane.elouazzani40@ecole.ma',  'phone' => '0612345640', 'section' => 'Informatique'],
            ['name' => 'Chaimae Lahlou',           'email' => 'chaimae.lahlou41@ecole.ma',      'phone' => '0612345641', 'section' => 'Littéraire'],
            ['name' => 'Manal El Khatib',          'email' => 'manal.elkhatib42@ecole.ma',      'phone' => '0612345642', 'section' => 'Math'],
            ['name' => 'Ikram Benkirane',          'email' => 'ikram.benkirane43@ecole.ma',     'phone' => '0612345643', 'section' => 'Physique'],
            ['name' => 'Asma El Harti',            'email' => 'asma.elharti44@ecole.ma',        'phone' => '0612345644', 'section' => 'SVT'],
            ['name' => 'Hind Ziani',               'email' => 'hind.ziani45@ecole.ma',          'phone' => '0612345645', 'section' => 'Informatique'],
        ];

        foreach ($students as $data) {
            Student::create(array_merge($data, ['image' => 'default-student.png']));
        }

        $teachers = [
            [
                'name'          => 'Dr. Mohammed El Idrissi',
                'email'         => 'mohammed.elidrissi@ecole.ma',
                'phone'         => '0661000101',
                'subject'       => 'Mathématiques',
                'qualification' => 'Doctorat en Mathématiques Appliquées — Université Mohammed V, Rabat',
            ],
            [
                'name'          => 'Pr. Fatima Bensouda',
                'email'         => 'fatima.bensouda@ecole.ma',
                'phone'         => '0661000102',
                'subject'       => 'Physique-Chimie',
                'qualification' => 'Doctorat en Physique des Matériaux — Université Cadi Ayyad, Marrakech',
            ],
            [
                'name'          => 'Dr. Hassan Cherkaoui',
                'email'         => 'hassan.cherkaoui@ecole.ma',
                'phone'         => '0661000103',
                'subject'       => 'SVT',
                'qualification' => 'Doctorat en Biologie Cellulaire — Université Ibn Tofail, Kénitra',
            ],
            [
                'name'          => 'Pr. Khadija El Alaoui',
                'email'         => 'khadija.elalaoui@ecole.ma',
                'phone'         => '0661000104',
                'subject'       => 'Français',
                'qualification' => 'Master en Lettres et Civilisation Françaises — Université Hassan II, Casablanca',
            ],
            [
                'name'          => 'Dr. Abdelaziz Tazi',
                'email'         => 'abdelaziz.tazi@ecole.ma',
                'phone'         => '0661000105',
                'subject'       => 'Anglais',
                'qualification' => 'Doctorat en Linguistique Anglaise — Université Sidi Mohamed Ben Abdellah, Fès',
            ],
            [
                'name'          => 'Pr. Saida El Fassi',
                'email'         => 'saida.elfassi@ecole.ma',
                'phone'         => '0661000106',
                'subject'       => 'Arabe',
                'qualification' => 'Doctorat en Langue et Littérature Arabes — Université Quaraouiyine, Fès',
            ],
            [
                'name'          => 'Dr. Driss Berrada',
                'email'         => 'driss.berrada@ecole.ma',
                'phone'         => '0661000107',
                'subject'       => 'Histoire-Géographie',
                'qualification' => 'Doctorat en Histoire Contemporaine — Université Mohammed I, Oujda',
            ],
            [
                'name'          => 'Pr. Naima El Ouazzani',
                'email'         => 'naima.elouazzani@ecole.ma',
                'phone'         => '0661000108',
                'subject'       => 'Informatique',
                'qualification' => 'Ingénieure en Génie Informatique — ENSIAS, Rabat',
            ],
            [
                'name'          => 'Dr. Mustapha Lahlou',
                'email'         => 'mustapha.lahlou@ecole.ma',
                'phone'         => '0661000109',
                'subject'       => 'Philosophie',
                'qualification' => 'Doctorat en Philosophie et Éthique — Université Hassan II, Casablanca',
            ],
            [
                'name'          => 'Pr. Rajae El Khatib',
                'email'         => 'rajae.elkhatib@ecole.ma',
                'phone'         => '0661000110',
                'subject'       => 'Éducation Physique',
                'qualification' => 'Licence en STAPS — Institut Royal de Formation des Cadres, Rabat',
            ],
            [
                'name'          => 'Dr. Abdellah Naciri',
                'email'         => 'abdellah.naciri@ecole.ma',
                'phone'         => '0661000111',
                'subject'       => 'Mathématiques',
                'qualification' => 'Master en Algèbre et Analyse — Université Ibn Zohr, Agadir',
            ],
            [
                'name'          => 'Pr. Latifa El Ghazi',
                'email'         => 'latifa.elghazi@ecole.ma',
                'phone'         => '0661000112',
                'subject'       => 'SVT',
                'qualification' => 'Master en Écologie et Environnement — Université Chouaib Doukkali, El Jadida',
            ],
        ];

        foreach ($teachers as $data) {
            Teacher::create(array_merge($data, ['image' => 'default-teacher.png']));
        }

        $administrators = [
            [
                'name'       => 'M. Hassan El Alaoui',
                'email'      => 'admin@ecole.ma',
                'phone'      => '0522000001',
                'role'       => 'Directeur',
                'department' => 'Direction Générale',
            ],
            [
                'name'       => 'Mme. Fatima Benkirane',
                'email'      => 'secretariat@ecole.ma',
                'phone'      => '0522000002',
                'role'       => 'Secrétaire Général',
                'department' => 'Secrétariat et Administration',
            ],
            [
                'name'       => 'M. Youssef El Mansouri',
                'email'      => 'pedagogie@ecole.ma',
                'phone'      => '0522000003',
                'role'       => 'Conseiller Pédagogique',
                'department' => 'Pédagogie et Vie Scolaire',
            ],
        ];

        foreach ($administrators as $data) {
            Administrator::create(array_merge($data, ['image' => 'default-admin.png']));
        }

        $books = [
            [
                'title'    => 'Analyse Mathématique — Cours et Exercices',
                'author'   => 'Mohammed El Idrissi',
                'isbn'     => '978-9954-0-1001-1',
                'category' => 'Mathématiques',
                'quantity' => 8,
            ],
            [
                'title'    => 'Algèbre Linéaire pour Classes Préparatoires',
                'author'   => 'Ahmed Bensouda',
                'isbn'     => '978-9954-0-1002-2',
                'category' => 'Mathématiques',
                'quantity' => 6,
            ],
            [
                'title'    => 'Physique-Chimie Terminale — Programme Marocain',
                'author'   => 'Rachid Tazi & Nadia Berrada',
                'isbn'     => '978-9954-0-1003-3',
                'category' => 'Physique',
                'quantity' => 10,
            ],
            [
                'title'    => 'Sciences de la Vie et de la Terre — Bac',
                'author'   => 'Latifa El Ghazi',
                'isbn'     => '978-9954-0-1004-4',
                'category' => 'Science',
                'quantity' => 7,
            ],
            [
                'title'    => 'Introduction à l\'Informatique et aux Algorithmes',
                'author'   => 'Naima El Ouazzani',
                'isbn'     => '978-9954-0-1005-5',
                'category' => 'Informatique',
                'quantity' => 12,
            ],
            [
                'title'    => 'Programmation en Python — Du Débutant à l\'Expert',
                'author'   => 'Karim Chraibi',
                'isbn'     => '978-9954-0-1006-6',
                'category' => 'Informatique',
                'quantity' => 9,
            ],
            [
                'title'    => 'Bases de Données Relationnelles — SQL et MySQL',
                'author'   => 'Soufiane Bakkali',
                'isbn'     => '978-9954-0-1007-7',
                'category' => 'Informatique',
                'quantity' => 5,
            ],
            [
                'title'    => 'الأدب العربي في العصر الحديث',
                'author'   => 'عبد الله العروي',
                'isbn'     => '978-9954-0-1008-8',
                'category' => 'Littérature',
                'quantity' => 4,
            ],
            [
                'title'    => 'اللغة العربية — قواعد وتطبيقات',
                'author'   => 'سعيدة الفاسي',
                'isbn'     => '978-9954-0-1009-9',
                'category' => 'Littérature',
                'quantity' => 6,
            ],
            [
                'title'    => 'Grammaire Française Complète — Niveau Avancé',
                'author'   => 'Khadija El Alaoui',
                'isbn'     => '978-9954-0-1010-0',
                'category' => 'Littérature',
                'quantity' => 8,
            ],
            [
                'title'    => 'Le Roman Marocain Francophone — Anthologie',
                'author'   => 'Driss Chraïbi & Tahar Ben Jelloun',
                'isbn'     => '978-9954-0-1011-1',
                'category' => 'Roman',
                'quantity' => 3,
            ],
            [
                'title'    => 'English for Academic Purposes — Advanced',
                'author'   => 'Abdelaziz Tazi',
                'isbn'     => '978-9954-0-1012-2',
                'category' => 'Littérature',
                'quantity' => 7,
            ],
            [
                'title'    => 'تاريخ المغرب من الاستقلال إلى اليوم',
                'author'   => 'عبد الرحيم بنحادة',
                'isbn'     => '978-9954-0-1013-3',
                'category' => 'Histoire',
                'quantity' => 5,
            ],
            [
                'title'    => 'Histoire du Maroc — Des Origines à nos Jours',
                'author'   => 'Driss Berrada',
                'isbn'     => '978-9954-0-1014-4',
                'category' => 'Histoire',
                'quantity' => 6,
            ],
            [
                'title'    => 'Géographie du Maroc — Territoire et Développement',
                'author'   => 'Hassan El Fassi',
                'isbn'     => '978-9954-0-1015-5',
                'category' => 'Histoire',
                'quantity' => 4,
            ],
            [
                'title'    => 'مدخل إلى الفلسفة — مفاهيم وإشكاليات',
                'author'   => 'مصطفى اللحلو',
                'isbn'     => '978-9954-0-1016-6',
                'category' => 'Philosophie',
                'quantity' => 5,
            ],
            [
                'title'    => 'Introduction à la Philosophie Contemporaine',
                'author'   => 'Mustapha Lahlou',
                'isbn'     => '978-9954-0-1017-7',
                'category' => 'Philosophie',
                'quantity' => 4,
            ],
            [
                'title'    => 'Sociologie de l\'Éducation au Maroc',
                'author'   => 'Rachid El Moussaoui',
                'isbn'     => '978-9954-0-1018-8',
                'category' => 'Science',
                'quantity' => 3,
            ],
            [
                'title'    => 'La Boîte à Merveilles',
                'author'   => 'Ahmed Sefrioui',
                'isbn'     => '978-9954-0-1019-9',
                'category' => 'Roman',
                'quantity' => 10,
            ],
            [
                'title'    => 'Le Pain Nu',
                'author'   => 'Mohamed Choukri',
                'isbn'     => '978-9954-0-1020-0',
                'category' => 'Roman',
                'quantity' => 7,
            ],
            [
                'title'    => 'La Nuit Sacrée',
                'author'   => 'Tahar Ben Jelloun',
                'isbn'     => '978-9954-0-1021-1',
                'category' => 'Roman',
                'quantity' => 6,
            ],
            [
                'title'    => 'الخبز الحافي',
                'author'   => 'محمد شكري',
                'isbn'     => '978-9954-0-1022-2',
                'category' => 'Roman',
                'quantity' => 5,
            ],
            [
                'title'    => 'Biographie du Roi Mohammed VI — Réformes et Vision',
                'author'   => 'Omar Azziman',
                'isbn'     => '978-9954-0-1023-3',
                'category' => 'Biographie',
                'quantity' => 4,
            ],
            [
                'title'    => 'Ibn Battuta — Le Voyageur de l\'Islam',
                'author'   => 'Abdelhadi Tazi',
                'isbn'     => '978-9954-0-1024-4',
                'category' => 'Biographie',
                'quantity' => 6,
            ],
            [
                'title'    => 'Dictionnaire Encyclopédique Marocain',
                'author'   => 'Collectif — Éditions Toubkal',
                'isbn'     => '978-9954-0-1025-5',
                'category' => 'Autre',
                'quantity' => 2,
            ],
        ];

        foreach ($books as $data) {
            Book::create(array_merge($data, ['image' => 'default-book.png']));
        }
    }
}
