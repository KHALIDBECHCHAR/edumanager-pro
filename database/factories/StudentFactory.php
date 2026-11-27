<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    // Prénoms marocains authentiques
    private array $firstNames = [
        'Youssef', 'Amine', 'Hamza', 'Mehdi', 'Karim', 'Rachid', 'Tariq', 'Bilal',
        'Soufiane', 'Ilyas', 'Omar', 'Khalid', 'Saad', 'Nabil', 'Hicham', 'Ayoub',
        'Zakaria', 'Mouad', 'Reda', 'Othmane', 'Fatima', 'Amina', 'Khadija', 'Zineb',
        'Meryem', 'Hajar', 'Nadia', 'Sanaa', 'Loubna', 'Imane', 'Salma', 'Houda',
        'Widad', 'Ghita', 'Layla', 'Nour', 'Rim', 'Sara', 'Dounia', 'Yasmine',
        'Chaimae', 'Manal', 'Ikram', 'Asma', 'Hind',
    ];

    // Noms de famille marocains authentiques
    private array $lastNames = [
        'El Idrissi', 'El Amrani', 'Benali', 'Benhaddou', 'El Fassi', 'Cherkaoui',
        'El Alaoui', 'Bensouda', 'Tazi', 'El Mansouri', 'Berrada', 'El Ouazzani',
        'Lahlou', 'El Khatib', 'Benkirane', 'El Harti', 'Ziani', 'El Filali',
        'Bakkali', 'El Moudden', 'Naciri', 'El Ghazi', 'Tahiri', 'El Moussaoui',
        'Benomar', 'El Yazidi', 'Chraibi', 'El Hassani', 'Bouazza', 'El Kadiri',
    ];

    public function definition(): array
    {
        $firstName = $this->faker->randomElement($this->firstNames);
        $lastName  = $this->faker->randomElement($this->lastNames);
        $fullName  = $firstName . ' ' . $lastName;

        $sections = ['Math', 'SVT', 'Physique', 'Informatique', 'Littéraire'];

        return [
            'name'    => $fullName,
            'email'   => strtolower(
                            str_replace([' ', "'"], ['.', ''], iconv('UTF-8', 'ASCII//TRANSLIT', $firstName))
                            . '.'
                            . str_replace([' ', "'"], ['.', ''], iconv('UTF-8', 'ASCII//TRANSLIT', $lastName))
                            . $this->faker->numberBetween(1, 99)
                            . '@ecole.ma'
                         ),
            'phone'   => '06' . $this->faker->numerify('########'),
            'section' => $this->faker->randomElement($sections),
            'image'   => 'default-student.png',
        ];
    }
}
