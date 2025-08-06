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
            'type' => 'self',
            'is_active' => true,
            'is_default' => true,
            'sort_order' => 1
        ]);

        // Create Manager Assessment Template
        $managerAssessmentTemplate = ReviewTemplate::create([
            'name' => 'Manager Assessment Template',
            'description' => 'Manager assessment template for evaluating employee performance and development',
            'type' => 'manager',
            'is_active' => true,
            'is_default' => true,
            'sort_order' => 2
        ]);

        // Create Peer Feedback Template
        $peerFeedbackTemplate = ReviewTemplate::create([
            'name' => 'Peer Feedback Template',
            'description' => 'Peer feedback template for 360-degree performance reviews',
            'type' => 'peer',
            'is_active' => true,
            'is_default' => true,
            'sort_order' => 3
        ]);

        // Create Customer Feedback Template
        $customerFeedbackTemplate = ReviewTemplate::create([
            'name' => 'Internal Customer Feedback Template',
            'description' => 'Internal customer feedback template for cross-departmental collaboration assessment',
            'type' => 'internal-customer',
            'is_active' => true,
            'is_default' => true,
            'sort_order' => 4
        ]);

        // Create Direct Report Feedback Template
        $directReportFeedbackTemplate = ReviewTemplate::create([
            'name' => 'Direct Report Feedback Template',
            'description' => 'Direct report feedback template for cross-managerial collaboration assessment',
            'type' => 'direct-report',
            'is_active' => true,
            'is_default' => true,
            'sort_order' => 4
        ]);

        // Define categories and criteria for each template
        $this->createJobSpecificPerformanceCategory($selfAssessmentTemplate);
        $this->createJobSpecificPerformanceCategory($managerAssessmentTemplate);
        $this->createJobSpecificPerformanceCategory($peerFeedbackTemplate);

        $this->createProfessionalBehaviorsCategory($selfAssessmentTemplate);
        $this->createProfessionalBehaviorsCategory($managerAssessmentTemplate);
        $this->createProfessionalBehaviorsCategory($peerFeedbackTemplate);

        $this->createCompanyValuesCategory($selfAssessmentTemplate);
        $this->createCompanyValuesCategory($managerAssessmentTemplate);
        $this->createCompanyValuesCategory($peerFeedbackTemplate);

        $this->createLeadershipBehaviorsCategory($selfAssessmentTemplate);
        $this->createLeadershipBehaviorsCategory($managerAssessmentTemplate);
        $this->createLeadershipBehaviorsCategory($directReportFeedbackTemplate);

        // Simplified categories for peer and customer feedback
        $this->createPeerFeedbackCategories($peerFeedbackTemplate);
        $this->createCustomerFeedbackCategories($customerFeedbackTemplate);
        $this->createDirectReportFeedbackCategories($directReportFeedbackTemplate);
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
                'sort_order' => 1
            ],
            [
                'criteria_name' => 'Quality of Work',
                'criteria_description' => 'Produces work that meets or exceeds quality standards with attention to detail and accuracy',
                'sort_order' => 2
            ],
            [
                'criteria_name' => 'Productivity & Efficiency',
                'criteria_description' => 'Manages workload effectively and completes tasks within expected timeframes',
                'sort_order' => 3
            ],
            [
                'criteria_name' => 'Problem-Solving',
                'criteria_description' => 'Identifies issues, analyzes problems, and develops effective solutions',
                'sort_order' => 4
            ],
            [
                'criteria_name' => 'Innovation & Creativity',
                'criteria_description' => 'Brings new ideas and creative approaches to work challenges and improvements',
                'sort_order' => 5
            ],
            [
                'criteria_name' => 'Specific Comments',
                'criteria_description' => 'If any other comments',
                'sort_order' => 6
            ]
        ];

        foreach ($criteria as $criteriaData) {
            ReviewTemplateCriteria::create([
                'category_id' => $category->id,
                'criteria_name' => $criteriaData['criteria_name'],
                'criteria_description' => $criteriaData['criteria_description'],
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
                'sort_order' => 1
            ],
            [
                'criteria_name' => 'Teamwork & Collaboration',
                'criteria_description' => 'Works effectively with others, shares knowledge, and contributes to team success',
                'sort_order' => 2
            ],
            [
                'criteria_name' => 'Productivity & Efficiency',
                'criteria_description' => 'Manages time and resources effectively to achieve optimal results',
                'sort_order' => 3
            ],
            [
                'criteria_name' => 'Problem-Solving',
                'criteria_description' => 'Approaches challenges systematically and develops practical solutions',
                'sort_order' => 4
            ],
            [
                'criteria_name' => 'Innovation & Creativity',
                'criteria_description' => 'Demonstrates creative thinking and contributes innovative ideas for improvement',
                'sort_order' => 5
            ],
            [
                'criteria_name' => 'Specific Comments',
                'criteria_description' => 'If any other comments',
                'sort_order' => 6
            ]
        ];

        foreach ($criteria as $criteriaData) {
            ReviewTemplateCriteria::create([
                'category_id' => $category->id,
                'criteria_name' => $criteriaData['criteria_name'],
                'criteria_description' => $criteriaData['criteria_description'],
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
                'sort_order' => 1
            ],
            [
                'criteria_name' => 'Decision making',
                'criteria_description' => 'Makes informed and timely decisions, considering both short-term and long-term impacts, and involves the team when appropriate.',
                'sort_order' => 2
            ],
            [
                'criteria_name' => 'Delegation',
                'criteria_description' => 'Delegates tasks effectively, ensuring resources are utilized efficiently and the team is empowered to take ownership of their responsibilities.',
                'sort_order' => 3
            ],
            [
                'criteria_name' => 'Development of Others',
                'criteria_description' => 'Supports the growth and development of team members, providing guidance, feedback, and opportunities for professional advancement.',
                'sort_order' => 4
            ],
            [
                'criteria_name' => 'Strategic Thinking',
                'criteria_description' => 'Demonstrates a forward-thinking approach by identifying opportunities for innovation and improvement, aligning actions with long-term goals.',
                'sort_order' => 5
            ],
            [
                'criteria_name' => 'Specific Comments',
                'criteria_description' => 'If any other comments',
                'sort_order' => 6
            ]

        ];


        foreach ($criteria as $criteriaData) {
            ReviewTemplateCriteria::create([
                'category_id' => $category->id,
                'criteria_name' => $criteriaData['criteria_name'],
                'criteria_description' => $criteriaData['criteria_description'],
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
                'sort_order' => 1
            ],
            [
                'criteria_name' => 'Safety Standards Adherence',
                'criteria_description' => 'Consistently follows safety protocols and promotes a safe working environment',
                'sort_order' => 2
            ],
            [
                'criteria_name' => 'Quality Focus',
                'criteria_description' => 'Maintains high standards, attention to detail, and commitment to excellence',
                'sort_order' => 3
            ],
            [
                'criteria_name' => 'Professional Excellence',
                'criteria_description' => 'Demonstrates professionalism, integrity, and commitment to continuous improvement',
                'sort_order' => 4
            ],
            [
                'criteria_name' => 'Customer Focus',
                'criteria_description' => 'Prioritizes customer needs and delivers exceptional service and support',
                'sort_order' => 5
            ],
            [
                'criteria_name' => 'Specific Comments',
                'criteria_description' => 'If any other comments',
                'sort_order' => 6
            ]
        ];

        foreach ($criteria as $criteriaData) {
            ReviewTemplateCriteria::create([
                'category_id' => $category->id,
                'criteria_name' => $criteriaData['criteria_name'],
                'criteria_description' => $criteriaData['criteria_description'],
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
            'category_name' => 'Peer Feedback Questions',
            'category_description' => 'Evaluation of collaboration and professional interactions with peers',
            'sort_order' => 1,
            'is_required' => true
        ]);

        $criteria = [
            [
                'criteria_name' => 'Key Strengths',
                'criteria_description' => 'What are {{employee_name}} key strengths in their current role?',
                'sort_order' => 1
            ],
            [
                'criteria_name' => 'Key areas',
                'criteria_description' => 'In what areas could {{employee_name}} improve their performance?',
                'sort_order' => 2
            ],
            [
                'criteria_name' => 'Communication & Collaboration',
                'criteria_description' => 'How effectively does {{employee_name}} collaborate with team members?',
                'sort_order' => 3
            ],
            [
                'criteria_name' => 'Knowledge Sharing',
                'criteria_description' => 'What specific examples can you provide of {{employee_name}} contributions?',
                'sort_order' => 4
            ],
            [
                'criteria_name' => 'Additional Comments',
                'criteria_description' => 'Any additional comments or suggestions?',
                'sort_order' => 5
            ]

        ];

        foreach ($criteria as $criteriaData) {
            ReviewTemplateCriteria::create([
                'category_id' => $category->id,
                'criteria_name' => $criteriaData['criteria_name'],
                'criteria_description' => $criteriaData['criteria_description'],
                'sort_order' => $criteriaData['sort_order'],
                'is_required' => false,
                'allows_comments' => true
            ]);
        }
    }

    private function createCustomerFeedbackCategories($template)
    {
        $category = ReviewTemplateCategory::create([
            'template_id' => $template->id,
            'category_name' => 'Internal Customer Feedback Questions',
            'category_description' => 'Evaluation of service quality and support provided to internal customers',
            'sort_order' => 1,
            'is_required' => true
        ]);

        $criteria = [
            [
                'criteria_name' => 'Meet Requirements',
                'criteria_description' => 'How well does {{employee_name}} meet your department\'s needs and requirements?',
                'sort_order' => 1
            ],
            [
                'criteria_name' => 'Work deliverables',
                'criteria_description' => 'What is the quality of {{employee_name}} work deliverables?',
                'sort_order' => 2
            ],
            [
                'criteria_name' => 'Responsiveness',
                'criteria_description' => 'How responsive is {{employee_name}} to requests and deadlines?',
                'sort_order' => 3
            ],
            [
                'criteria_name' => 'Improving Suggestions',
                'criteria_description' => 'Any suggestions for improving collaboration with {{employee_name}}?',
                'sort_order' => 4
            ],
            [
                'criteria_name' => 'Additional Comments',
                'criteria_description' => 'Any additional comments or suggestions?',
                'sort_order' => 5
            ]
        ];

        foreach ($criteria as $criteriaData) {
            ReviewTemplateCriteria::create([
                'category_id' => $category->id,
                'criteria_name' => $criteriaData['criteria_name'],
                'criteria_description' => $criteriaData['criteria_description'],
                'sort_order' => $criteriaData['sort_order'],
                'is_required' => false,
                'allows_comments' => true
            ]);
        }
    }
    private function createDirectReportFeedbackCategories($template)
    {
        $category = ReviewTemplateCategory::create([
            'template_id' => $template->id,
            'category_name' => 'Direct Report Feedback Questions',
            'category_description' => 'Evaluation of service quality and support provided to managerial assessment',
            'sort_order' => 1,
            'is_required' => true
        ]);

        $criteria = [
            [
                'criteria_name' => 'Meet Requirements',
                'criteria_description' => 'How effectively does {{employee_name}} communicate expectations and provide direction?',
                'sort_order' => 1
            ],
            [
                'criteria_name' => 'Professional Development',
                'criteria_description' => 'How well does {{employee_name}} support your professional development?',
                'sort_order' => 2
            ],
            [
                'criteria_name' => 'Leadership strengths',
                'criteria_description' => 'What leadership strengths does {{employee_name}} demonstrate?',
                'sort_order' => 3
            ],
            [
                'criteria_name' => 'Improving Areas',
                'criteria_description' => 'What areas of leadership could {{employee_name}} improve?',
                'sort_order' => 4
            ],
            [
                'criteria_name' => 'Approaching Behaviour',
                'criteria_description' => 'Do you feel comfortable approaching {{employee_name}} with questions or concerns?',
                'sort_order' => 5
            ],
            [
                'criteria_name' => 'Additional Comments',
                'criteria_description' => 'Any additional comments or suggestions?',
                'sort_order' => 5
            ]
        ];

        foreach ($criteria as $criteriaData) {
            ReviewTemplateCriteria::create([
                'category_id' => $category->id,
                'criteria_name' => $criteriaData['criteria_name'],
                'criteria_description' => $criteriaData['criteria_description'],
                'sort_order' => $criteriaData['sort_order'],
                'is_required' => false,
                'allows_comments' => true
            ]);
        }
    }
}
