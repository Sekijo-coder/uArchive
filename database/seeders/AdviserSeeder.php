<?php

namespace Database\Seeders;

use App\Models\Adviser;
use Illuminate\Database\Seeder;

class AdviserSeeder extends Seeder
{
    /**
     * Available thesis advisers from the CCSS Manual 2021-2022, with their department
     * (DCS: Computer Science, DIT: Information Technology, DEMC: Entertainment and
     * Multimedia Computing).
     *
     * @var list<array{name: string, email: string, department: string}>
     */
    public const array ADVISERS = [
        ['name' => 'Roy B. Callope', 'email' => 'roy.callope@ue.edu.ph', 'department' => 'DCS'],
        ['name' => 'Jovy M. Afable', 'email' => 'jovy.afable@ue.edu.ph', 'department' => 'DIT'],
        ['name' => 'Dr. Rex P. Bringula', 'email' => 'rex.bringula@ue.edu.ph', 'department' => 'DCS'],
        ['name' => 'Dr. Sheila M. Geronimo', 'email' => 'sheila.geronimo@ue.edu.ph', 'department' => 'DCS'],
        ['name' => 'Marc Rodin C. Ligas', 'email' => 'marcrodin.ligas@ue.edu.ph', 'department' => 'DIT'],
        ['name' => 'Melie Jim F. Sarmiento', 'email' => 'meliejim.sarmiento@ue.edu.ph', 'department' => 'DCS'],
        ['name' => 'Edmon L. Torres', 'email' => 'edmon.torres@ue.edu.ph', 'department' => 'DIT'],
        ['name' => 'Mark Anthony D. Uy', 'email' => 'markanthony.uy@ue.edu.ph', 'department' => 'DEMC'],
        ['name' => 'Mary Grace G. Ventura', 'email' => 'marygrace.ventura@ue.edu.ph', 'department' => 'DIT'],
        ['name' => 'John Reynald M. Degamo', 'email' => 'johnreynald.degamo@ue.edu.ph', 'department' => 'DEMC'],
        ['name' => 'James Raphael P. De Ocampo', 'email' => 'jamesraphael.deocampo@ue.edu.ph', 'department' => 'DEMC'],
        ['name' => 'Raphael Adrian D. Inductivo', 'email' => 'raphaeladrian.inductivo@ue.edu.ph', 'department' => 'DEMC'],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (self::ADVISERS as $adviser) {
            Adviser::updateOrCreate(
                ['email' => $adviser['email']],
                ['name' => $adviser['name'], 'is_active' => true],
            );
        }
    }
}
