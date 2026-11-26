<?php

namespace Database\Seeders;

use App\Models\Lgu;
use App\Models\LguSubmission;
use App\Models\SubmissionProgram;
use Illuminate\Database\Seeder;

class SubmissionProgramSeeder extends Seeder
{
    public function run(): void
    {
        // Annual LGU Data Submission
        $annualProgram = SubmissionProgram::create([
            'title' => 'Annual LGU Data Submission 2024',
            'description' => 'Annual submission of local government data including demographic, economic, and social indicators for the year 2024.',
            'submission_instructions' => '1. Download the template from the Google Drive link assigned to your LGU.
2. Fill out all required sheets completely.
3. Ensure data accuracy and completeness.
4. Upload the completed file to your assigned Google Drive folder.
5. Notify the PSA regional office upon submission.',
            'opening_date' => '2024-01-01',
            'deadline' => '2024-03-31',
            'required_documents' => [
                'LGU Profile Sheet',
                'Demographic Data Sheet',
                'Economic Indicators Sheet',
                'Social Services Sheet',
                'Infrastructure Inventory Sheet',
                'Financial Report Sheet',
            ],
            'status' => 'Active',
            'year' => '2024',
            'is_active' => true,
        ]);

        // Monthly Statistical Reports
        $monthlyProgram = SubmissionProgram::create([
            'title' => 'Monthly Statistical Reports 2024',
            'description' => 'Monthly submission of key statistical indicators for monitoring local government performance.',
            'submission_instructions' => '1. Access your assigned Google Forms link.
2. Fill out the monthly report form completely.
3. Submit on or before the 15th of the following month.
4. Keep a copy for your records.',
            'opening_date' => '2024-01-01',
            'deadline' => '2024-12-31',
            'required_documents' => [
                'Monthly Vital Statistics Report',
                'Monthly Economic Activity Report',
                'Monthly Social Services Report',
            ],
            'status' => 'Active',
            'year' => '2024',
            'is_active' => true,
        ]);

        // Quarterly Compliance Reports
        $quarterlyProgram = SubmissionProgram::create([
            'title' => 'Quarterly Compliance Reports 2024',
            'description' => 'Quarterly submission of compliance reports for national government programs and policies.',
            'submission_instructions' => '1. Download the quarterly compliance template from your assigned Google Drive.
2. Complete all sections for the reporting quarter.
3. Include supporting documents as attachments.
4. Submit within 30 days after the end of each quarter.',
            'opening_date' => '2024-01-01',
            'deadline' => '2024-12-31',
            'required_documents' => [
                'Q1 Compliance Report (Jan-Mar)',
                'Q2 Compliance Report (Apr-Jun)',
                'Q3 Compliance Report (Jul-Sep)',
                'Q4 Compliance Report (Oct-Dec)',
                'Supporting Documents per Quarter',
            ],
            'status' => 'Active',
            'year' => '2024',
            'is_active' => true,
        ]);

        // Special Data Collection
        $specialProgram = SubmissionProgram::create([
            'title' => 'Special Data Collection: LGU Disaster Preparedness',
            'description' => 'Special data collection on local government disaster preparedness and response capabilities.',
            'submission_instructions' => '1. Complete the disaster preparedness assessment form.
2. Provide supporting documentation for each capability.
3. Submit through your assigned Google Drive folder.
4. Deadline is extended to allow thorough preparation.',
            'opening_date' => '2024-06-01',
            'deadline' => '2024-09-30',
            'required_documents' => [
                'Disaster Risk Reduction Plan',
                'Early Warning System Documentation',
                'Evacuation Center Inventory',
                'Emergency Response Equipment List',
                'Training and Drill Records',
                'Budget Allocation for DRRM',
            ],
            'status' => 'Active',
            'year' => '2024',
            'is_active' => true,
        ]);

        // Create submissions for all LGUs for each program
        $lgus = Lgu::active()->get();
        $programs = [$annualProgram, $monthlyProgram, $quarterlyProgram, $specialProgram];

        foreach ($lgus as $lgu) {
            foreach ($programs as $program) {
                // Randomly assign statuses for demo purposes
                $statuses = [
                    LguSubmission::STATUS_NOT_SUBMITTED,
                    LguSubmission::STATUS_SUBMITTED,
                    LguSubmission::STATUS_FOR_REVISION,
                    LguSubmission::STATUS_ACCEPTED,
                    LguSubmission::STATUS_OVERDUE,
                ];

                $weights = [30, 25, 15, 20, 10]; // percentages
                $rand = rand(1, 100);
                $cumulative = 0;
                $status = LguSubmission::STATUS_NOT_SUBMITTED;

                foreach ($weights as $i => $weight) {
                    $cumulative += $weight;
                    if ($rand <= $cumulative) {
                        $status = $statuses[$i];
                        break;
                    }
                }

                $submittedDate = null;
                if (in_array($status, [LguSubmission::STATUS_SUBMITTED, LguSubmission::STATUS_FOR_REVISION, LguSubmission::STATUS_ACCEPTED])) {
                    $submittedDate = now()->subDays(rand(1, 60))->toDateString();
                }

                LguSubmission::create([
                    'lgu_id' => $lgu->id,
                    'submission_program_id' => $program->id,
                    'status' => $status,
                    'submitted_date' => $submittedDate,
                    'remarks' => $this->getRemarksForStatus($status),
                    'submitted_documents' => $status !== LguSubmission::STATUS_NOT_SUBMITTED ? ['document_1.pdf', 'document_2.pdf'] : null,
                ]);
            }
        }
    }

    private function getRemarksForStatus(string $status): ?string
    {
        return match ($status) {
            LguSubmission::STATUS_SUBMITTED => 'Submitted on time. Under review.',
            LguSubmission::STATUS_FOR_REVISION => 'Missing required documents. Please resubmit with complete attachments.',
            LguSubmission::STATUS_ACCEPTED => 'All requirements complete and verified. Submission accepted.',
            LguSubmission::STATUS_OVERDUE => 'Past deadline. Immediate submission required.',
            default => null,
        };
    }
}