<?php
namespace Database\Seeders;

use App\Models\EmployeeFields;
use App\Models\Region;
use Illuminate\Database\Seeder;

class EmployeeFieldsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $fields = [
            ['name' => 'first_name', 'label' => 'First Name'],
            ['name' => 'middle_name', 'label' => 'Middle Name'],
            ['name' => 'last_name', 'label' => 'Surname'],
            ['name' => 'email', 'label' => 'Personal Email'],
            ['name' => 'company_email', 'label' => 'Company Email'],
            ['name' => 'phone', 'label' => 'Phone'],
            ['name' => 'country', 'label' => 'Nationality'],
            ['name' => 'region_id', 'label' => 'Region/Office'],
            ['name' => 'city', 'label' => 'City'],
            ['name' => 'state', 'label' => 'State'],
            ['name' => 'report_to', 'label' => 'Report To (Manager/HR/Team Leader)'],
            ['name' => 'shift_id', 'label' => 'Working Shift'],
            ['name' => 'working_days', 'label' => 'Working Days/Week'],
            ['name' => 'roles', 'label' => 'User Role / Permissions'],
            ['name' => 'account_number', 'label' => 'Account Number'],
            ['name' => 'bank_id', 'label' => 'Bank'],
            ['name' => 'branch_address', 'label' => 'Branch Address'],
            ['name' => 'iban_num', 'label' => 'Iban Num'],
            ['name' => 'swift_code', 'label' => 'SWIFT/BIC'],
            ['name' => 'basic_salary', 'label' => 'Basic Salary'],
            ['name' => 'transport_allowance', 'label' => 'Transport Allowance'],
            ['name' => 'housing_allowance', 'label' => 'Housing Allowance'],
            ['name' => 'other_allowance', 'label' => 'Other Allowance'],
            ['name' => 'gross_salary', 'label' => 'Gross Salary'],
            ['name' => 'paid_currency', 'label' => 'Paid Currency'],
            ['name' => 'superannuation_rate', 'label' => 'Superannuation Rate'],
            ['name' => 'overtime_calculated', 'label' => 'Overtime Calculated'],
            ['name' => 'department_id', 'label' => 'Department'],
            ['name' => 'position_id', 'label' => 'Position/Designation'],
            ['name' => 'duty_type_id', 'label' => 'Duty Type'],
            ['name' => 'joining_date', 'label' => 'Joining Date'],
            ['name' => 'hire_date', 'label' => 'Hire Date'],
            ['name' => 'work_permit', 'label' => 'Work Permit'],
            ['name' => 'date_of_birth', 'label' => 'Date Of Birth'],
            ['name' => 'gender', 'label' => 'Gender'],
            ['name' => 'marital_status', 'label' => 'Marital Status'],
            ['name' => 'religion', 'label' => 'Religion'],
            ['name' => 'profile_image', 'label' => 'Profile Image'],
            ['name' => 'alternate_phone', 'label' => 'Alternate Phone'],
            ['name' => 'contract_start_date', 'label' => 'Contract Start Date'],
            ['name' => 'contract_end_date', 'label' => 'Contract End Date'],
            ['name' => 'termination_date', 'label' => 'Termination Date'],
            ['name' => 'resignation_date', 'label' => 'Resignation Date'],
            ['name' => 'termination_reason', 'label' => 'Termination Reason'],
            ['name' => 'resignation_reason', 'label' => 'Resignation Reason'],
            ['name' => 'termination_resignation', 'label' => 'Termination Resignation'],
            ['name' => 'emergency_contact_person', 'label' => 'Emergency Contact Person'],
            ['name' => 'emergency_contact_relationship', 'label' => 'Emergency Contact Relationship'],
            ['name' => 'emergency_contact', 'label' => 'Emergency Contact'],
            ['name' => 'emergency_contact2_person', 'label' => 'Emergency Contact2 Person'],
            ['name' => 'emergency_contact2_relationship', 'label' => 'Emergency Contact2 Relationship'],
            ['name' => 'emergency_contact2', 'label' => 'Emergency Contact2'],
            ['name' => 'home_address', 'label' => 'Home Address'],
            ['name' => 'current_address', 'label' => 'Current Address'],
            ['name' => 'job_description', 'label' => 'Job Description'],
            ['name' => 'probation_period', 'label' => 'Probation Period'],
            ['name' => 'passport_no', 'label' => 'Passport No'],
            ['name' => 'passport_issue', 'label' => 'Passport Issue Date'],
            ['name' => 'passport_expiry', 'label' => 'Passport Expiry Date'],
            ['name' => 'passport_copy', 'label' => 'Passport Copy'],
            ['name' => 'national_id_no', 'label' => 'National Id No'],
            ['name' => 'national_id_issue', 'label' => 'National ID Issue Date'],
            ['name' => 'national_id_expiry', 'label' => 'National Id Expiry Date'],
            ['name' => 'national_id_copy', 'label' => 'National Id Copy'],
            ['name' => 'labour_card_no', 'label' => 'Labour Card No'],
            ['name' => 'labour_card_issue', 'label' => 'Labour Card Issue Date'],
            ['name' => 'labour_card_expiry', 'label' => 'Labour Card Expiry Date'],
            ['name' => 'labour_card_copy', 'label' => 'Labour Card Copy'],
            ['name' => 'license_no', 'label' => 'Driving License No'],
            ['name' => 'license_issue', 'label' => 'Driving License Issue Date'],
            ['name' => 'license_expiry', 'label' => 'Driving License Expiry Date'],
            ['name' => 'license_copy', 'label' => 'Driving License Copy'],
            ['name' => 'visa_no', 'label' => 'Visa No'],
            ['name' => 'visa_issue', 'label' => 'Visa Issue Date'],
            ['name' => 'visa_expiry', 'label' => 'Visa Expiry Date'],
            ['name' => 'visa_copy', 'label' => 'Visa Copy'],
            ['name' => 'labour_contract_profession', 'label' => 'Labour Contract Profession'],
            ['name' => 'labour_contract_issue', 'label' => 'Labour Contract Issue Date'],
            ['name' => 'labour_contract_expiry', 'label' => 'Labour Contract Expiry Date'],
            ['name' => 'labour_contract_copy', 'label' => 'Labour Contract Copy'],
            ['name' => 'policy_no', 'label' => 'Insurance Policy No'],
            ['name' => 'policy_issue', 'label' => 'Insurance Policy Issue'],
            ['name' => 'policy_expiry', 'label' => 'Insurance Policy Expiry'],
            ['name' => 'policy_copy', 'label' => 'Insurance Policy Copy'],
            ['name' => 'other_docs', 'label' => 'Other Docs'],
            ['name' => 'educations', 'label' => 'Educations'],
            ['name' => 'work_experience', 'label' => 'Work Experience'],
            ['name' => 'resume', 'label' => 'CV/Resume'],
        ];


        $regions = Region::all()->keyBy('short_name');

        foreach ($fields as $fieldData) {
            $field = EmployeeFields::updateOrCreate(['name' => $fieldData['name']], ['label' => $fieldData['label']]);

            foreach ($regions as  $region) {
                $field->regions()->attach($region->id, [
                    'is_visible' => true, // Or based on logic
                    'is_required' => false, // AU's DOB is optional
                ]);
            }
        }
    }
}
