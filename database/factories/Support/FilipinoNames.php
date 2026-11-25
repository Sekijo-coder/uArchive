<?php

namespace Database\Factories\Support;

use Faker\Generator;

/**
 * Fictional Filipino names for factories and sample data.
 *
 * Faker's en_PH locale only provides addresses and phone numbers, so names
 * are combined from these curated lists instead.
 */
class FilipinoNames
{
    /** @var list<string> */
    public const array FIRST_NAMES = [
        'Aaron', 'Adrian', 'Aileen', 'Alyssa', 'Andrea', 'Angelica', 'Angelo', 'Bianca', 'Camille', 'Carlo',
        'Christian', 'Clarisse', 'Danica', 'Daniel', 'Denise', 'Earl', 'Erika', 'Francis', 'Gabriel', 'Hannah',
        'Ian', 'Isabel', 'Jasmine', 'Jericho', 'Jerome', 'Jhon Carlo', 'Joanna', 'John Paul', 'Jose Miguel', 'Joshua',
        'Justine', 'Kathleen', 'Kenneth', 'Kristine', 'Lance', 'Lorraine', 'Ma. Kristina', 'Marco', 'Maria Angela', 'Maria Isabel',
        'Mark Anthony', 'Mikaela', 'Nathaniel', 'Nicole', 'Paolo', 'Patricia', 'Princess', 'Rafael', 'Raymond', 'Rhea',
        'Rochelle', 'Samantha', 'Sofia', 'Trisha', 'Vincent', 'Ysabel', 'Zyrene', 'Renz', 'Jillian', 'Czarina',
    ];

    /** @var list<string> */
    public const array LAST_NAMES = [
        'Abad', 'Agustin', 'Aguilar', 'Bautista', 'Cabrera', 'Castillo', 'Castro', 'Cruz', 'De Guzman', 'Dela Cruz',
        'Del Rosario', 'Dimaculangan', 'Dizon', 'Domingo', 'Evangelista', 'Fernandez', 'Flores', 'Galang', 'Garcia', 'Gonzales',
        'Gutierrez', 'Ilagan', 'Javier', 'Lacson', 'Lim', 'Lualhati', 'Macaraeg', 'Magbanua', 'Manalo', 'Mangubat',
        'Marquez', 'Mendoza', 'Mercado', 'Morales', 'Natividad', 'Navarro', 'Ocampo', 'Pascual', 'Peñaflor', 'Quiambao',
        'Ramos', 'Reyes', 'Rivera', 'Salazar', 'Samonte', 'Santiago', 'Santos', 'Sarmiento', 'Soriano', 'Tan',
        'Tolentino', 'Torres', 'Umali', 'Valdez', 'Velasco', 'Villanueva', 'Yap', 'Zamora', 'Batungbakal', 'Sy',
    ];

    /** @var list<string> */
    public const array FACULTY_TITLES = ['Prof.', 'Dr.', 'Engr.'];

    public static function firstName(Generator $faker): string
    {
        return $faker->randomElement(self::FIRST_NAMES);
    }

    public static function lastName(Generator $faker): string
    {
        return $faker->randomElement(self::LAST_NAMES);
    }

    /**
     * A full name such as "Kristine M. Bautista", or "Kristine Bautista" without the middle initial.
     */
    public static function fullName(Generator $faker, bool $withMiddleInitial = true): string
    {
        $middleInitial = $withMiddleInitial ? ' '.strtoupper($faker->randomLetter()).'.' : '';

        return self::firstName($faker).$middleInitial.' '.self::lastName($faker);
    }

    /**
     * A faculty name with an academic or professional title, such as "Engr. Paolo R. Mendoza".
     */
    public static function facultyName(Generator $faker): string
    {
        return $faker->randomElement(self::FACULTY_TITLES).' '.self::fullName($faker);
    }
}
