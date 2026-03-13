<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ResetAndSetupTable extends Command
{
  /**
   * The name and signature of the console command.
   *
   * @var string
   */
  protected $signature = 'adhoc:run-reset-setup-table {password}';

  /**
   * The console command description.
   *
   * @var string
   */
  protected $description = 'Reset and setup tables as part of the go-live; param1 = password';

  /**
   * Execute the console command.
   */
  public function handle()
  {
    if ($this->argument('password') == 'lands') {
      try {
        DB::table('chapter_role')->truncate();
        DB::table('comment_user')->truncate();
        DB::table('comments')->truncate();
        DB::table('jobs')->truncate();
        DB::table('failed_jobs')->truncate();
        DB::table('form_type_submission')->truncate();
        DB::table('funding_institution_role')->truncate();
        DB::table('funding_institution_submission')->truncate();
        DB::table('funding_source_role')->truncate();
        DB::table('histories')->truncate();
        DB::table('inquiries')->truncate();
        DB::table('new_users')->truncate();
        DB::table('permission_role')->truncate();
        DB::table('restricted_ips')->truncate();
        DB::table('trusted_devices')->truncate();

        DB::table('modules')->where('id', 10)->update([
          'name' => 'Form Requirements',
        ]);

        Schema::disableForeignKeyConstraints();
        DB::table('roles')->whereNotIn('id', [1])->delete();
        DB::table('roles')->insert([
          [
            'id' => 2,
            'name' => 'Agency User',
            'description' => 'Users from implementing agencies that can create submission',
            'created_by' => 1,
          ],
          [
            'id' => 3,
            'name' => 'Validator ODA projects (Completeness Check)',
            'description' => 'DEPDev sector staff (PIS-IPD) who can perform completeness check for ODA projects',
            'created_by' => 1,
          ],
          [
            'id' => 4,
            'name' => 'Validator GOCC/GFI projects (Completeness Check)',
            'description' => 'DEPDev sector staff (PIS-IPD) who can perform completeness check for GOCC/GFI projects',
            'created_by' => 1,
          ],
          [
            'id' => 5,
            'name' => 'Validator Private Sector projects (Completeness Check)',
            'description' => 'DEPDev sector staff (PIS-IPD) who can perform completeness check for Private Sector projects',
            'created_by' => 1,
          ],
          [
            'id' => 6,
            'name' => 'Validator LGU/Others projects (Completeness Check)',
            'description' => 'DEPDev sector staff (PIS-IPD) who can perform completeness check for LGU/Others projects',
            'created_by' => 1,
          ],
        ]);
        DB::table('permission_role')->insert([
          ['permission_id' => 26, 'role_id' => 2],
          ['permission_id' => 31, 'role_id' => 2],
          ['permission_id' => 29, 'role_id' => 3],
          ['permission_id' => 31, 'role_id' => 3],
          ['permission_id' => 29, 'role_id' => 4],
          ['permission_id' => 31, 'role_id' => 4],
          ['permission_id' => 29, 'role_id' => 5],
          ['permission_id' => 31, 'role_id' => 5],
          ['permission_id' => 29, 'role_id' => 6],
          ['permission_id' => 31, 'role_id' => 6],
        ]);
        DB::table('funding_source_role')->insert([
          ['funding_source_id' => 2, 'role_id' => 3],
          ['funding_source_id' => 3, 'role_id' => 3],
          ['funding_source_id' => 4, 'role_id' => 4],
          ['funding_source_id' => 5, 'role_id' => 5],
          ['funding_source_id' => 6, 'role_id' => 6],
          ['funding_source_id' => 7, 'role_id' => 6],
        ]);
        DB::table('funding_institution_role')->insert([
          ['funding_institution_id' => 4, 'role_id' => 3],
          ['funding_institution_id' => 21, 'role_id' => 3],
          ['funding_institution_id' => 22, 'role_id' => 3],
          ['funding_institution_id' => 23, 'role_id' => 3],
          ['funding_institution_id' => 26, 'role_id' => 3],
          ['funding_institution_id' => 27, 'role_id' => 3],
          ['funding_institution_id' => 28, 'role_id' => 3],
          ['funding_institution_id' => 29, 'role_id' => 3],
          ['funding_institution_id' => 35, 'role_id' => 3],
          ['funding_institution_id' => 36, 'role_id' => 3],
          ['funding_institution_id' => 40, 'role_id' => 3],
          ['funding_institution_id' => 41, 'role_id' => 3],
          ['funding_institution_id' => 42, 'role_id' => 3],
          ['funding_institution_id' => 45, 'role_id' => 3],
          ['funding_institution_id' => 46, 'role_id' => 3],
          ['funding_institution_id' => 48, 'role_id' => 3],
          ['funding_institution_id' => 51, 'role_id' => 3],
          ['funding_institution_id' => 52, 'role_id' => 3],
          ['funding_institution_id' => 53, 'role_id' => 3],
          ['funding_institution_id' => 55, 'role_id' => 3],
          ['funding_institution_id' => 56, 'role_id' => 3],
          ['funding_institution_id' => 62, 'role_id' => 3],
          ['funding_institution_id' => 63, 'role_id' => 3],
          ['funding_institution_id' => 65, 'role_id' => 3],
          ['funding_institution_id' => 66, 'role_id' => 3],
          ['funding_institution_id' => 80, 'role_id' => 3],
          ['funding_institution_id' => 81, 'role_id' => 3],
          ['funding_institution_id' => 82, 'role_id' => 3],
          ['funding_institution_id' => 86, 'role_id' => 3],
          ['funding_institution_id' => 87, 'role_id' => 3],
          ['funding_institution_id' => 88, 'role_id' => 3],
          ['funding_institution_id' => 89, 'role_id' => 3],
          ['funding_institution_id' => 90, 'role_id' => 3],
          ['funding_institution_id' => 91, 'role_id' => 3],
          ['funding_institution_id' => 92, 'role_id' => 3],
          ['funding_institution_id' => 93, 'role_id' => 3],
          ['funding_institution_id' => 102, 'role_id' => 3],
          ['funding_institution_id' => 200, 'role_id' => 3],
          ['funding_institution_id' => 202, 'role_id' => 3],
          ['funding_institution_id' => 204, 'role_id' => 3],
          ['funding_institution_id' => 205, 'role_id' => 3],
          ['funding_institution_id' => 206, 'role_id' => 3],
          ['funding_institution_id' => 207, 'role_id' => 3],
          ['funding_institution_id' => 208, 'role_id' => 3],
          ['funding_institution_id' => 209, 'role_id' => 3],
          ['funding_institution_id' => 210, 'role_id' => 3],
          ['funding_institution_id' => 211, 'role_id' => 3],
          ['funding_institution_id' => 212, 'role_id' => 3],
          ['funding_institution_id' => 213, 'role_id' => 3],
          ['funding_institution_id' => 214, 'role_id' => 3],
          ['funding_institution_id' => 215, 'role_id' => 3],
          ['funding_institution_id' => 216, 'role_id' => 3],
          ['funding_institution_id' => 217, 'role_id' => 3],
          ['funding_institution_id' => 218, 'role_id' => 3],
          ['funding_institution_id' => 219, 'role_id' => 3],
          ['funding_institution_id' => 220, 'role_id' => 3],
          ['funding_institution_id' => 222, 'role_id' => 3],
          ['funding_institution_id' => 223, 'role_id' => 3],
          ['funding_institution_id' => 224, 'role_id' => 3],
          ['funding_institution_id' => 225, 'role_id' => 3],
          ['funding_institution_id' => 226, 'role_id' => 3],
          ['funding_institution_id' => 227, 'role_id' => 3],
          ['funding_institution_id' => 228, 'role_id' => 3],
          ['funding_institution_id' => 229, 'role_id' => 3],
          ['funding_institution_id' => 230, 'role_id' => 3],
          ['funding_institution_id' => 231, 'role_id' => 3],
          ['funding_institution_id' => 232, 'role_id' => 3],
          ['funding_institution_id' => 233, 'role_id' => 3],
        ]);
        Schema::enableForeignKeyConstraints();

        DB::table('parameters')->where('id', 20)->update([
          'value' => '<p>Hi <strong>[@director_name]</strong></p><p><br></p><p>This is to inform you that a proposal, with the following details, is now waiting for your action</p><p>Request Type:<strong> [@request_types]</strong></p><p>Project Title: <strong>[@pipol_title]</strong></p><p>PIPOL Code: <strong>[@pipol_code]</strong></p><p><br></p><p>Best regards,</p><p>ICC Secretariat</p>',
        ]);
        DB::table('parameters')->where('id', 18)->update([
          'value' => '<p>Hello [@firstname] [@lastname]</p><p><br></p><p>Thank you for registering! Your account has been successfully saved and is currently under review. Please allow 1-2 business days for us to review your application. You will receive an email notification once it has been approved. If you do not receive an email within this timeframe, kindly check your spam or junk folder.</p><p><br></p><p>Regards,</p><p>ICC Secretariat</p>',
        ]);
        DB::table('parameters')->where('id', 3)->update([
          'value' => '<p>Hello [@firstname] [@lastname]</p><p><br></p><p>Congratulations! Your account has been approved by the administrator</p><p>Username: [@username]</p><p>Password: [@password]</p><p><br></p><p>Please login to your account and change your password immediately</p>',
        ]);

        DB::table('submission_assignments')->truncate();
        DB::table('submission_attachments')->truncate();
        DB::table('submission_regions')->truncate();
        DB::table('submissions')->truncate();
        DB::table('system_logs')->truncate();

        Schema::disableForeignKeyConstraints();
        DB::table('users')->whereNotIn('id', [1])->delete();
        Schema::enableForeignKeyConstraints();

        DB::table('form_types')->truncate();
        DB::table('form_types')->insert([
          [
            'id' => 1,
            'name' => 'New Project',
            'type' => 'New',
            'is_active' => 'Y',
            'updated_by' => 1
          ],
          [
            'id' => 2,
            'name' => 'Change in Scope',
            'type' => 'Ongoing',
            'is_active' => 'Y',
            'updated_by' => 1
          ],
          [
            'id' => 3,
            'name' => 'Change in Cost',
            'type' => 'Ongoing',
            'is_active' => 'Y',
            'updated_by' => 1
          ],
          [
            'id' => 4,
            'name' => 'Extension of Implementation Period',
            'type' => 'Ongoing',
            'is_active' => 'Y',
            'updated_by' => 1
          ],
          [
            'id' => 5,
            'name' => 'Change in Program or Project Financing',
            'type' => 'Ongoing',
            'is_active' => 'Y',
            'updated_by' => 1
          ],
          [
            'id' => 6,
            'name' => 'Termination of Program or Project',
            'type' => 'Ongoing',
            'is_active' => 'Y',
            'updated_by' => 1
          ],
        ]);

        DB::table('questions')->truncate();
        DB::table('questions')->insert([
          [
            'id' => 1,
            'name' => 'Official request signed by the head of the agency and/or Project Implementation Officer (PIO); and Board approval for government-owned or -controlled corporations(GOCCs)/government financial institutions (GFIs) [Change in Scope]',
            'description' => '<p>An official letter signed by the head of the agency and/or the designated PIO explicitly stating the request for the change in scope of the program/project and seeking Economy and Development (ED) Council/ICC review and/or approval and a corresponding summary of the justification for the change in scope. The letter should also provide the initial results/benefits from implementing the program/ project and the anticipated/additional results/benefits by changing the scope. It should establish whether there will be a reduction or increase in scope. For requests from GOCCs and GFIs, a document providing the Board approval for the request should be included.</p>',
            'is_active' => 'Y',
            'updated_by' => 1
          ],
          [
            'id' => 5,
            'name' => 'Certification from head of agency and/or PIO that there is no increase in cost, no additional budgetary requirement, and no change in scope expected during the extension period',
            'description' => '<p>This certification, signed by the head of the agency or the designated PIO, explicitly states that there is no increase in cost, no additional budgetary requirement, and no change in scope expected during the extension period.</p>',
            'is_active' => 'Y',
            'updated_by' => 1
          ],
          [
            'id' => 6,
            'name' => 'Inclusion of the program/ project\'s extended implementation in the agency\'s budget strategy e.g. budget preparation forms',
            'description' => '<p>This requirement is to ensure that the program/project\'s continued implementation beyond its ED Council/ICC-approved timeline is factored into the agency\'s budget preparation.</p>',
            'is_active' => 'Y',
            'updated_by' => 1
          ],
          [
            'id' => 9,
            'name' => 'Program/Project\'s revised logical framework (ICC PE Form No. 6)',
            'description' => '<p>The ICC PE Form No. 6 includes details on the program/project\'s goal, purpose and outputs.</p><p><br></p><p>The Guidelines for Accomplishing ICC PE Form No. 6 can be accessed through this link: <a href="https://depdev.gov.ph/wp-content/uploads/2013/10/ICC-Guidelines-for-Accomplishing-ICC-PE-Forms-1-6-as-of-28-June-20041.pdf" rel="noopener noreferrer" target="_blank">ICC Guidelines for Accomplishing ICC-PE Forms 1-6-as-of-28-June-2004</a></p>',
            'is_active' => 'Y',
            'updated_by' => 1
          ],
          [
            'id' => 11,
            'name' => 'Sustainability Plan (if the request is for the final year of implementation)',
            'description' => '<p>This document outlines the institutional arrangements for the continuous monitoring and evaluation of program/project outcomes, ensuring that long-term benefits are realized. It should also define the mechanisms for operations and maintenance (O&M) to sustain program/project functionality and service delivery beyond the implementation period. This ensures the program/project\'s long-term effectiveness, alignment with its intended objectives, and continued contribution to national development goals.</p>',
            'is_active' => 'Y',
            'updated_by' => 1
          ],
          [
            'id' => 12,
            'name' => 'Recomputed feasibility indicators (e.g., EIRR, FIRR) and sensitivity analyses (ICC PE Form Nos. 1 to 5 and soft copies of feasibility analysis, including explanations on parameters and assumptions used)',
            'description' => '<p>The submission of recomputed feasibility indicators and sensitivity analyses is to ensure the economic viability and/or financial viability of the program/project.</p><p><br></p><p>The Guidelines for Accomplishing ICC PE Form Nos. 1 to 5 can be accessed through this link: <a href="https://depdev.gov.ph/wp-content/uploads/2013/10/ICC-Guidelines-for-Accomplishing-ICC-PE-Forms-1-6-as-of-28-June-20041.pdf" rel="noopener noreferrer" target="_blank">ICC Guidelines for Accomplishing ICC-PE Forms 1-6-as-of-28-June-2004</a></p>',
            'is_active' => 'Y',
            'updated_by' => 1
          ],
          [
            'id' => 32,
            'name' => 'Feasibility Study (F/S)',
            'description' => '<p>An F/S is an evaluation or analysis of the potential impact of a proposed program/project with a view to deciding whether or not to proceed with the program/project implementation. It contains extensive data related to the financial and operational impact of the proposed program/project, as well as the advantages and disadvantages of its implementation.</p><p><br></p><p>The F/S should be based on data that are up-to-date and are not older than three years upon submission for ICC review and approval.</p><p><br></p><p>Information and description of minimum contents and components of an F/S, as well as proposed validity period, and proposed F/S template to serve as guide can be accessed through this link: <a href="https://docs.google.com/document/d/1OngGewdxpplU5t7DHCEuYWn4evYyF64k/edit?tab=t.0" rel="noopener noreferrer" target="_blank">Annex B-1.1 Components of Feasibility Study</a></p>',
            'is_active' => 'Y',
            'updated_by' => 1
          ],
          [
            'id' => 33,
            'name' => 'Endorsement of the project by the head of the implementing agency and/or the respective parent agency/ department for proposals of attached bureaus and offices',
            'description' => '<p>An official letter signed by the head of the agency and/or parent agency/department for proposals of attached bureaus and offices endorsing the new program/project for ICC review and approval.</p>',
            'is_active' => 'Y',
            'updated_by' => 1
          ],
          [
            'id' => 34,
            'name' => 'ICC Project Evaluation (PE) Form Nos. 1 to 8',
            'description' => '<p>The ICC PE Form Nos. 1 to 8 require details to facilitate the ICC Secretariat review of the proposal, such as general information, sources of financing, estimated program/project cost (investment phase), annual operations and maintenance cost, estimated program/project benefits and revenue, logical framework, program/project and financing milestones, and gender responsiveness checklist. The ICC PE Forms should be signed by the head of the agency and the economic and financial analyses should be available in traceable excel format.</p><p><br></p><p>The Guidelines for Accomplishing ICC-PE Forms can be accessed through the DEPDev website accessible through this link: <a href="https://depdev.gov.ph/wp-content/uploads/2013/10/ICC-Guidelines-for-Accomplishing-ICC-PE-Forms-1-6-as-of-28-June-20041.pdf" rel="noopener noreferrer" target="_blank">ICC Guidelines for Accomplishing ICC-PE Forms 1-6-as-of-28-June-2004</a></p>',
            'is_active' => 'Y',
            'updated_by' => 1
          ],
          [
            'id' => 35,
            'name' => 'Inclusion in the Public Investment Program (PIP)',
            'description' => '<p>A copy of the program/project brief generated from the PIP Online (PIPOL) System.</p><p><br></p><p>The implementing agency shall ensure that all priority new foreign loan-financed programs/ projects and locally-funded programs/projects are included in the PIP prior to submitting the proposal for Economy and Development (ED) Council/ICC review and approval.</p><p><br></p><p>The guidelines on how a program/project can be submitted for inclusion in the PIP through the PIPOL System can be accessed through the PIP page of the DEPDev website.</p>',
            'is_active' => 'Y',
            'updated_by' => 1
          ],
          [
            'id' => 36,
            'name' => 'Monitoring & Evaluation (M&E) Plan',
            'description' => '<p>The M&amp;E Plan outlines performance indicators, data collection methodologies, reporting mechanisms, and timelines for monitoring program/project outcomes and assessing their alignment with stated objectives. It aims to ensure accountability and provide clear metrics to gauge the project\'s success. It includes a narrative on the following: </p><p>a) data collection methodologies; </p><p>b) reporting mechanism; </p><p>c) timelines for monitoring project outputs and outcomes; and </p><p>d) evaluation strategies in accordance with the National Evaluation Policy Framework.</p>',
            'is_active' => 'Y',
            'updated_by' => 1
          ],
          [
            'id' => 37,
            'name' => 'Department of Finance (DOF) review for GOCC/GFI programs/ projects',
            'description' => '<p>The DOF review covers the financial and fiscal impact of the program/project on GOCCs and GFIs, and the national government. The review enables the ICC to determine the capability of the GOCC/GFI to implement the program/project and ability to generate funds for loan repayments or estimate the amount of subsidies that may have to be infused by the national government and its potential dividend contribution in the future.</p>',
            'is_active' => 'Y',
            'updated_by' => 1
          ],
          [
            'id' => 38,
            'name' => 'Regional Development Council (RDC) endorsement (pursuant to Executive Order No. 82, series of 2025 and its implementing guidelines) or Proof of submission of application for processing (as applicable)',
            'description' => '<p>The RDC endorsement is a formal approval or support given by the RDC for programs, projects or initiative covering its region. The implementing agency is required to secure RDC endorsements of programs/projects to ensure that effective identification of target beneficiaries, sustaining social preparation and active local participation in the attainment of national priorities are met.</p><p><br></p><p>RDC endorsements are <strong>not required</strong> to be submitted for the following types of programs/projects, unless otherwise required under existing laws, rules and regulations:</p><p><br></p><p>a. Programs/projects that will not result in physical or socioeconomic displacement of affected persons/ businesses/ communities; or</p><p>b. Demand-based programs/projects providing support for target beneficiaries that are to be determined/finalized after ED Council/ICC approval (e.g. relending programs, etc.).</p><p><br></p><p>Notwithstanding the above, upon the ICC\'s discussion of a proposed program/project, the ICC may still require RDC endorsement as a condition for its full approval.</p>',
            'is_active' => 'Y',
            'updated_by' => 1
          ],
          [
            'id' => 39,
            'name' => 'Environmental Impact Statement (EIS)/Environmental Compliance Certificate (ECC)/Certificate of Non-Coverage (CNC) or Proof of Submission for Processing (if applicable)',
            'description' => '<p>The issuance of ECC or CNC by the Department of Environment and Natural Resources (DENR) confirms that environmental considerations for relevant components have been integrated in the planning process.</p><p><br></p><p>The implementing agency is required to complete and submit the appropriate ECC processing requirements to the DENR. Specific ECC processing requirements are prescribed by the relevant DENR regulation. Based on the DENR-Environmental Management Bureau (EMB) Memorandum Circular No. 002 of 2022, the DENR-EMB commits to issue the ECCs within 20 days from acceptance of the ECC application.</p>',
            'is_active' => 'Y',
            'updated_by' => 1
          ],
          [
            'id' => 40,
            'name' => 'Special Use Agreement in Protected Areas (SAPA) or Proof of submission of application for processing (as applicable)',
            'description' => '<p>This is a binding instrument between the DENR, as the first party, and program/project proponent as the second party, for the sustainable use and development of resources and facilities within protected areas, pursuant to Republic Act No. 7586, or the NIPAS Act, as amended.</p>',
            'is_active' => 'Y',
            'updated_by' => 1
          ],
          [
            'id' => 41,
            'name' => "Certificate Precondition (CP) or Certificate of Non-Overlap (CNO) or Proof of submission of application for processing (as applicable)",
            'description' => "<p>These permits from the National Commission on Indigenous Peoples (NCIP) attest to the conduct of processes securing free, prior, and informed consent (FPIC) from Indigenous Peoples (IP), should the investment project be implemented within an ancestral domain. The CNO confirms that the project does not overlap with or affect any ancestral domain, while the CP is a written manifestation of the approval of the concerned Indigenous Cultural Communities (ICC)/IP, pursuant to the FPIC guidelines.</p><p><br></p><p>Notwithstanding, should the duration of securing the certificates go beyond the prescribed evaluation timeline, the implementing agency must secure a commitment form with the NCIP, stating that the implementing agency will comply with the process of the relevant certification before the program/project\'s implementation, and no implementation-related activity will be conducted until the issuance/approval of the appropriate certificate. Absence of the commitment form will deem the submission incomplete and non-compliant.</p>",
            'is_active' => 'Y',
            'updated_by' => 1
          ],
          [
            'id' => 43,
            'name' => 'Detailed description and justification for proposed change in scope, including an explanation on the extent of change (including effect on cost and possible effect on implementation arrangements, if any)Detailed description and justification for proposed change in scope, including an explanation on the extent of change (including effect on cost and possible effect on implementation arrangements, if any)',
            'description' => '<p>This should outline the specific changes in project components and corresponding justification for each change. It should also reflect any effect in other ICC-approved parameters, especially on the changes in cost (if any) to determine the required level of approval for the proposal</p>',
            'is_active' => 'Y',
            'updated_by' => 1
          ],
          [
            'id' => 44,
            'name' => 'Physical status, by component and revised implementation timetable /Catch-up plan showing activities corresponding to the change in scope, and other major activities [Change in Scope]',
            'description' => '<p>This document includes a Gantt chart illustrating the latest ED Council/ICC-approved implementation timetable and monthly physical targets compared with the proposed/revised implementation schedule and updated physical targets across the proposed revised extension, by component. The proposed revised timetable and physical target should also reflect the actual program/project accomplishment as of time of submission of the request. Further, these targets should be expressed as percentages of the Overall Weighted Physical Accomplishment (OWPA) and should detail the major works or activities to be undertaken for each program/project component. A guide in computing the OWPA can be accessed through this link: <a href="https://docs.google.com/spreadsheets/d/1o3nKY4pqrWY8sVz6OTA2mHzE1z-719Rb/edit?gid=643174760#gid=643174760" rel="noopener noreferrer" target="_blank">Annex B-2.2_Physical Status</a></p><p><br></p><p>Only the fields under \'Latest ED Council/ICC-approved schedule\' need to be accomplished if the proposal does not entail a revised implementation period.</p>',
            'is_active' => 'Y',
            'updated_by' => 1
          ],
          [
            'id' => 45,
            'name' => 'Latest financial status (latest and revised loan allocation table and disbursement schedule), by component and updated cost estimates for revised scope, if applicable/necessary, and comparison with previous cost estimates, by components/ activities (as approved by the ED Council/ICC) [Change in Scope]',
            'description' => '<p>This document presents the financial information and revised allocation of the program or project, including:</p><p>a) latest financial status (i.e., cumulative allotment, obligation, disbursement) and target/ revised disbursement schedule;</p><p>b) revised loan disbursement schedule for cross reference with information in item (a) to ensure the loan allocation remains within its budget allocation; and</p><p>c) amount of changes in scope to the increase/decrease in cost, determined by comparing the latest ED Council/ICC-approved cost by component or item of expenditure with the proposed revised cost. It also provides the status and justifications for each cost increase</p><p>Sample template for financial status and revised allocation can be accessed through this link: <a href="https://docs.google.com/spreadsheets/d/1QuwiwiWLlJoovFemp3c_TwX-KTW5Zjo3/edit?gid=1079953223#gid=1079953223" rel="noopener noreferrer" target="_blank">Annex B-2.5_Financial Status</a></p><p><br></p>',
            'is_active' => 'Y',
            'updated_by' => 1
          ],
          [
            'id' => 51,
            'name' => 'Justification for the increase in cost, by item of expenditure as approved by Economy and Development (ED) Council/ ICC (detail implication of cost increase on both the loan proceeds and GOP counterpart requirement) and Comparison of the ED Council/ICC-approved cost and the proposed revised cost by component or item of expenditures/ Typology of Cost increase, By Causality (e.g., forex, price escalation, variation orders, supplemental agreements, savings) with corresponding amounts, status and justifications',
            'description' => '<p>This document should include the corresponding amount of each cost increase/decrease, determined by comparing the latest ED Council/ICC-approved cost by component or item of expenditure with the proposed revised cost. It should also provide the status and justifications for each cost increase.</p><p><br></p><p>Proposed template on justification on change in cost can be accessed through this Link: <a href="https://docs.google.com/spreadsheets/d/1qO5_22r9BS9-g6rZqjD-cIulR5Gt8dVR/edit?gid=1670223060#gid=1670223060" rel="noopener noreferrer" target="_blank">Annex B-2.5_Change in Cost</a></p>',
            'is_active' => 'Y',
            'updated_by' => 1
          ],
          [
            'id' => 52,
            'name' => 'Latest physical status, by component',
            'description' => '<p>This document includes a Gantt chart illustrating the latest ED Council/ICC-approved implementation timetable and monthly physical targets, by component. These targets should be expressed as percentages of the Overall Weighted Physical Accomplishment (OWPA) and should detail the major works or activities to be undertaken for each program/project component. Guide in computing the OWPA is provided in the link <a href="https://docs.google.com/spreadsheets/d/1o3nKY4pqrWY8sVz6OTA2mHzE1z-719Rb/edit?gid=643174760#gid=643174760" rel="noopener noreferrer" target="_blank">Annex B-2.2_Physical Status</a></p><p><br></p><p>Fields under \'Latest ED Council/ICC-approved schedule\' should be accomplished if the proposal does not entail a revised implementation period.</p>',
            'is_active' => 'Y',
            'updated_by' => 1
          ],
          [
            'id' => 54,
            'name' => 'Inclusion of the program/ project\'s budget requirements of the additional cost in the agency\'s budget strategy e.g. budget preparation forms',
            'description' => '<p>This requirement is to ensure that the program/project\'s continued implementation beyond its ED Council/ICC-approved timeline is factored into the agency\'s budget preparation.</p>',
            'is_active' => 'Y',
            'updated_by' => 1
          ],
          [
            'id' => 55,
            'name' => 'Explanation of causes of delays and corresponding actions taken by the agency to address the delays and List of Actions taken by agency to address cause of delay',
            'description' => '<p>This should outline the specific causes of delay, the corresponding actions taken by the implementing agency to address them, estimated duration the delay was experienced, and additional remarks, such as how the cited delay impacts program/project timelines and justifies the requested extension, to ensure comprehensive understanding of the situation.</p><p><br></p><p>Sample template for cause of delays can be accessed through this link: <a href="https://docs.google.com/spreadsheets/d/1-TCxr5bjEsz6gEosojgKvTb4s7ycRNVU/edit?usp=sharing&amp;ouid=107883625145339401209&amp;rtpof=true&amp;sd=true" rel="noopener noreferrer" target="_blank">Annex B-2.1_Causes of Delays</a></p>',
            'is_active' => 'Y',
            'updated_by' => 1
          ],
          [
            'id' => 58,
            'name' => 'Latest financial and revised disbursement schedule by component; and latest revised loan allocation table by loan category',
            'description' => '<p>This document presents the following information based on the proposed extended implementation period:</p><p><br></p><p>a) Latest financial status (i.e., cumulative allotment, obligation, disbursement) and target/ revised disbursement schedule; and</p><p>b) Revised loan disbursement schedule for cross-referencing with information in item (a) to ensure the loan allocation remains within its budget allocation.</p><p><br></p><p>Sample template for financial and revised disbursement schedule can be accessed through this link:<a href="https://docs.google.com/spreadsheets/d/1NSK5X-i7M33VUk7vjxBYYwWHEf_GblGE/edit?usp=sharing&amp;ouid=107883625145339401209&amp;rtpof=true&amp;sd=true" rel="noopener noreferrer" target="_blank"> Annex B-2.3_Financial Status</a></p>',
            'is_active' => 'Y',
            'updated_by' => 1
          ],
          [
            'id' => 59,
            'name' => 'Protected Area Management Board (PAMB) Clearance or Proof of submission of application for processing (as applicable)',
            'description' => '<p>The PAMB clearance is needed for projects or activities within protected areas under the National Integrated Protected Areas System (NIPAS), pursuant to Republic Act No. 7586, or the NIPAS Act of 1992, as amended by Republic Act No. 11038, or the Expanded National Integrated Protected Areas System (ENIPAS) Act of 2018. The PAMB clearance is issued through a Resolution by a majority vote of the PAMB members.</p>',
            'is_active' => 'Y',
            'updated_by' => 1
          ],
          [
            'id' => 60,
            'name' => 'Certification from the head of the agency and/or PIO that the available financing has no alternative use or will not be utilized within the remaining implementation period',
            'description' => '<p>This certification, signed by the head of the agency and/or the designated PIO, explicitly states that the available financing has no alternative use or will not be utilized within the remaining implementation period.</p>',
            'is_active' => 'Y',
            'updated_by' => 1
          ],
          [
            'id' => 61,
            'name' => 'Physical status, by component [Termination of Program or Project]',
            'description' => '<p>This should include a Gantt chart illustrating the latest Economy and Development (ED) Council/ICC-approved implementation timetable and monthly physical targets, by component. These targets should be expressed as percentages of the Overall Weighted Physical Accomplishment (OWPA) and should detail the major works or activities undertaken for each program/project component. Guide in computing the OWPA is provided in the link: <a href="https://docs.google.com/spreadsheets/d/1o3nKY4pqrWY8sVz6OTA2mHzE1z-719Rb/edit?gid=643174760#gid=643174760" rel="noopener noreferrer" target="_blank">Annex B-2.2_Physical Status</a></p>',
            'is_active' => 'Y',
            'updated_by' => 1
          ],
          [
            'id' => 62,
            'name' => 'Latest financial status latest and remaining balance, by component',
            'description' => '<p>This document reflects the following information based on the proposed extended implementation period:</p><p><br></p><p>a) Latest financial status (i.e., cumulative allotment, obligation, disbursement) and target/ revised disbursement schedule; and</p><p>b) Revised loan disbursement schedule for cross-referencing with info in item (a) to ensure the loan allocation remains within its budget allocation.</p><p><br></p><p>Sample template for cause of delays can be accessed through this link: <a href="https://docs.google.com/spreadsheets/d/1mlHr3lmtlNeaP1FHJkS3eyb1Uh4H6OIi/edit?gid=1103700690#gid=1103700690" rel="noopener noreferrer" target="_blank">Annex B-2.8_Financial Status for Project Termination</a></p>',
            'is_active' => 'Y',
            'updated_by' => 1
          ],
          [
            'id' => 63,
            'name' => 'Report on alternative applications/uses for completed works (as applicable)',
            'description' => '<p>This report is for programs/projects that have already achieved substantial physical progress, which outlines the alternative applications/uses for completed works. This includes details on potential benefits that may be derived from repurposing or adapting these assets to maximize their value and avoid wastage.</p>',
            'is_active' => 'Y',
            'updated_by' => 1
          ],
          [
            'id' => 64,
            'name' => 'Official request signed by the head of the agency and/or Project Implementation Officer (PIO); and Board approval for government-owned or -controlled corporations(GOCCs)/government financial institutions (GFIs) [Change in Cost]',
            'description' => '<p>An official letter signed by the head of the agency and/or the designated PIO explicitly stating the request for the change in cost of the program/project and seeking ICC review and/or approval. The letter should include a concise justification for the cost adjustment, along with a summary of the initial results and benefits achieved during the program/project\'s implementation. Additionally, it should outline the anticipated or additional benefits expected as a result of the revised program/project cost, as necessary. For requests from GOCCs and GFIs, a document providing the Board approval for the request should be included.</p>',
            'is_active' => 'Y',
            'updated_by' => 1
          ],
          [
            'id' => 65,
            'name' => 'Latest financial status (latest and revised loan allocation table and disbursement schedule), by component [Change in Cost]',
            'description' => '<p>This document presents the financial information and revised allocation of the program or project, including:</p><p><br></p><p>a) Latest financial status (i.e., cumulative allotment, obligation, disbursement) based on the latest ED Council/ICC-approved total project cost and revised disbursement schedule of the remaining balance based on the revised total project cost; and</p><p>b) Revised loan/ grant disbursement schedule for cross-referencing with information in item (a) to ensure the loan/grant allocation remains within its budget allocation.</p><p><br></p><p>Sample template for financial status and revised allocation can be accessed through this link: <a href="https://docs.google.com/spreadsheets/d/1qO5_22r9BS9-g6rZqjD-cIulR5Gt8dVR/edit?gid=1670223060#gid=1670223060" rel="noopener noreferrer" target="_blank">Annex B-2.5_Change in Cost</a></p>',
            'is_active' => 'Y',
            'updated_by' => 1
          ],
          [
            'id' => 66,
            'name' => 'Official request signed by the head of the agency and/or Project Implementation Officer (PIO); and Board approval for government-owned or -controlled corporations(GOCCs)/government financial institutions (GFIs) [Extension of Implementation Period]',
            'description' => '<p>An official letter signed by the head of the agency and/or the designated PIO explicitly stating the request for the extension of the implementation period of the program/project and seeking ICC review and/or approval. The letter should include a concise justification for the proposed extension, along with a summary of the initial results and benefits achieved during the program/project\'s implementation. Additionally, it should outline the anticipated or additional benefits expected from the extended implementation period. For requests from GOCCs and GFIs, a document providing the Board approval for the request should be included.</p>',
            'is_active' => 'Y',
            'updated_by' => 1
          ],
          [
            'id' => 67,
            'name' => 'Physical status, by component and revised implementation timetable /Catch-up plan showing major activities for the proposed extension period [Extension of Implementation Period]',
            'description' => '<p>This should include a Gantt chart illustrating the latest Economy and Development (ED) Council/ICC-approved implementation timetable and monthly physical targets compared with the proposed/revised implementation schedule and updated physical targets across the proposed revised extension, by component. The proposed revised timetable and physical target should also reflect the actual program/project accomplishment as of time of submission of the request. Further, these targets should be expressed as percentages of the Overall Weighted Physical Accomplishment (OWPA) and should detail the major works or activities to be undertaken for each program/project component. Guide in computing the OWPA is provided in: <a href="https://docs.google.com/spreadsheets/d/1o3nKY4pqrWY8sVz6OTA2mHzE1z-719Rb/edit?gid=643174760#gid=643174760" rel="noopener noreferrer" target="_blank">Annex B-2.2_Physical Status</a></p>',
            'is_active' => 'Y',
            'updated_by' => 1
          ],
          [
            'id' => 68,
            'name' => 'Official request signed by the head of the agency and/or Project Implementation Officer (PIO); and Board approval for government-owned or -controlled corporations(GOCCs)/government financial institutions (GFIs) [Change in Program or Project Financing]',
            'description' => '<p>An official letter, signed by the head of the agency or the designated PIO, explicitly stating the request for change in the financing of the program/project and seeking ICC review and approval.</p>',
            'is_active' => 'Y',
            'updated_by' => 1
          ],
          [
            'id' => 69,
            'name' => 'Official request signed by the head of the agency and/or Project Implementation Officer (PIO); and Board approval for government-owned or -controlled corporations(GOCCs)/government financial institutions (GFIs) [Termination of Program or Project]',
            'description' => '<p>An official letter signed by the head of the agency or the designated PIO explicitly requesting the ICC\'s review and/or approval of the termination. It should include a comprehensive justification for the proposed termination, detailing the following:</p><p><br></p><ol><li data-list="ordered"><span class="ql-ui" contenteditable="false"></span>rationale for termination</li><li data-list="ordered"><span class="ql-ui" contenteditable="false"></span>initial coordination with the concerned stakeholders (e.g., development partners, implementing partners, beneficiaries)</li><li data-list="ordered"><span class="ql-ui" contenteditable="false"></span>Interim measures/alternative plans in delivering the intended benefits of the program/project for termination</li></ol><p><br></p><p>For request from GOCCs and GFIs, a document providing the Board approval for the request should be included.</p>',
            'is_active' => 'Y',
            'updated_by' => 1
          ],
        ]);

        DB::table('form_type_questions')->truncate();
        DB::table('form_type_questions')->insert([
          ['id' => 1, 'form_type_id' => 1, 'question_id' => 32, 'group_name' => null, 'note' => null, 'is_required' => '1', 'order' => 1],
          ['id' => 2, 'form_type_id' => 1, 'question_id' => 33, 'group_name' => null, 'note' => null, 'is_required' => '1', 'order' => 2],
          ['id' => 3, 'form_type_id' => 1, 'question_id' => 34, 'group_name' => null, 'note' => null, 'is_required' => '1', 'order' => 3],
          ['id' => 4, 'form_type_id' => 1, 'question_id' => 35, 'group_name' => null, 'note' => null, 'is_required' => '1', 'order' => 4],
          ['id' => 5, 'form_type_id' => 1, 'question_id' => 36, 'group_name' => null, 'note' => null, 'is_required' => '1', 'order' => 5],
          ['id' => 6, 'form_type_id' => 1, 'question_id' => 37, 'group_name' => null, 'note' => null, 'is_required' => '1', 'order' => 6],
          ['id' => 7, 'form_type_id' => 1, 'question_id' => 38, 'group_name' => null, 'note' => null, 'is_required' => '0', 'order' => 7],
          ['id' => 8, 'form_type_id' => 1, 'question_id' => 39, 'group_name' => null, 'note' => null, 'is_required' => '0', 'order' => 8],
          ['id' => 9, 'form_type_id' => 1, 'question_id' => 41, 'group_name' => null, 'note' => null, 'is_required' => '0', 'order' => 9],
          ['id' => 10, 'form_type_id' => 1, 'question_id' => 59, 'group_name' => null, 'note' => null, 'is_required' => '0', 'order' => 10],
          ['id' => 11, 'form_type_id' => 1, 'question_id' => 40, 'group_name' => null, 'note' => null, 'is_required' => '0', 'order' => 11],

          ['id' => 12, 'form_type_id' => 2, 'question_id' => 1, 'group_name' => null, 'note' => null, 'is_required' => '1', 'order' => 1],
          ['id' => 13, 'form_type_id' => 2, 'question_id' => 43, 'group_name' => null, 'note' => null, 'is_required' => '1', 'order' => 2],
          ['id' => 14, 'form_type_id' => 2, 'question_id' => 44, 'group_name' => null, 'note' => null, 'is_required' => '1', 'order' => 3],
          ['id' => 15, 'form_type_id' => 2, 'question_id' => 45, 'group_name' => null, 'note' => null, 'is_required' => '1', 'order' => 4],
          ['id' => 16, 'form_type_id' => 2, 'question_id' => 6, 'group_name' => null, 'note' => null, 'is_required' => '1', 'order' => 5],
          ['id' => 17, 'form_type_id' => 2, 'question_id' => 9, 'group_name' => null, 'note' => '<p><strong class="ql-size-small" style="color: rgb(230, 0, 0);">Note: </strong><span class="ql-size-small">Not required for request for change in scope with no change in target outcomes and/or expected benefits</span></p><p><span class="ql-size-small">- With a resulting change in total project cost by 10% and below, but less than the ED Council/ICC cost floor</span></p><p><span class="ql-size-small">- No change in cost</span></p><p><span class="ql-size-small">- Decrease in cost</span></p>', 'is_required' => '0', 'order' => 6],
          ['id' => 18, 'form_type_id' => 2, 'question_id' => 12, 'group_name' => null, 'note' => '<p><strong class="ql-size-small" style="color: rgb(230, 0, 0);">Note: </strong><span class="ql-size-small">Not required for request for change in scope with no change in target outcomes and/or expected benefits</span></p><p><span class="ql-size-small">- With resulting change in total project cost by 10% and below, but less than the ED Council/ICC cost floor</span></p><p><span class="ql-size-small">- No change in cost</span></p><p><span class="ql-size-small">- Decrease in cost</span></p>', 'is_required' => '0', 'order' => 7],
          ['id' => 19, 'form_type_id' => 2, 'question_id' => 38, 'group_name' => null, 'note' => null, 'is_required' => '0', 'order' => 8],
          ['id' => 20, 'form_type_id' => 2, 'question_id' => 35, 'group_name' => null, 'note' => null, 'is_required' => '1', 'order' => 9],
          ['id' => 21, 'form_type_id' => 2, 'question_id' => 37, 'group_name' => null, 'note' => null, 'is_required' => '1', 'order' => 10],

          ['id' => 22, 'form_type_id' => 3, 'question_id' => 64, 'group_name' => null, 'note' => null, 'is_required' => '1', 'order' => 1],
          ['id' => 23, 'form_type_id' => 3, 'question_id' => 51, 'group_name' => null, 'note' => null, 'is_required' => '1', 'order' => 2],
          ['id' => 24, 'form_type_id' => 3, 'question_id' => 52, 'group_name' => null, 'note' => '<p><strong class="ql-size-small" style="color: rgb(230, 0, 0);">Note: </strong><span class="ql-size-small">Not required for request for decrease in cost</span></p>', 'is_required' => '0', 'order' => 3],
          ['id' => 25, 'form_type_id' => 3, 'question_id' => 65, 'group_name' => null, 'note' => '<p><strong class="ql-size-small" style="color: rgb(230, 0, 0);">Note: </strong><span class="ql-size-small">Not required for request for decrease in cost</span></p>', 'is_required' => '0', 'order' => 4],
          ['id' => 26, 'form_type_id' => 3, 'question_id' => 54, 'group_name' => null, 'note' => '<p><strong class="ql-size-small" style="color: rgb(230, 0, 0);">Note: </strong><span class="ql-size-small">Not required for request for decrease in cost</span></p>', 'is_required' => '0', 'order' => 5],
          ['id' => 27, 'form_type_id' => 3, 'question_id' => 9, 'group_name' => null, 'note' => '<p><strong class="ql-size-small" style="color: rgb(230, 0, 0);">Note: </strong><span class="ql-size-small">Not required for request for decrease in total project cost by 10% and below without change in scope</span></p>', 'is_required' => '0', 'order' => 6],
          ['id' => 28, 'form_type_id' => 3, 'question_id' => 12, 'group_name' => null, 'note' => '<p><strong class="ql-size-small" style="color: rgb(230, 0, 0);">Note: </strong><span class="ql-size-small">Not required for request with ≤10% increase in total project cost or the ED Council/ICC cost floor, and decrease in cost</span></p>', 'is_required' => '0', 'order' => 7],
          ['id' => 29, 'form_type_id' => 3, 'question_id' => 35, 'group_name' => null, 'note' => null, 'is_required' => '1', 'order' => 8],
          ['id' => 30, 'form_type_id' => 3, 'question_id' => 37, 'group_name' => null, 'note' => null, 'is_required' => '1', 'order' => 9],

          ['id' => 31, 'form_type_id' => 4, 'question_id' => 66, 'group_name' => null, 'note' => null, 'is_required' => '1', 'order' => 1],
          ['id' => 32, 'form_type_id' => 4, 'question_id' => 55, 'group_name' => null, 'note' => null, 'is_required' => '1', 'order' => 2],
          ['id' => 33, 'form_type_id' => 4, 'question_id' => 67, 'group_name' => null, 'note' => null, 'is_required' => '1', 'order' => 3],
          ['id' => 34, 'form_type_id' => 4, 'question_id' => 5, 'group_name' => null, 'note' => null, 'is_required' => '1', 'order' => 4],
          ['id' => 35, 'form_type_id' => 4, 'question_id' => 6, 'group_name' => null, 'note' => null, 'is_required' => '1', 'order' => 5],
          ['id' => 36, 'form_type_id' => 4, 'question_id' => 58, 'group_name' => null, 'note' => null, 'is_required' => '1', 'order' => 6],
          ['id' => 37, 'form_type_id' => 4, 'question_id' => 9, 'group_name' => null, 'note' => null, 'is_required' => '1', 'order' => 7],
          ['id' => 38, 'form_type_id' => 4, 'question_id' => 11, 'group_name' => null, 'note' => null, 'is_required' => '1', 'order' => 8],
          ['id' => 39, 'form_type_id' => 4, 'question_id' => 12, 'group_name' => null, 'note' => '<p><strong class="ql-size-small" style="color: rgb(230, 0, 0);">Note: </strong><span class="ql-size-small">Required for request of extension of cumulative of more than 12 months</span></p>', 'is_required' => '0', 'order' => 9],
          ['id' => 40, 'form_type_id' => 4, 'question_id' => 35, 'group_name' => null, 'note' => null, 'is_required' => '1', 'order' => 10],
          ['id' => 41, 'form_type_id' => 4, 'question_id' => 37, 'group_name' => null, 'note' => null, 'is_required' => '1', 'order' => 11],

          ['id' => 42, 'form_type_id' => 5, 'question_id' => 68, 'group_name' => null, 'note' => null, 'is_required' => '1', 'order' => 1],
          ['id' => 43, 'form_type_id' => 5, 'question_id' => 35, 'group_name' => null, 'note' => null, 'is_required' => '1', 'order' => 2],
          ['id' => 44, 'form_type_id' => 5, 'question_id' => 37, 'group_name' => null, 'note' => null, 'is_required' => '1', 'order' => 3],

          ['id' => 45, 'form_type_id' => 6, 'question_id' => 69, 'group_name' => null, 'note' => null, 'is_required' => '1', 'order' => 1],
          ['id' => 46, 'form_type_id' => 6, 'question_id' => 60, 'group_name' => null, 'note' => null, 'is_required' => '1', 'order' => 2],
          ['id' => 47, 'form_type_id' => 6, 'question_id' => 55, 'group_name' => null, 'note' => null, 'is_required' => '1', 'order' => 3],
          ['id' => 48, 'form_type_id' => 6, 'question_id' => 61, 'group_name' => null, 'note' => null, 'is_required' => '1', 'order' => 4],
          ['id' => 49, 'form_type_id' => 6, 'question_id' => 62, 'group_name' => null, 'note' => null, 'is_required' => '1', 'order' => 5],
          ['id' => 50, 'form_type_id' => 6, 'question_id' => 37, 'group_name' => null, 'note' => null, 'is_required' => '1', 'order' => 6],
          ['id' => 51, 'form_type_id' => 6, 'question_id' => 63, 'group_name' => null, 'note' => null, 'is_required' => '0', 'order' => 7],
        ]);
      } catch (\Exception $e) {
        $this->error("Failed to reset database: {$e->getMessage()}");
      }
    } else {
      $this->error("Invalid password");
    }
  }
}
