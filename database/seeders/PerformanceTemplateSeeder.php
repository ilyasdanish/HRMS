<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ReviewTemplate;
use App\Models\ReviewTemplateCategory;
use App\Models\ReviewTemplateCriteria;

class PerformanceTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Self Assessment Template
        $selfAssessmentTemplate = ReviewTemplate::create([
            'name' => 'Employee Self Assessment Template',
            'description' => 'Comprehensive self-assessment template for employees based on company values and performance criteria',
            'type' => 'self_assessment',
            'is_active' => true,
            'is_default' => true,
            'sort_order' => 1
        ]);

        // Create Manager Assessment Template
        $managerAssessmentTemplate = ReviewTemplate::create([
            'name' => 'Manager Assessment Template',
            'description' => 'Manager assessment template for evaluating employee performance and development',
            'type' => 'manager_assessment',
            'is_active' => true,
            'is_default' => true,
            'sort_order' => 2
        ]);

        // Create Peer Feedback Template
        $peerFeedbackTemplate = ReviewTemplate::create([
            'name' => 'Peer Feedback Template',
            'description' => 'Peer feedback template for 360-degree performance reviews',
            'type' => 'peer_feedback',
            'is_active' => true,
            'is_default' => true,
            'sort_order' => 3
        ]);

        // Create Customer Feedback Template
        $customerFeedbackTemplate = ReviewTemplate::create([
            'name' => 'Internal Customer Feedback Template',
            'description' => 'Internal customer feedback template for cross-departmental collaboration assessment',
            'type' => 'customer_feedback',
            'is_active' => true,
            'is_default' => true,
            'sort_order' => 4
        ]);

        // Define categories and criteria for each template
        $this->createJobSpecificPerformanceCategory($selfAssessmentTemplate);
        $this->createJobSpecificPerformanceCategory($managerAssessmentTemplate);

        $this->createProfessionalBehaviorsCategory($selfAssessmentTemplate);
        $this->createProfessionalBehaviorsCategory($managerAssessmentTemplate);

        $this->createCompanyValuesCategory($selfAssessmentTemplate);
        $this->createCompanyValuesCategory($managerAssessmentTemplate);

        $this->createLeadershipBehaviorsCategory($selfAssessmentTemplate);
        $this->createLeadershipBehaviorsCategory($managerAssessmentTemplate);

        // Simplified categories for peer and customer feedback
        $this->createPeerFeedbackCategories($peerFeedbackTemplate);
        $this->createCustomerFeedbackCategories($customerFeedbackTemplate);
    }

    private function createJobSpecificPerformanceCategory($template)
    {
        $category = ReviewTemplateCategory::create([
            'template_id' => $template->id,
            'category_name' => 'Job-Specific Performance',
            'category_description' => 'Evaluation of core job responsibilities and technical competencies',
            'sort_order' => 1,
            'is_required' => true
        ]);

        $criteria = [
            [
                'criteria_name' => 'Technical Skills & Knowledge',
                'criteria_description' => 'Demonstrates required technical knowledge and applies it effectively to complete job responsibilities',
                'rating_scale_description' => '1=Below Expectations, 2=Needs Improvement, 3=Meets Expectations, 4=Exceeds Expectations, 5=Outstanding',
                'sort_order' => 1
            ],
            [
                'criteria_name' => 'Quality of Work',
                'criteria_description' => 'Produces work that meets or exceeds quality standards with attention to detail and accuracy',
                'rating_scale_description' => '1=Below Expectations, 2=Needs Improvement, 3=Meets Expectations, 4=Exceeds Expectations, 5=Outstanding',
                'sort_order' => 2
            ],
            [
                'criteria_name' => 'Productivity & Efficiency',
                'criteria_description' => 'Manages workload effectively and completes tasks within expected timeframes',
                'rating_scale_description' => '1=Below Expectations, 2=Needs Improvement, 3=Meets Expectations, 4=Exceeds Expectations, 5=Outstanding',
                'sort_order' => 3
            ],
            [
                'criteria_name' => 'Problem-Solving',
                'criteria_description' => 'Identifies issues, analyzes problems, and develops effective solutions',
                'rating_scale_description' => '1=Below Expectations, 2=Needs Improvement, 3=Meets Expectations, 4=Exceeds Expectations, 5=Outstanding',
                'sort_order' => 4
            ],
            [
                'criteria_name' => 'Innovation & Creativity',
                'criteria_description' => 'Brings new ideas and creative approaches to work challenges and improvements',
                'rating_scale_description' => '1=Below Expectations, 2=Needs Improvement, 3=Meets Expectations, 4=Exceeds Expectations, 5=Outstanding',
                'sort_order' => 5
            ]
        ];

        foreach ($criteria as $criteriaData) {
            ReviewTemplateCriteria::create([
                'category_id' => $category->id,
                'criteria_name' => $criteriaData['criteria_name'],
                'criteria_description' => $criteriaData['criteria_description'],
                'rating_scale_description' => $criteriaData['rating_scale_description'],
                'sort_order' => $criteriaData['sort_order'],
                'is_required' => true,
                'allows_comments' => true
            ]);
        }
    }

    private function createProfessionalBehaviorsCategory($template)
    {
        $category = ReviewTemplateCategory::create([
            'template_id' => $template->id,
            'category_name' => 'Professional Behaviors',
            'category_description' => 'Assessment of professional conduct and interpersonal skills',
            'sort_order' => 2,
            'is_required' => true
        ]);

        $criteria = [
            [
                'criteria_name' => 'Communication Skills',
                'criteria_description' => 'Communicates clearly and effectively with colleagues, clients, and stakeholders',
                'rating_scale_description' => '1=Below Expectations, 2=Needs Improvement, 3=Meets Expectations, 4=Exceeds Expectations, 5=Outstanding',
                'sort_order' => 1
            ],
            [
                'criteria_name' => 'Teamwork & Collaboration',
                'criteria_description' => 'Works effectively with others, shares knowledge, and contributes to team success',
                'rating_scale_description' => '1=Below Expectations, 2=Needs Improvement, 3=Meets Expectations, 4=Exceeds Expectations, 5=Outstanding',
                'sort_order' => 2
            ],
            [
                'criteria_name' => 'Productivity & Efficiency',
                'criteria_description' => 'Manages time and resources effectively to achieve optimal results',
                'rating_scale_description' => '1=Below Expectations, 2=Needs Improvement, 3=Meets Expectations, 4=Exceeds Expectations, 5=Outstanding',
                'sort_order' => 3
            ],
            [
                'criteria_name' => 'Problem-Solving',
                'criteria_description' => 'Approaches challenges systematically and develops practical solutions',
                'rating_scale_description' => '1=Below Expectations, 2=Needs Improvement, 3=Meets Expectations, 4=Exceeds Expectations, 5=Outstanding',
                'sort_order' => 4
            ],
            [
                'criteria_name' => 'Innovation & Creativity',
                'criteria_description' => 'Demonstrates creative thinking and contributes innovative ideas for improvement',
                'rating_scale_description' => '1=Below Expectations, 2=Needs Improvement, 3=Meets Expectations, 4=Exceeds Expectations, 5=Outstanding',
                'sort_order' => 5
            ]
        ];

        foreach ($criteria as $criteriaData) {
            ReviewTemplateCriteria::create([
                'category_id' => $category->id,
                'criteria_name' => $criteriaData['criteria_name'],
                'criteria_description' => $criteriaData['criteria_description'],
                'rating_scale_description' => $criteriaData['rating_scale_description'],
                'sort_order' => $criteriaData['sort_order'],
                'is_required' => true,
                'allows_comments' => true
            ]);
        }
    }

    private function createLeadershipBehaviorsCategory($template)
    {
        $category = ReviewTemplateCategory::create([
            'template_id' => $template->id,
            'category_name' => 'Leadership Behaviors',
            'category_description' => 'Assessment of leadership conduct and interpersonal skills',
            'sort_order' => 2,
            'is_required' => false
        ]);

        $criteria = [
            [
                'criteria_name' => 'Team management',
                'criteria_description' => 'Effectively leads and motivates a team, fostering collaboration and clear communication among team members.',
                'rating_scale_description' => '1=Below Expectations, 2=Needs Improvement, 3=Meets Expectations, 4=Exceeds Expectations, 5=Outstanding',
                'sort_order' => 1
            ],
            [
                'criteria_name' => 'Decision making',
                'criteria_description' => 'Makes informed and timely decisions, considering both short-term and long-term impacts, and involves the team when appropriate.',
                'rating_scale_description' => '1=Below Expectations, 2=Needs Improvement, 3=Meets Expectations, 4=Exceeds Expectations, 5=Outstanding',
                'sort_order' => 2
            ],
            [
                'criteria_name' => 'Delegation',
                'criteria_description' => 'Delegates tasks effectively, ensuring resources are utilized efficiently and the team is empowered to take ownership of their responsibilities.',
                'rating_scale_description' => '1=Below Expectations, 2=Needs Improvement, 3=Meets Expectations, 4=Exceeds Expectations, 5=Outstanding',
                'sort_order' => 3
            ],
            [
                'criteria_name' => 'Development of Others',
                'criteria_description' => 'Supports the growth and development of team members, providing guidance, feedback, and opportunities for professional advancement.',
                'rating_scale_description' => '1=Below Expectations, 2=Needs Improvement, 3=Meets Expectations, 4=Exceeds Expectations, 5=Outstanding',
                'sort_order' => 4
            ],
            [
                'criteria_name' => 'Strategic Thinking',
                'criteria_description' => 'Demonstrates a forward-thinking approach by identifying opportunities for innovation and improvement, aligning actions with long-term goals.',
                'rating_scale_description' => '1=Below Expectations, 2=Needs Improvement, 3=Meets Expectations, 4=Exceeds Expectations, 5=Outstanding',
                'sort_order' => 5
            ]
        ];


        foreach ($criteria as $criteriaData) {
            ReviewTemplateCriteria::create([
                'category_id' => $category->id,
                'criteria_name' => $criteriaData['criteria_name'],
                'criteria_description' => $criteriaData['criteria_description'],
                'rating_scale_description' => $criteriaData['rating_scale_description'],
                'sort_order' => $criteriaData['sort_order'],
                'is_required' => true,
                'allows_comments' => true
            ]);
        }
    }

    private function createCompanyValuesCategory($template)
    {
        $category = ReviewTemplateCategory::create([
            'template_id' => $template->id,
            'category_name' => 'Company Values & Culture Alignment',
            'category_description' => 'Assessment of alignment with company core values and organizational culture',
            'sort_order' => 3,
            'is_required' => true
        ]);

        $criteria = [
            [
                'criteria_name' => 'Technical Innovation',
                'criteria_description' => 'Embraces new technologies, drives innovation, and contributes to technical advancement',
                'rating_scale_description' => '1=Below Expectations, 2=Needs Improvement, 3=Meets Expectations, 4=Exceeds Expectations, 5=Outstanding',
                'sort_order' => 1
            ],
            [
                'criteria_name' => 'Safety Standards Adherence',
                'criteria_description' => 'Consistently follows safety protocols and promotes a safe working environment',
                'rating_scale_description' => '1=Below Expectations, 2=Needs Improvement, 3=Meets Expectations, 4=Exceeds Expectations, 5=Outstanding',
                'sort_order' => 2
            ],
            [
                'criteria_name' => 'Quality Focus',
                'criteria_description' => 'Maintains high standards, attention to detail, and commitment to excellence',
                'rating_scale_description' => '1=Below Expectations, 2=Needs Improvement, 3=Meets Expectations, 4=Exceeds Expectations, 5=Outstanding',
                'sort_order' => 3
            ],
            [
                'criteria_name' => 'Professional Excellence',
                'criteria_description' => 'Demonstrates professionalism, integrity, and commitment to continuous improvement',
                'rating_scale_description' => '1=Below Expectations, 2=Needs Improvement, 3=Meets Expectations, 4=Exceeds Expectations, 5=Outstanding',
                'sort_order' => 4
            ],
            [
                'criteria_name' => 'Customer Focus',
                'criteria_description' => 'Prioritizes customer needs and delivers exceptional service and support',
                'rating_scale_description' => '1=Below Expectations, 2=Needs Improvement, 3=Meets Expectations, 4=Exceeds Expectations, 5=Outstanding',
                'sort_order' => 5
            ]
        ];

        foreach ($criteria as $criteriaData) {
            ReviewTemplateCriteria::create([
                'category_id' => $category->id,
                'criteria_name' => $criteriaData['criteria_name'],
                'criteria_description' => $criteriaData['criteria_description'],
                'rating_scale_description' => $criteriaData['rating_scale_description'],
                'sort_order' => $criteriaData['sort_order'],
                'is_required' => true,
                'allows_comments' => true
            ]);
        }
    }

    private function createPeerFeedbackCategories($template)
    {
        $category = ReviewTemplateCategory::create([
            'template_id' => $template->id,
            'category_name' => 'Peer Collaboration Assessment',
            'category_description' => 'Evaluation of collaboration and professional interactions with peers',
            'sort_order' => 1,
            'is_required' => true
        ]);

        $criteria = [
            [
                'criteria_name' => 'Communication & Collaboration',
                'criteria_description' => 'How effectively does this person communicate and collaborate with team members?',
                'rating_scale_description' => '1=Poor, 2=Fair, 3=Good, 4=Very Good, 5=Excellent',
                'sort_order' => 1
            ],
            [
                'criteria_name' => 'Teamwork & Support',
                'criteria_description' => 'How well does this person support team goals and assist colleagues?',
                'rating_scale_description' => '1=Poor, 2=Fair, 3=Good, 4=Very Good, 5=Excellent',
                'sort_order' => 2
            ],
            [
                'criteria_name' => 'Knowledge Sharing',
                'criteria_description' => 'How willing is this person to share knowledge and help others learn?',
                'rating_scale_description' => '1=Poor, 2=Fair, 3=Good, 4=Very Good, 5=Excellent',
                'sort_order' => 3
            ],
            [
                'criteria_name' => 'Professional Conduct',
                'criteria_description' => 'How would you rate this person\'s professionalism and work ethics?',
                'rating_scale_description' => '1=Poor, 2=Fair, 3=Good, 4=Very Good, 5=Excellent',
                'sort_order' => 4
            ]
        ];

        foreach ($criteria as $criteriaData) {
            ReviewTemplateCriteria::create([
                'category_id' => $category->id,
                'criteria_name' => $criteriaData['criteria_name'],
                'criteria_description' => $criteriaData['criteria_description'],
                'rating_scale_description' => $criteriaData['rating_scale_description'],
                'sort_order' => $criteriaData['sort_order'],
                'is_required' => true,
                'allows_comments' => true
            ]);
        }
    }

    private function createCustomerFeedbackCategories($template)
    {
        $category = ReviewTemplateCategory::create([
            'template_id' => $template->id,
            'category_name' => 'Internal Customer Service Assessment',
            'category_description' => 'Evaluation of service quality and support provided to internal customers',
            'sort_order' => 1,
            'is_required' => true
        ]);

        $criteria = [
            [
                'criteria_name' => 'Service Quality',
                'criteria_description' => 'How would you rate the quality of service/support provided by this person?',
                'rating_scale_description' => '1=Poor, 2=Fair, 3=Good, 4=Very Good, 5=Excellent',
                'sort_order' => 1
            ],
            [
                'criteria_name' => 'Responsiveness',
                'criteria_description' => 'How responsive is this person to your requests and needs?',
                'rating_scale_description' => '1=Poor, 2=Fair, 3=Good, 4=Very Good, 5=Excellent',
                'sort_order' => 2
            ],
            [
                'criteria_name' => 'Communication Effectiveness',
                'criteria_description' => 'How effectively does this person communicate with you about work-related matters?',
                'rating_scale_description' => '1=Poor, 2=Fair, 3=Good, 4=Very Good, 5=Excellent',
                'sort_order' => 3
            ],
            [
                'criteria_name' => 'Problem Resolution',
                'criteria_description' => 'How well does this person help resolve issues or challenges you encounter?',
                'rating_scale_description' => '1=Poor, 2=Fair, 3=Good, 4=Very Good, 5=Excellent',
                'sort_order' => 4
            ]
        ];

        foreach ($criteria as $criteriaData) {
            ReviewTemplateCriteria::create([
                'category_id' => $category->id,
                'criteria_name' => $criteriaData['criteria_name'],
                'criteria_description' => $criteriaData['criteria_description'],
                'rating_scale_description' => $criteriaData['rating_scale_description'],
                'sort_order' => $criteriaData['sort_order'],
                'is_required' => true,
                'allows_comments' => true
            ]);
        }
    }
}
