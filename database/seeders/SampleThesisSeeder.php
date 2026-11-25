<?php

namespace Database\Seeders;

use App\Enums\ThesisStatus;
use App\Enums\UserRole;
use App\Models\Adviser;
use App\Models\Program;
use App\Models\Thesis;
use App\Models\User;
use Database\Factories\Support\FilipinoNames;
use Faker\Factory as FakerFactory;
use Faker\Generator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Seeds curated, fictional CCSS theses with authors, submitter accounts and
 * placeholder PDFs on the private disk. Advisers come from AdviserSeeder.
 *
 * The theses are fictional but are linked to real advisers, so this seeder is
 * for local and testing databases only.
 */
class SampleThesisSeeder extends Seeder
{
    /**
     * The department whose advisers supervise each program's sample theses.
     *
     * @var array<string, string>
     */
    private const array PROGRAM_DEPARTMENTS = [
        'BSCS' => 'DCS',
        'BSIT' => 'DIT',
        'BSIS' => 'DIT',
        'BSEMC' => 'DEMC',
    ];

    /**
     * Seeded so that every run produces the same names and dates.
     */
    private Generator $faker;

    /** @var array<string, true> */
    private array $usedEmails = [];

    public function run(): void
    {
        $this->faker = FakerFactory::create();
        $this->faker->seed(2026);

        /** @var list<array{title: string, program: string, year: int, status: string, keywords: list<string>, abstract: string, remarks?: string}> $entries */
        $entries = require database_path('seeders/data/sample_theses.php');

        if (Adviser::doesntExist()) {
            $this->call(AdviserSeeder::class);
        }

        $programs = Program::all()->keyBy('code');
        $advisersByDepartment = $this->advisersByDepartment();
        $allAdvisers = $advisersByDepartment->flatten(1);
        $assignedPerDepartment = [];
        $reviewer = User::where('role', UserRole::Admin)->first()
            ?? User::factory()->admin()->create(['name' => 'Sample Admin']);

        User::factory()->faculty()->create(['name' => 'Sample Faculty', 'email' => 'faculty@example.com']);

        foreach ($entries as $entry) {
            $program = $programs->get($entry['program']) ?? $programs->first();
            $department = self::PROGRAM_DEPARTMENTS[$entry['program']] ?? 'all';
            $candidates = $advisersByDepartment->get($department, $allAdvisers);
            $turn = $assignedPerDepartment[$department] = ($assignedPerDepartment[$department] ?? -1) + 1;

            $this->createThesis($entry, $program, $candidates[$turn % $candidates->count()], $reviewer);
        }
    }

    /**
     * Active advisers grouped by department, using the departments listed in AdviserSeeder.
     *
     * @return Collection<string, Collection<int, Adviser>>
     */
    private function advisersByDepartment(): Collection
    {
        $departmentByEmail = collect(AdviserSeeder::ADVISERS)->pluck('department', 'email');

        return Adviser::where('is_active', true)
            ->orderBy('id')
            ->get()
            ->groupBy(fn (Adviser $adviser): string => $departmentByEmail->get($adviser->email, 'other'))
            ->map(fn (Collection $advisers): Collection => $advisers->values());
    }

    /**
     * @param  array{title: string, program: string, year: int, status: string, keywords: list<string>, abstract: string, remarks?: string}  $entry
     */
    private function createThesis(array $entry, Program $program, Adviser $adviser, User $reviewer): void
    {
        $status = ThesisStatus::from($entry['status']);
        $authors = $this->makeAuthors($entry['year']);
        [$submittedAt, $reviewedAt] = $this->submissionDates($entry['year'], $status);

        $submitter = User::factory()->create([
            'name' => Str::replaceMatches('/ [A-Z]\. /', ' ', $authors[0]['name']),
            'email' => $this->uniqueEmail($authors[0]['name']),
            'student_number' => $authors[0]['student_number'],
            'program_id' => $program->id,
        ]);

        $filePath = 'theses/samples/'.Str::slug(Str::limit($entry['title'], 80, '')).'.pdf';

        Storage::disk('local')->put($filePath, $this->placeholderPdf(
            $entry['title'],
            array_column($authors, 'name'),
            $program->name,
            $entry['year'],
        ));

        $thesis = Thesis::forceCreate([
            'title' => $entry['title'],
            'abstract' => trim($entry['abstract']),
            'keywords' => implode(', ', $entry['keywords']),
            'year' => $entry['year'],
            'program_id' => $program->id,
            'adviser_id' => $adviser->id,
            'file_path' => $filePath,
            'submitted_by' => $submitter->id,
            'status' => $status,
            'remarks' => $entry['remarks'] ?? null,
            'reviewed_by' => $reviewedAt ? $reviewer->id : null,
            'reviewed_at' => $reviewedAt,
            'created_at' => $submittedAt,
            'updated_at' => $reviewedAt ?? $submittedAt,
        ]);

        $thesis->authors()->createMany($authors);
    }

