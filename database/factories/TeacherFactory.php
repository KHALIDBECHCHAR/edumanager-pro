<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TeacherFactory extends Factory
{
    private array $firstNames = [
        'Mohammed', 'Hassan', 'Abdelaziz', 'Driss', 'Mustapha', 'Abdellah',
        'Fatima', 'Khadija', 'Saida', 'Naima', 'Rajae', 'Latifa',
    ];

    private array $lastNames = [
        'El Idrissi', 'Bensouda', 'Cherkaoui', 'El Alaoui', 'Tazi', 'Berrada',
        'El Fassi', 'Lahlou', 'El Khatib', 'Naciri', 'Tahiri', 'El Ghazi',
    ];

    private array $subjects = [
        'Mathématiques',
        'Physique-Chimie',
        'SVT',
        'Français',
        'Anglais',
        'Arabe',
        'Histoire-Géographie',
        'Informatique',
        'Philosophie',
        'Éducation Physique',
    ];

    private array $qualifications = [
        'Doctorat en Mathématiques — Université Mohammed V, Rabat',
        'Master en Physique Appliquée — Université Cadi Ayyad, Marrakech',
        'Licence en Sciences de la Vie — Université Ibn Tofail, Kénitra',
        'Master en Lettres Françaises — Université Hassan II, Casablanca',
        'Master en Linguistique Anglaise — Université Sidi Mohamed Ben Abdellah, Fès',
        'Doctorat en Langue et Littérature Arabes — Université Quaraouiyine',
        'Master en Histoire et Civilisation — Université Ibn Zohr, Agadir',
        'Ingénieur en Informatique — ENSIAS, Rabat',
        'Doctorat en Philosophie — Université Mohammed I, Oujda',
        'Licence en STAPS — Université Hassan I, Settat',
    ];

    public function definition(): array
    {
        $firstName = $this->faker->randomElement($this->firstNames);
        $lastName  = $this->faker->randomElement($this->lastNames);
        $fullName  = $firstName . ' ' . $lastName;
        $subject   = $this->faker->randomElement($this->subjects);

        // Trouver la qualification correspondant à la matière si possible
        $subjectIndex = array_search($subject, $this->subjects);
        $qualification = $this->qualifications[$subjectIndex] ?? $this->faker->randomElement($this->qualifications);

        return [
            'name'          => $fullName,
            'email'         => strtolower(
                                  str_replace([' ', "'"], ['.', ''], iconv('UTF-8', 'ASCII//TRANSLIT', $firstName))
                                  . '.'
                                  . str_replace([' ', "'"], ['.', ''], iconv('UTF-8', 'ASCII//TRANSLIT', $lastName))
                                  . '@ecole.ma'
                               ),
            'phone'         => '06' . $this->faker->numerify('########'),
            'subject'       => $subject,
            'qualification' => $qualification,
            'image'         => 'default-teacher.png',
        ];
    }
}
