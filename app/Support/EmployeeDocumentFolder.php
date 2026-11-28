<?php

namespace App\Support;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class EmployeeDocumentFolder
{
    public const CATEGORIES = [
        1 => 'APPOINTMENT PAPERS & EMPLOYMENT CONTRACT',
        2 => 'JOB DESCRIPTION (SIGNED BY EMPLOYEE & EMPLOYER)',
        3 => 'NOTICE OF REGULARIZATION / PROMOTION / TRANSFER',
        4 => 'APPLICATION LETTER',
        5 => 'PERSONAL DATA SHEET / CURRICULUM VITAE',
        6 => 'TRANSCRIPT OF RECORDS',
        7 => "DIPLOMA(S)-BACCALAUREATE, MASTER'S, DOCTORATE",
        8 => 'PRC LICENSE / BOARD RATING (IF APPLICABLE)',
        9 => 'CERTIFICATES OF ELIGIBILITY (IF APPLICABLE)',
        10 => 'SPECIAL TRAININGS, SEMINARS & WORKSHOPS',
        11 => 'MEMBERSHIPIAFFILIATION',
        12 => 'FACULTY EVALUATION RESULTS',
        13 => 'CLASS OBSERVATION REPORTS (FOR TEACHING PERSONNEL)',
        14 => 'RANKING TOOL EVALUATION',
        15 => 'SUBJECT LOADS (PER SEMESTER, FOR FACULTY)',
        16 => 'SALARY RATE & ADJUSTMENT HISTORY',
        17 => "ID'S/FORMS (ATM NUMBERS, TIN, PHILHEALTH, PAG-IBIG)",
        18 => 'PSA BIRTH CERTIFICATE (COPY)',
        19 => 'PSA MARRIAGE CERTIFICATE (IF APPLICABLE)',
        20 => 'LEAVE RECORDS & APPROVALS', 21 => 'MEMOS / NOTICES (IF ANY)',
        22 => 'EXPLANATION LETTERS', 23 => 'CASES', 24 => 'LETTERS',
        25 => 'RESIGNATION LETTER / RETIREMENT PAPERS', 26 => 'CLEARANCE FORM',
        27 => 'EXIT INTERVIEW FORM', 28 => 'COE & SERVICE RECORDS (UPDATED)',
        29 => 'FINAL PAY & BENEFITS COMPUTATION', 30 => 'QUIT CLAIM RELEASE', 31 => 'OTHERS',
    ];

    private const ARCHIVE_REQUIREMENTS = [
        4 => ['Cover Letter'],
        5 => ['Resume/CV', 'Personal Data Sheet (PDS)'],
        6 => ['Transcript Of Records'],
        7 => ['Diploma'],
        8 => ['PRC License/Board Rating'],
        9 => ['Certificate Of Eligibility / Certificate of Passing'],
        10 => ['Certifications & Supporting Document'],
        11 => ['Membership/Affiliation'],
    ];

    public static function uploadedRequirementKeys(iterable $documents): Collection
    {
        $archiveLabels = [];
        foreach (self::ARCHIVE_REQUIREMENTS as $category => $requirements) {
            $archiveLabels[self::requirementKey(self::CATEGORIES[$category])] = array_map(self::requirementKey(...), $requirements);
        }

        return collect($documents)->flatMap(function ($document) use ($archiveLabels) {
            $type = trim((string) $document->type);
            if (str_starts_with($type, '__')) {
                return [];
            }

            $filename = preg_replace('/\.(pdf|docx?|png|jpe?g)$/i', '', (string) $document->filename);
            $typeKey = self::requirementKey($type);
            return [$typeKey, self::requirementKey($filename), ...($archiveLabels[$typeKey] ?? [])];
        })->filter()->unique()->values();
    }

    public static function missingRequirements(iterable $requirements, Collection $uploadedKeys): Collection
    {
        return collect($requirements)->reject(fn ($requirement) => $uploadedKeys->contains(self::requirementKey($requirement)))->values();
    }

    private static function requirementKey(string $label): string
    {
        $key = Str::slug(str_replace('&', ' and ', $label));
        $key = preg_replace('/-if-applicable$/', '', $key);

        return $key === 'personal-data-sheet-pds' ? 'personal-data-sheet' : $key;
    }

    public static function nameKey(string $name): string
    {
        $words = preg_split('/[^a-z0-9]+/', strtolower(Str::ascii($name)), -1, PREG_SPLIT_NO_EMPTY);
        sort($words);
        return implode(' ', $words);
    }

    public static function candidateKeys(string $label): array
    {
        // Archive folders append job details after the name, e.g. "Cayago, Charmie B.- BEC office staff".
        $name = preg_split('/(?:\.\s*-\s*|\s+-\s*)/u', $label, 2)[0];
        return array_unique([self::nameKey($label), self::nameKey($name)]);
    }

    public static function employeeKeys(string $first, ?string $middle, string $last): array
    {
        $initial = mb_substr(trim((string) $middle), 0, 1);
        return array_unique(array_map([self::class, 'nameKey'], [
            "$first $last", "$first $middle $last", "$first $initial $last",
        ]));
    }

    public static function suggestedEmployees(array $candidates, iterable $employees): array
    {
        $keys = array_unique(array_merge([], ...array_map([self::class, 'candidateKeys'], $candidates)));
        $suggestions = [];
        foreach ($employees as $employee) {
            $distance = PHP_INT_MAX;
            foreach (self::employeeKeys($employee->first_name, $employee->middle_name, $employee->last_name) as $employeeKey) {
                foreach ($keys as $key) {
                    if (abs(strlen($key) - strlen($employeeKey)) <= 2) {
                        $distance = min($distance, levenshtein($key, $employeeKey));
                    }
                }
            }
            if ($distance <= 2) {
                $suggestions[] = ['name' => trim($employee->first_name.' '.$employee->middle_name.' '.$employee->last_name), 'distance' => $distance];
            }
        }
        usort($suggestions, fn ($a, $b) => $a['distance'] <=> $b['distance']);
        return array_column(array_slice($suggestions, 0, 3), 'name');
    }

    public static function parse(string $path): ?array
    {
        $parts = explode('/', str_replace('\\', '/', $path));
        if (count($parts) < 4 || in_array('..', $parts, true) || in_array('', $parts, true)) return null;
        $year = $semester = $category = null;
        foreach (array_slice($parts, 0, -1) as $part) {
            if (preg_match('/\b(20\d{2})\s*[-–]\s*(20\d{2})\b/u', $part, $match) && (int) $match[2] === (int) $match[1] + 1) {
                $year = $match[1].'-'.$match[2];
            }
            if (preg_match('/^(?:1st|first|1)\s*(?:semester|sem)\b/i', $part)) $semester = '1st Semester';
            if (preg_match('/^(?:2nd|second|2)\s*(?:semester|sem)\b/i', $part)) $semester = '2nd Semester';
            if (preg_match('/^(\d{1,2})[\s.\-_)]+(.+)$/', $part, $match)) {
                $number = (int) $match[1];
                if (isset(self::CATEGORIES[$number]) && self::nameKey($match[2]) === self::nameKey(self::CATEGORIES[$number])) $category = $number;
            }
        }
        if (!$year || !$semester || !$category) return null;
        return ['year' => $year, 'semester' => $semester, 'category' => $category,
            'candidates' => [...array_slice($parts, 0, -1), pathinfo(end($parts), PATHINFO_FILENAME)]];
    }
}
