<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use League\Csv\Bom;
use League\Csv\EscapeFormula;
use League\Csv\Writer;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Database\Eloquent\Builder;
use App\Models\User;
use App\Models\LehrStud;
use App\Enums\UserRole;


class ExportCsvController extends Controller
{
    private const SCHULARTEN = [
        'Grundschule',
        'Mittelschule',
        'Realschule',
        'Gymnasium',
    ];

    private const FEEDBACK = [
        1 => 'ist sehr behutsam.',
        2 => 'ist eher behutsam.',
        3 => 'ist manchmal behutsam, manchmal direkt.',
        4 => 'ist eher direkt.',
        5 => 'ist sehr direkt.',
    ];

    private const ZUTREFFEND = [
        1 => 'Trifft überhaupt nicht zu.',
        2 => 'Trifft eher nicht zu.',
        3 => 'Teils, teils.',
        4 => 'Trifft eher zu.',
        5 => 'Trifft voll und ganz zu.',
    ];

    private const FREIRAUM_LEHR = [
        1 => 'eher Freiraum für eigene Ideen und Entscheidungen möchte.',
        2 => 'teils Freiraum, teils klare Anweisungen von mir möchte.',
        3 => 'eher klare Anweisungen von mir möchte.',
    ];

    private const FREIRAUM_STUD = [
        1 => 'mir eher Freiraum für eigene Ideen und Entscheidungen lässt.',
        2 => 'mir teils Freiraum lässt, teils klare Anweisungen gibt.',
        3 => 'mir eher klare Anweisungen gibt.',
    ];

    private const BERUFSERFAHRUNG = [
        1 => 'maximal einem Jahr.',
        2 => 'mehr als einem Jahr und maximal 3 Jahren.',
        3 => 'mehr als drei Jahren und maximal 10 Jahren.',
        4 => 'mehr als 10 Jahren.',
    ];

    public function registered(Request $request): Response
    {
        [$role, $schulart] = $this->validatedFilters($request, allowRole: true);

        $users = $this->baseUserQuery($role, $schulart)
            ->whereNotNull('email_verified_at')
            ->get();

        return $this->downloadUserExport($users, $role, $schulart, 'registered');
    }

    public function available(Request $request): Response
    {
        [$role, $schulart] = $this->validatedFilters($request, allowRole: true);

        $users = $this->baseUserQuery($role, $schulart)
            ->where('is_evaluable', true)
            ->where('is_available', true)
            ->get();

        return $this->downloadUserExport($users, $role, $schulart, 'available');
    }