    /**
     * Two to five fictional authors with UE-style student numbers (entry year + 7 digits).
     *
     * @return list<array{name: string, student_number: string, order: int}>
     */
    private function makeAuthors(int $thesisYear): array
    {
        $entryYear = $thesisYear - 4;

        return array_map(fn (int $order): array => [
            'name' => FilipinoNames::fullName($this->faker),
            'student_number' => $this->faker->unique()->numerify($entryYear.'#######'),
            'order' => $order,
        ], range(1, $this->faker->numberBetween(2, 5)));
    }

    /**
     * Approved theses are reviewed near the end of their school year; pending
     * and rejected ones are recent so they appear at the top of a review queue.
     *
     * @return array{Carbon, Carbon|null}
     */
    private function submissionDates(int $year, ThesisStatus $status): array
    {
        if ($status === ThesisStatus::Pending) {
            return [now()->subDays($this->faker->numberBetween(1, 14))->startOfMinute(), null];
        }

        if ($status === ThesisStatus::Rejected) {
            $reviewedAt = now()->subDays($this->faker->numberBetween(3, 30))->startOfMinute();

            return [$reviewedAt->copy()->subDays($this->faker->numberBetween(2, 7)), $reviewedAt];
        }

        $reviewedAt = Carbon::create($year, $this->faker->numberBetween(5, 7), $this->faker->numberBetween(1, 28), $this->faker->numberBetween(8, 17));

        return [$reviewedAt->copy()->subDays($this->faker->numberBetween(3, 14)), $reviewedAt];
    }

    private function uniqueEmail(string $name): string
    {
        $base = Str::of($name)->replaceMatches('/\b[A-Z]\.\s*/', '')->ascii()->lower()->slug('.')->toString();
        $email = "{$base}@example.com";

        for ($suffix = 2; isset($this->usedEmails[$email]); $suffix++) {
            $email = "{$base}{$suffix}@example.com";
        }

        $this->usedEmails[$email] = true;

        return $email;
    }

    /**
     * A one-page PDF title page built by hand, so no PDF library is needed.
     *
     * @param  list<string>  $authors
     */
    private function placeholderPdf(string $title, array $authors, string $programName, int $year): string
    {
        $lines = [];
        $y = 680;

        foreach (explode("\n", wordwrap($title, 42)) as $titleLine) {
            $lines[] = ['F2', 18, $y, $titleLine];
            $y -= 24;
        }

        $y -= 24;
        $lines[] = ['F1', 11, $y, 'Authors'];
        $y -= 20;

        foreach ($authors as $author) {
            $lines[] = ['F1', 13, $y, $author];
            $y -= 18;
        }

        $y -= 24;
        $lines[] = ['F1', 13, $y, $programName];
        $lines[] = ['F1', 13, $y - 18, (string) $year];
        $lines[] = ['F3', 14, 140, 'Sample document for testing'];
        $lines[] = ['F1', 9, 122, 'This placeholder was generated by the uArchive sample data seeder and is not a real thesis.'];

        $stream = collect($lines)
            ->map(fn (array $line): string => sprintf('BT /%s %d Tf 72 %d Td (%s) Tj ET', $line[0], $line[1], $line[2], $this->pdfText($line[3])))
            ->implode("\n");

        $font = fn (string $name): string => "<< /Type /Font /Subtype /Type1 /BaseFont /{$name} /Encoding /WinAnsiEncoding >>";

        $objects = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 5 0 R /F2 6 0 R /F3 7 0 R >> >> /Contents 4 0 R >>',
            '<< /Length '.strlen($stream)." >>\nstream\n{$stream}\nendstream",
            $font('Helvetica'),
            $font('Helvetica-Bold'),
            $font('Helvetica-Oblique'),
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [];

        foreach ($objects as $number => $body) {
            $offsets[] = strlen($pdf);
            $pdf .= ($number + 1)." 0 obj\n{$body}\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $pdf .= 'xref'."\n".'0 '.(count($objects) + 1)."\n0000000000 65535 f \n";

        foreach ($offsets as $offset) {
            $pdf .= sprintf("%010d 00000 n \n", $offset);
        }

        return $pdf.'trailer'."\n".'<< /Size '.(count($objects) + 1)." /Root 1 0 R >>\nstartxref\n{$xrefOffset}\n%%EOF\n";
    }

    /**
     * Encode text for a PDF string literal using the WinAnsi (Windows-1252) font encoding.
     */
    private function pdfText(string $text): string
    {
        return strtr(mb_convert_encoding($text, 'Windows-1252', 'UTF-8'), ['\\' => '\\\\', '(' => '\\(', ')' => '\\)']);
    }
}
