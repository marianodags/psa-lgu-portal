<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\ProjectRequirement;
use App\Models\ReferenceYear;
use App\Models\Lgu;
use App\Models\Submission;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        // Create Projects
        $ppa = Project::create([
            'code' => 'PPA',
            'name' => 'Provincial Product Accounts',
            'description' => 'Provincial Product Accounts (PPA) data collection for Zamboanga del Norte LGUs.',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $plds = Project::create([
            'code' => 'PLDS_SBR',
            'name' => 'PSA–LGU Data Sharing for the Statistical Business Register',
            'description' => 'PLDS-SBR data collection for Zamboanga del Norte LGUs.',
            'is_active' => true,
            'sort_order' => 2,
        ]);

        // PPA Requirements
        $businessMasterlist = ProjectRequirement::create([
            'project_id' => $ppa->id,
            'code' => 'PPA_BUSINESS_MASTERLIST',
            'name' => 'Business Masterlist',
            'description' => 'Comprehensive list of business establishments in the LGU.',
            'submission_instructions' => 'Submit the complete business masterlist for the reference year.',
            'required_documents' => ['Business Masterlist Template (Excel)', 'Supporting Documents'],
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $constructionProjects = ProjectRequirement::create([
            'project_id' => $ppa->id,
            'code' => 'PPA_CONSTRUCTION_PROJECTS',
            'name' => 'Local Government Construction Projects',
            'description' => 'Inventory of local government construction projects.',
            'submission_instructions' => 'Submit details of all LGU construction projects for the reference year.',
            'required_documents' => ['Construction Projects Template (Excel)', 'Project Photos', 'Permits'],
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $humanResource = ProjectRequirement::create([
            'project_id' => $ppa->id,
            'code' => 'PPA_HUMAN_RESOURCE',
            'name' => 'Inventory of Government Human Resource',
            'description' => 'Inventory of government human resources in the LGU.',
            'submission_instructions' => 'Submit the complete inventory of government human resources.',
            'required_documents' => ['Human Resource Inventory Template (Excel)', 'Plantilla of Personnel'],
            'is_active' => true,
            'sort_order' => 3,
        ]);

        $focalPerson = ProjectRequirement::create([
            'project_id' => $ppa->id,
            'code' => 'PPA_FOCAL_PERSON',
            'name' => 'Designated Focal Person for PPA',
            'description' => 'Designated PPA focal person information.',
            'submission_instructions' => 'Submit the designated focal person details for PPA.',
            'required_documents' => ['Focal Person Designation Letter', 'Contact Information Sheet'],
            'is_active' => true,
            'sort_order' => 4,
        ]);

        // PLDS-SBR Requirements
        $pldsBusinessMasterlist = ProjectRequirement::create([
            'project_id' => $plds->id,
            'code' => 'PLDS_BUSINESS_MASTERLIST',
            'name' => 'Business Masterlist',
            'description' => 'Business masterlist for Statistical Business Register.',
            'submission_instructions' => 'Submit the business masterlist for SBR.',
            'required_documents' => ['Business Masterlist Template (Excel)', 'Supporting Documents'],
            'is_active' => true,
            'sort_order' => 1,
        ]);

        // Reference Years for PPA Business Masterlist (2024, 2025, 2026)
        foreach (['2024', '2025', '2026'] as $index => $year) {
            ReferenceYear::create([
                'project_requirement_id' => $businessMasterlist->id,
                'year' => $year,
                'label' => $year,
                'opening_date' => "$year-01-01",
                'deadline' => "$year-03-31",
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Reference Years for PPA Construction Projects (2024, 2025, 2026)
        foreach (['2024', '2025', '2026'] as $index => $year) {
            ReferenceYear::create([
                'project_requirement_id' => $constructionProjects->id,
                'year' => $year,
                'label' => $year,
                'opening_date' => "$year-01-01",
                'deadline' => "$year-03-31",
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Reference Years for PPA Human Resource (2024, 2025, 2026)
        foreach (['2024', '2025', '2026'] as $index => $year) {
            ReferenceYear::create([
                'project_requirement_id' => $humanResource->id,
                'year' => $year,
                'label' => $year,
                'opening_date' => "$year-01-01",
                'deadline' => "$year-03-31",
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Reference Years for PPA Focal Person (2024, 2025, 2026)
        foreach (['2024', '2025', '2026'] as $index => $year) {
            ReferenceYear::create([
                'project_requirement_id' => $focalPerson->id,
                'year' => $year,
                'label' => $year,
                'opening_date' => "$year-01-01",
                'deadline' => "$year-03-31",
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Reference Years for PLDS-SBR Business Masterlist (2026, 2027 Partial)
        ReferenceYear::create([
            'project_requirement_id' => $pldsBusinessMasterlist->id,
            'year' => '2026',
            'label' => '2026',
            'opening_date' => '2026-01-01',
            'deadline' => '2026-06-30',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        ReferenceYear::create([
            'project_requirement_id' => $pldsBusinessMasterlist->id,
            'year' => '2027',
            'label' => '2027 (Partial)',
            'opening_date' => '2027-01-01',
            'deadline' => '2027-06-30',
            'is_active' => true,
            'sort_order' => 2,
        ]);

        // Create initial submission records for all LGUs
        $lgus = Lgu::active()->get();

        foreach ($lgus as $lgu) {
            // PPA submissions
            foreach ([$businessMasterlist, $constructionProjects, $humanResource, $focalPerson] as $req) {
                foreach ($req->referenceYears()->where('is_active', true)->get() as $refYear) {
                    Submission::firstOrCreate([
                        'lgu_id' => $lgu->id,
                        'project_id' => $ppa->id,
                        'project_requirement_id' => $req->id,
                        'reference_year_id' => $refYear->id,
                    ], [
                        'status' => Submission::STATUS_NOT_SUBMITTED,
                    ]);
                }
            }

            // PLDS-SBR submissions
            foreach ($pldsBusinessMasterlist->referenceYears()->where('is_active', true)->get() as $refYear) {
                Submission::firstOrCreate([
                    'lgu_id' => $lgu->id,
                    'project_id' => $plds->id,
                    'project_requirement_id' => $pldsBusinessMasterlist->id,
                    'reference_year_id' => $refYear->id,
                ], [
                    'status' => Submission::STATUS_NOT_SUBMITTED,
                ]);
            }
        }

        $this->command->info('Projects, requirements, reference years, and submissions seeded successfully!');
    }
}