    public function matchings(Request $request): Response
    {
        [, $schulart] = $this->validatedFilters($request, allowRole: false);

        $jahrgang = config('app.jahrgang', '');

        $applySchulart = function (Builder $query) use ($schulart): void {
            if ($schulart !== null) {
                $query->where(function (Builder $q) use ($schulart): void {
                    $q->whereHas('lehr', fn (Builder $u) => $u->where('survey_data->schulart', $schulart))
                        ->orWhereHas('stud', fn (Builder $u) => $u->where('survey_data->schulart', $schulart));
                });
            }
        };

        $acceptedMatchings = LehrStud::with(['lehr', 'stud'])
            ->tap($applySchulart)
            ->where('is_accepted_lehr', true)
            ->where('is_accepted_stud', true)
            ->get();

        $notifiedMatchings = LehrStud::with(['lehr', 'stud'])
            ->tap($applySchulart)
            ->where('is_notified', true)
            ->where(function (Builder $query): void {
                $query->where(function (Builder $q): void {
                    $q->whereNull('is_accepted_lehr')->where('is_accepted_stud', true);
                })->orWhere(function (Builder $q): void {
                    $q->where('is_accepted_lehr', true)->whereNull('is_accepted_stud');
                })->orWhere(function (Builder $q): void {
                    $q->whereNull('is_accepted_lehr')->whereNull('is_accepted_stud');
                });
            })
            ->get();

        $declinedMatchings = LehrStud::with(['lehr', 'stud'])
            ->tap($applySchulart)
            ->where(function (Builder $query): void {
                $query->where('is_accepted_lehr', false)
                    ->orWhere('is_accepted_stud', false);
            })
            ->get();

        $csv = $this->createCsvWriter();

        $csv->insertOne(['Liste aller Matchings nach Status paarweise aufgelistet. (L): Spalte nur für Lehrkräfte, (S): Spalte nur für Studenten']);
        $csv->insertOne([]);
        $csv->insertOne($this->matchingHeaders($jahrgang));

        $sections = [
            'Zustande gekommene Matchings' => [
                'status' => 'zustande gekommen',
                'items' => $acceptedMatchings,
            ],
            'Unentschiedene Matchings' => [
                'status' => 'unentschieden',
                'items' => $notifiedMatchings,
            ],
            'Abgelehnte Matchings' => [
                'status' => 'abgelehnt',
                'items' => $declinedMatchings,
            ],
        ];

        foreach ($sections as $heading => $section) {
            $csv->insertOne([]);
            $csv->insertOne([$heading]);

            foreach ($section['items'] as $matching) {
                foreach (['lehr', 'stud'] as $relation) {
                    $user = $matching->{$relation};
                    if (! $user) {
                        continue;
                    }

                    $csv->insertOne($this->mapMatchingUserRow($matching, $user, $section['status']));
                }
            }
        }

        $suffix = $schulart ? '_' . str($schulart)->slug() : '_alle';
        $filename = "matchings{$suffix}.csv";

        return response($csv->toString(), 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    private function matchingHeaders(string $jahrgang): array
    {
        return [
            'Matchingnummer',
            'Rolle',
            'Anrede',
            'Nachname',
            'Vorname',
            'E-Mail-Adresse',
            'Telefonnummer',
            'Wunschtandem',
            'Schulart',
            'Nur Realschule und Gymnasium: Fächer',
            'Matchingstatus',

            '(L) Landkreis der Schule',
            '(L) Name der Schule',
            '(L) Straße',
            '(L) Hausnummer',
            '(L) Postleitzahl',
            '(L) Ort',
            '(L) Zustimmung der Schulleitung',
            '(L) Vor- und Nachname der Schulleitung',
            '(L) E-Mail-Adresse der Schulleitung',
            '(L) Registrierungscode:',
            '(L) Ihre Berufserfahrung: Ich bin Lehrer*in seit',

            '(S) Wunschorte',
            '(S) Pflichtpraktika',
            "(S) Ich befinde mich im Wintersemester {$jahrgang} in meinen für das Matching gewählten Fächern mindestens in folgendem Fachsemester:",
            '(S) Nur Realschule und Gymnasium: Ehemalige Schule',
            '(S) Nur Realschule und Gymnasium: Ehemaliger Schulort',
            '(S) Nur Grundschule: Studieren Sie das Didaktikfach ev./kath. Religionslehre?',
            '(S) Ich kann die Lehr:werkstatt in folgenden Landkreisen ableisten (Mehrfachauswahl möglich)',
            '(S) Bitte geben Sie an, welche Verkehrsmittel Ihnen zur Verfügung stehen (Mehrfachauswahl möglich)',
            '(S) Welche(s) der folgenden Praktika haben Sie im Rahmen Ihres Lehramtsstudiums bereits absolviert?',

            'Bereits teilgenommen',
            'Bestätigung: Verbindliche Teilnahmebedingungen',
            'Bestätigung: Datenschutzhinweise und datenschutzrechtliche Einwilligungserklärung',
            'Bestätigung: Teilnahmebedingungen',
            'Das Feedback, das ich meinem Lehr:werker bzw. meiner Lehr:werkerin gebe / Das Feedback, das mir mein*e Lehr:mentor*in gibt, sollte,',
            'Ich wünsche mir von meinem Lehr:werker bzw. meiner Lehr:werkerin kritische Rückmeldungen zu meinem Unterricht / Beim Feedback, das ich meinem Lehr:mentor bzw. meiner Lehr:mentorin gebe, sage ich ganz direkt, was ich von seinem bzw. ihrem Unterricht halte',
            'Mein*e Lehr:werker*in soll langsam ins selbstständige Unterrichten hineinwachsen und nicht von Anfang an Teile des Unterrichts übernehmen / Ich möchte langsam ins selbstständige Unterrichten hineinwachsen und nicht von Anfang an Teile des Unterrichts übernehmen',
            'Situationen, in denen ich improvisieren muss, versuche ich durch intensive Planung strikt zu vermeiden',
            'Ich wünsche mir eine*n Lehr:werker*in, die bzw. der / Ich wünsche mir eine*n Lehr:mentor*in, die bzw. der',
            'Ich möchte lieber meine Erfahrungen an den bzw. die Lehr:werker*in weitergeben als gemeinsam mit ihm bzw. ihr Neues auszuprobieren / Ein großer Erfahrungsschatz ist mir bei meinem Lehr:mentor bzw. meiner Lehr:mentorin wichtiger als die Neigung, Neues auszuprobieren',
            'Ich wünsche mir eine*n Lehr:werker*in, die bzw. der sich das Unterrichten in schwierigen bzw. höheren Klassen zutraut / Ich traue mir zu, mit meinem Lehr:mentor bzw. meiner Lehr:mentorin in „schwierigen“ oder höheren Klassen zu unterrichten.',
            'Wodurch sind Sie auf das Projekt aufmerksam geworden? (Mehrfachauswahl möglich)',
            'Ich freue mich im Rahmen der Lehr:werkstatt besonders auf (Mehrfachauswahl möglich)',
            'Haben Sie sonstige Anmerkungen zu Ihrer Bewerbung?',
        ];
    }

    private function mapMatchingUserRow(LehrStud $matching, User $user, string $status): array
    {
        $survey = $user->getSurveyDataArray();
        $isLehr = $user->role === UserRole::Lehr || $user->role === 'Lehr';

        $faecher = is_array($survey['faecher'] ?? null)
            ? implode(', ', $survey['faecher'])
            : ($survey['faecher'] ?? '');

        $landkreise = is_array($survey['landkreise'] ?? null)
            ? implode(', ', $survey['landkreise'])
            : ($survey['landkreise'] ?? '');

        $aufmerksam = is_array($survey['aufmerksam_geworden'] ?? null)
            ? implode(', ', $survey['aufmerksam_geworden'])
            : ($survey['aufmerksam_geworden'] ?? '');

        $freueAuf = is_array($survey['freue_auf'] ?? null)
            ? implode(', ', $survey['freue_auf'])
            : ($survey['freue_auf'] ?? '');

        return [
            $matching->id,
            $user->role instanceof UserRole ? $user->role->value : (string) $user->role,
            $survey['anrede'] ?? '',
            $user->nachname ?? '',
            $user->vorname ?? '',
            $user->email ?? '',
            $survey['telefonnummer'] ?? '',
            $survey['wunschtandem'] ?? '',
            $survey['schulart'] ?? '',
            $faecher,
            $status,

            $isLehr ? ($survey['landkreis'] ?? '') : '',
            $isLehr ? ($survey['schulname'] ?? '') : '',
            $isLehr ? ($survey['strasse'] ?? '') : '',
            $isLehr ? ($survey['hausnummer'] ?? '') : '',
            $isLehr ? ($survey['postleitzahl'] ?? '') : '',
            $isLehr ? ($survey['ort'] ?? '') : '',
            $isLehr ? ($survey['zustimmung_schul'] ?? '') : '',
            $isLehr ? ($survey['name_schul'] ?? '') : '',
            $isLehr ? ($survey['email_schul'] ?? '') : '',
            $isLehr ? ($survey['registrierungscode'] ?? '') : '',
            $isLehr ? (self::BERUFSERFAHRUNG[$survey['berufserfahrung'] ?? null] ?? '') : '',

            ! $isLehr ? ($survey['wunschorte'] ?? '') : '',
            ! $isLehr ? ($survey['pflichtpraktika'] ?? '') : '',
            ! $isLehr ? ($survey['fachsemester'] ?? '') : '',
            ! $isLehr ? ($survey['ehem_schulname'] ?? '') : '',
            ! $isLehr ? ($survey['ehem_schulort'] ?? '') : '',
            ! $isLehr ? ($survey['religionslehre'] ?? '') : '',
            ! $isLehr ? $landkreise : '',
            ! $isLehr ? ($survey['verkehrsmittel'] ?? '') : '',
            ! $isLehr ? ($survey['praktika'] ?? '') : '',

            $survey['bereits_teilgenommen'] ?? '',
            $user->nutzungsbedingungen ?? '',
            $user->datenschutz ?? '',
            $survey['teilnahmebedingungen'] ?? '',
            self::FEEDBACK[$survey['feedback_an'] ?? null] ?? '',
            self::FEEDBACK[$survey['feedback_von'] ?? null] ?? '',
            self::ZUTREFFEND[$survey['eigenstaendigkeit'] ?? null] ?? '',
            self::ZUTREFFEND[$survey['improvisation'] ?? null] ?? '',
            $isLehr
                ? (self::FREIRAUM_LEHR[$survey['freiraum'] ?? null] ?? '')
                : (self::FREIRAUM_STUD[$survey['freiraum'] ?? null] ?? ''),
            self::ZUTREFFEND[$survey['innovationsoffenheit'] ?? null] ?? '',
            self::ZUTREFFEND[$survey['belastbarkeit'] ?? null] ?? '',
            $aufmerksam,
            $freueAuf,
            $survey['anmerkungen'] ?? '',
        ];
    }

    private function validatedFilters(Request $request, bool $allowRole): array
    {
        $rules = [
            'schulart' => ['nullable', 'string', Rule::in(self::SCHULARTEN)],
        ];

        if ($allowRole) {
            $rules['role'] = ['nullable', 'string', Rule::in([UserRole::Lehr->value, UserRole::Stud->value])];
        }

        $validated = $request->validate($rules);

        $role = $allowRole && ! empty($validated['role'])
            ? UserRole::from($validated['role'])
            : null;

        $schulart = $validated['schulart'] ?? null;

        return [$role, $schulart];
    }

    private function baseUserQuery(?UserRole $role, ?string $schulart): Builder
    {
        $query = User::query()->orderBy('nachname', 'asc');

        if ($role !== null) {
            $query->where('role', $role);
        } else {
            $query->whereIn('role', [UserRole::Lehr, UserRole::Stud]);
        }

        if ($schulart !== null) {
            $query->where('survey_data->schulart', $schulart);
        }

        return $query;
    }

    private function downloadUserExport(Collection $users, ?UserRole $role, ?string $schulart, string $mode): Response
    {
        $csv = $this->createCsvWriter();

        $isStudOnly = $role === UserRole::Stud;

        if ($isStudOnly) {
            $csv->insertOne($this->studHeaders());
            foreach ($users as $user) {
                $csv->insertOne($this->mapStudRow($user));
            }
        } else {
            // Für Lehr oder wenn keine Rolle gewählt ist (bzw. gemischter Export)
            $csv->insertOne($this->lehrHeaders());
            foreach ($users as $user) {
                $csv->insertOne($this->mapLehrRow($user));
            }
        }

        $rolePart = $role?->value ?? 'alle';
        $schulartPart = $schulart ? str($schulart)->slug() : 'alle';
        $filename = "{$mode}_{$rolePart}_{$schulartPart}.csv";

        return response($csv->toString(), 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    private function createCsvWriter(): Writer
    {
        $csv = Writer::createFromString();
        $csv->setDelimiter(';');
        $csv->setOutputBOM(Bom::Utf8); // Ensure non-ASCII characters (e.g., ä, ö, ü, ß) render properly
        $csv->addFormatter(new EscapeFormula()); // prevent CSV injection

        return $csv;
    }

    private function lehrHeaders(): array
    {
        return [
            'Anrede',
            'Nachname',
            'Vorname',
            'E-Mail-Adresse',
            'Telefonnummer',
            'Bewerbungsformular ausgefüllt und Teilnahme erwünscht',
            'Wunschtandem',
            'Schulart',
            'Nur Realschule und Gymnasium: Fächer',
            'Landkreis der Schule',
            'Name der Schule',
            'Straße',
            'Hausnummer',
            'Postleitzahl',
            'Ort',
            'Zustimmung der Schulleitung',
            'Vor- und Nachname der Schulleitung',
            'E-Mail-Adresse der Schulleitung',
            'Bereits teilgenommen',
            'Registrierungscode:',
            'Bestätigung: Verbindliche Teilnahmebedingungen',
            'Bestätigung: Datenschutzhinweise und datenschutzrechtliche Einwilligungserklärung',
            'Bestätigung: Teilnahmebedingungen',
            'Das Feedback, das ich meinem Lehr:werker bzw. meiner Lehr:werkerin gebe,',
            'Ich wünsche mir von meinem Lehr:werker bzw. meiner Lehr:werkerin kritische Rückmeldungen zu meinem Unterricht',
            "Mein*e Lehr:werker*in soll langsam ins selbstständige Unterrichten hineinwachsen und nicht von Anfang an Teile des Unterrichts übernehmen",
            'Situationen, in denen ich improvisieren muss, versuche ich durch intensive Planung strikt zu vermeiden',
            'Ich wünsche mir eine*n Lehr:werker*in, die bzw. der',
            'Ich möchte lieber meine Erfahrungen an den bzw. die Lehr:werker*in weitergeben als gemeinsam mit ihm bzw. ihr Neues auszuprobieren',
            'Ich wünsche mir eine*n Lehr:werker*in, die bzw. der sich das Unterrichten in schwierigen bzw. höheren Klassen zutraut',
            'Ihre Berufserfahrung: Ich bin Lehrer*in seit',
            'Wodurch sind Sie auf das Projekt aufmerksam geworden? (Mehrfachauswahl möglich)',
            'Ich freue mich im Rahmen der Lehr:werkstatt besonders auf (Mehrfachauswahl möglich)',
            'Haben Sie sonstige Anmerkungen zu Ihrer Bewerbung?',
        ];
    }

    private function mapLehrRow(User $user): array
    {
        $survey = $user->getSurveyDataArray();

        return [
            $survey['anrede'] ?? '',
            $user->nachname ?? '',
            $user->vorname ?? '',
            $user->email ?? '',
            $survey['telefonnummer'] ?? '',
            $user->is_evaluable ? 'Ja' : 'Nein',
            $survey['wunschtandem'] ?? '',
            $survey['schulart'] ?? '',
            is_array($survey['faecher'] ?? null) ? implode(', ', $survey['faecher']) : ($survey['faecher'] ?? ''),
            $survey['landkreis'] ?? '',
            $survey['schulname'] ?? '',
            $survey['strasse'] ?? '',
            $survey['hausnummer'] ?? '',
            $survey['postleitzahl'] ?? '',
            $survey['ort'] ?? '',
            $survey['zustimmung_schul'] ?? '',
            $survey['name_schul'] ?? '',
            $survey['email_schul'] ?? '',
            $survey['bereits_teilgenommen'] ?? '',
            $survey['registrierungscode'] ?? '',
            $user->nutzungsbedingungen ?? '',
            $user->datenschutz ?? '',
            $survey['teilnahmebedingungen'] ?? '',
            self::FEEDBACK[$survey['feedback_an'] ?? null] ?? '',
            self::FEEDBACK[$survey['feedback_von'] ?? null] ?? '',
            self::ZUTREFFEND[$survey['eigenstaendigkeit'] ?? null] ?? '',
            self::ZUTREFFEND[$survey['improvisation'] ?? null] ?? '',
            self::FREIRAUM_LEHR[$survey['freiraum'] ?? null] ?? '',
            self::ZUTREFFEND[$survey['innovationsoffenheit'] ?? null] ?? '',
            self::ZUTREFFEND[$survey['belastbarkeit'] ?? null] ?? '',
            self::BERUFSERFAHRUNG[$survey['berufserfahrung'] ?? null] ?? '',
            is_array($survey['aufmerksam_geworden'] ?? null) ? implode(', ', $survey['aufmerksam_geworden']) : ($survey['aufmerksam_geworden'] ?? ''),
            is_array($survey['freue_auf'] ?? null) ? implode(', ', $survey['freue_auf']) : ($survey['freue_auf'] ?? ''),
            $survey['anmerkungen'] ?? '',
        ];
    }

    private function studHeaders(): array
    {
        $jahrgang = config('app.jahrgang', '');

        return [
            'Anrede',
            'Nachname',
            'Vorname',
            'Universitäre E-Mail-Adresse',
            'Telefonnummer',
            'Bewerbungsformular ausgefüllt und Teilnahme erwünscht',
            'Optional: Name des Wunschtandempartners bzw. der Wunschtandempartnerin',
            'Optional: Wunschort/e',
            'Pflichtpraktika',
            'Schulart',
            "Ich befinde mich im Wintersemester {$jahrgang} in meinen für das Matching gewählten Fächern mindestens in folgendem Fachsemester:",
            'Nur Realschule und Gymnasium: Fächer',
            'Nur Realschule und Gymnasium: Ehemalige Schule',
            'Nur Realschule und Gymnasium: Ehemaliger Schulort',
            'Nur Grundschule: Studieren Sie das Didaktikfach ev./kath. Religionslehre?',
            'Ich kann die Lehr:werkstatt in folgenden Landkreisen ableisten (Mehrfachauswahl möglich)',
            'Bitte geben Sie an, welche Verkehrsmittel Ihnen zur Verfügung stehen (Mehrfachauswahl möglich)',
            'Bereits teilgenommen',
            'Bestätigung: Verbindliche Teilnahmebedingungen',
            'Bestätigung: Datenschutzhinweise und datenschutzrechtliche Einwilligungserklärung',
            'Bestätigung: Teilnahmebedingungen',
            'Das Feedback, das mir mein*e Lehr:mentor*in gibt, sollte',
            'Beim Feedback, das ich meinem Lehr:mentor bzw. meiner Lehr:mentorin gebe, sage ich ganz direkt, was ich von seinem bzw. ihrem Unterricht halte',
            'Ich möchte langsam ins selbstständige Unterrichten hineinwachsen und nicht von Anfang an Teile des Unterrichts übernehmen',
            'Situationen, in denen ich improvisieren muss, versuche ich durch intensive Planung strikt zu vermeiden',
            'Ich wünsche mir eine*n Lehr:mentor*in, die bzw. der',
            'Ein großer Erfahrungsschatz ist mir bei meinem Lehr:mentor bzw. meiner Lehr:mentorin wichtiger als die Neigung, Neues auszuprobieren',
            'Ich traue mir zu, mit meinem Lehr:mentor bzw. meiner Lehr:mentorin in „schwierigen“ oder höheren Klassen zu unterrichten.',
            'Welche(s) der folgenden Praktika haben Sie im Rahmen Ihres Lehramtsstudiums bereits absolviert?',
            'Wodurch sind Sie auf das Projekt aufmerksam geworden? (Mehrfachauswahl möglich)',
            'Ich freue mich im Rahmen der Lehr:werkstatt besonders auf, (Mehrfachauswahl möglich)',
            'Haben Sie sonstige Anmerkungen zu Ihrer Bewerbung?',
        ];
    }

    private function mapStudRow(User $user): array
    {
        $survey = $user->getSurveyDataArray();

        return [
            $survey['anrede'] ?? '',
            $user->nachname ?? '',
            $user->vorname ?? '',
            $user->email ?? '',
            $survey['telefonnummer'] ?? '',
            $user->is_evaluable ? 'Ja' : 'Nein',
            $survey['wunschtandem'] ?? '',
            $survey['wunschorte'] ?? '',
            $survey['pflichtpraktika'] ?? '',
            $survey['schulart'] ?? '',
            $survey['fachsemester'] ?? '',
            is_array($survey['faecher'] ?? null) ? implode(', ', $survey['faecher']) : ($survey['faecher'] ?? ''),
            $survey['ehem_schulname'] ?? '',
            $survey['ehem_schulort'] ?? '',
            $survey['religionslehre'] ?? '',
            is_array($survey['landkreise'] ?? null) ? implode(', ', $survey['landkreise']) : ($survey['landkreise'] ?? ''),
            is_array($survey['verkehrsmittel'] ?? null) ? implode(', ', $survey['verkehrsmittel']) : ($survey['verkehrsmittel'] ?? ''),
            $survey['bereits_teilgenommen'] ?? '',
            $user->nutzungsbedingungen ?? '',
            $user->datenschutz ?? '',
            $survey['teilnahmebedingungen'] ?? '',
            self::FEEDBACK[$survey['feedback_an'] ?? null] ?? '',
            self::FEEDBACK[$survey['feedback_von'] ?? null] ?? '',
            self::ZUTREFFEND[$survey['eigenstaendigkeit'] ?? null] ?? '',
            self::ZUTREFFEND[$survey['improvisation'] ?? null] ?? '',
            self::FREIRAUM_STUD[$survey['freiraum'] ?? null] ?? '',
            self::ZUTREFFEND[$survey['innovationsoffenheit'] ?? null] ?? '',
            self::ZUTREFFEND[$survey['belastbarkeit'] ?? null] ?? '',
            $survey['praktika'] ?? '',
            is_array($survey['aufmerksam_geworden'] ?? null) ? implode(', ', $survey['aufmerksam_geworden']) : ($survey['aufmerksam_geworden'] ?? ''),
            is_array($survey['freue_auf'] ?? null) ? implode(', ', $survey['freue_auf']) : ($survey['freue_auf'] ?? ''),
            $survey['anmerkungen'] ?? '',
        ];
    }
}
