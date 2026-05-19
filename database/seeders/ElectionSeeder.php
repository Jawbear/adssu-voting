    <?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ElectionSeeder extends Seeder
{
    public function run()
    {
        $elections = [
            [
                'title' => 'SSG General Election 2026-2027',
                'description' => 'Supreme Student Government General Election for Academic Year 2026-2027. Vote for your student leaders who will represent the entire student body.',
                'start_date' => '2026-05-20',
                'end_date' => '2026-05-30',
                'status' => 'active',
                'positions' => [
                    ['title' => 'President', 'candidates' => [
                        ['full_name' => 'Maria Santos Cruz', 'party' => 'Laban sa Estudyante', 'platform' => 'Free printing services, extended library hours, and mental health programs.'],
                        ['full_name' => 'Juan Carlos Reyes', 'party' => 'Alyansa ng Kabataan', 'platform' => 'Scholarship expansion, campus WiFi upgrade, and student employment opportunities.'],
                        ['full_name' => 'Angela Marie Diaz', 'party' => 'Bagong Pag-asa', 'platform' => 'Transparent student fund management and regular accountability reports.'],
                    ]],
                    ['title' => 'Vice President', 'candidates' => [
                        ['full_name' => 'Mark Anthony Lim', 'party' => 'Laban sa Estudyante', 'platform' => 'Academic support programs and tutorial services for all courses.'],
                        ['full_name' => 'Patricia Mae Garcia', 'party' => 'Alyansa ng Kabataan', 'platform' => 'Student wellness center and counseling services.'],
                    ]],
                    ['title' => 'Secretary', 'candidates' => [
                        ['full_name' => 'Christine Joy Navarro', 'party' => 'Laban sa Estudyante', 'platform' => 'Digitized student records and transparent meeting minutes.'],
                        ['full_name' => 'Roel James Mendoza', 'party' => 'Bagong Pag-asa', 'platform' => 'Online document request system and fast-track processing.'],
                    ]],
                    ['title' => 'Treasurer', 'candidates' => [
                        ['full_name' => 'Diana Rose Villanueva', 'party' => 'Alyansa ng Kabataan', 'platform' => 'Monthly financial reports and student fund transparency.'],
                        ['full_name' => 'Carlo Miguel Torres', 'party' => 'Laban sa Estudyante', 'platform' => 'Budget allocation for student activities and organizations.'],
                    ]],
                    ['title' => 'Auditor', 'candidates' => [
                        ['full_name' => 'Jasmine Faith Ramos', 'party' => 'Bagong Pag-asa', 'platform' => 'Regular auditing of student fund expenses.'],
                        ['full_name' => 'Kevin Paul Aquino', 'party' => 'Alyansa ng Kabataan', 'platform' => 'Strict financial accountability and anti-corruption measures.'],
                    ]],
                ],
            ],
            [
                'title' => 'College of Education Student Council 2026',
                'description' => 'Student Council Election for the College of Education. Only COE students are eligible to vote.',
                'start_date' => '2026-05-18',
                'end_date' => '2026-05-25',
                'status' => 'active',
                'positions' => [
                    ['title' => 'President', 'candidates' => [
                        ['full_name' => 'Michelle Anne Salazar', 'party' => 'Guro ng Kinabukasan', 'platform' => 'Practice teaching support and resource center.'],
                        ['full_name' => 'Robert John Castillo', 'party' => 'Edukasyon Muna', 'platform' => 'Review materials library and board exam preparation seminars.'],
                    ]],
                    ['title' => 'Vice President', 'candidates' => [
                        ['full_name' => 'Lovely Grace Tan', 'party' => 'Guro ng Kinabukasan', 'platform' => 'Student teaching partnership programs.'],
                        ['full_name' => 'Benedict Cruz', 'party' => 'Edukasyon Muna', 'platform' => 'Modernized classroom equipment and technology integration.'],
                    ]],
                ],
            ],
            [
                'title' => 'College of Engineering Student Council 2026',
                'description' => 'Engineering Student Council Election. Open to all engineering program students.',
                'start_date' => '2026-06-01',
                'end_date' => '2026-06-07',
                'status' => 'pending',
                'positions' => [
                    ['title' => 'President', 'candidates' => [
                        ['full_name' => 'Ryan Christopher Ong', 'party' => 'TechForward', 'platform' => 'Innovation hub, 3D printing lab, and industry partnerships.'],
                        ['full_name' => 'Jessica Mae Flores', 'party' => 'Engineer United', 'platform' => 'Board exam review center and alumni mentorship program.'],
                    ]],
                    ['title' => 'Vice President', 'candidates' => [
                        ['full_name' => 'Adrian James Santos', 'party' => 'TechForward', 'platform' => 'Laboratory equipment upgrade and safety improvements.'],
                        ['full_name' => 'Kimberly Ann Rivera', 'party' => 'Engineer United', 'platform' => 'Student project funding and research opportunities.'],
                    ]],
                    ['title' => 'Secretary', 'candidates' => [
                        ['full_name' => 'Lance Matthew Go', 'party' => 'TechForward', 'platform' => 'Digital communication channels and event notifications.'],
                        ['full_name' => 'Alyssa Jane Tan', 'party' => 'Engineer United', 'platform' => 'Organized meeting schedules and transparent proceedings.'],
                    ]],
                ],
            ],
            [
                'title' => 'ADSSU Freshmen Orientation Leader Election',
                'description' => 'Election of student orientation leaders who will guide incoming freshmen during the enrollment period.',
                'start_date' => '2026-06-10',
                'end_date' => '2026-06-15',
                'status' => 'pending',
                'positions' => [
                    ['title' => 'Head Orientation Leader', 'candidates' => [
                        ['full_name' => 'Sophia Marie Lim', 'party' => 'Welcome Committee', 'platform' => 'Friendly campus tours and comprehensive freshmen guide.'],
                        ['full_name' => 'Daniel Patrick Reyes', 'party' => 'Student Ambassadors', 'platform' => 'Peer mentoring system and freshmen buddy program.'],
                    ]],
                    ['title' => 'Assistant Leader', 'candidates' => [
                        ['full_name' => 'Tracy Anne Bautista', 'party' => 'Welcome Committee', 'platform' => 'Social integration events and icebreaker activities.'],
                        ['full_name' => 'Jerico Paul Manalo', 'party' => 'Student Ambassadors', 'platform' => 'Online freshmen orientation portal and FAQ system.'],
                    ]],
                ],
            ],
            [
                'title' => 'College of Arts and Sciences Council 2026',
                'description' => 'Student council election for the College of Arts and Sciences programs.',
                'start_date' => '2026-05-22',
                'end_date' => '2026-05-28',
                'status' => 'active',
                'positions' => [
                    ['title' => 'President', 'candidates' => [
                        ['full_name' => 'Hannah Grace Reyes', 'party' => 'Siyensya at Sining', 'platform' => 'Research grants for students and interdisciplinary collaboration.'],
                        ['full_name' => 'Marcus Lee Tan', 'party' => 'Liberal Arts Alliance', 'platform' => 'Cultural events, art exhibits, and science fairs.'],
                    ]],
                    ['title' => 'Vice President', 'candidates' => [
                        ['full_name' => 'Bianca Marie Santos', 'party' => 'Siyensya at Sining', 'platform' => 'Laboratory access improvements and study group spaces.'],
                        ['full_name' => 'Paulo Miguel Cruz', 'party' => 'Liberal Arts Alliance', 'platform' => 'Student journal publication and academic competitions.'],
                    ]],
                ],
            ],
            [
                'title' => 'SSG Mid-Year Special Election',
                'description' => 'Special election to fill vacant SSG senator positions for the remaining academic year.',
                'start_date' => '2026-03-01',
                'end_date' => '2026-03-05',
                'status' => 'closed',
                'positions' => [
                    ['title' => 'Senator (Slot 1)', 'candidates' => [
                        ['full_name' => 'Gerald Vincent Uy', 'party' => 'Independent', 'platform' => 'Student rights advocacy and campus safety improvements.'],
                        ['full_name' => 'Rachel Anne Dela Cruz', 'party' => 'Kabataan Partylist', 'platform' => 'Affordable food options in the canteen and student discounts.'],
                    ]],
                    ['title' => 'Senator (Slot 2)', 'candidates' => [
                        ['full_name' => 'Kenneth James Ocampo', 'party' => 'Kabataan Partylist', 'platform' => 'Sports equipment and athletic program support.'],
                        ['full_name' => 'Erin Mae Pascual', 'party' => 'Independent', 'platform' => 'Environmental awareness and campus greening project.'],
                    ]],
                ],
            ],
            [
                'title' => 'College of Business Administration Council 2026',
                'description' => 'Student council election for CBA students. Elect your business college representatives.',
                'start_date' => '2026-05-19',
                'end_date' => '2026-05-26',
                'status' => 'active',
                'positions' => [
                    ['title' => 'President', 'candidates' => [
                        ['full_name' => 'Isabella Joy Fernandez', 'party' => 'Business Leaders', 'platform' => 'Entrepreneurship workshops and startup incubator.'],
                        ['full_name' => 'Rafael Antonio Garcia', 'party' => 'Commerce Circle', 'platform' => 'Industry immersion programs and networking events.'],
                        ['full_name' => 'Camille Rose Hernandez', 'party' => 'Independent', 'platform' => 'Student business funding and practical application of theories.'],
                    ]],
                    ['title' => 'Vice President', 'candidates' => [
                        ['full_name' => 'Lawrence David Reyes', 'party' => 'Business Leaders', 'platform' => 'Case study competitions and business plan contests.'],
                        ['full_name' => 'Nicole Anne Santiago', 'party' => 'Commerce Circle', 'platform' => 'Alumni connections and job placement assistance.'],
                    ]],
                ],
            ],
            [
                'title' => 'ADSSU Supreme Student Government 2025-2026',
                'description' => 'Previous academic year SSG election results. This election has concluded.',
                'start_date' => '2025-05-15',
                'end_date' => '2025-05-22',
                'status' => 'closed',
                'positions' => [
                    ['title' => 'President', 'candidates' => [
                        ['full_name' => 'Alexander James Lim', 'party' => 'Pagbabago Party', 'platform' => 'Student first policy and transparent governance.'],
                        ['full_name' => 'Catherine Rose Mendoza', 'party' => 'Samahan ng Estudyante', 'platform' => 'Free WiFi campus-wide and 24/7 library access.'],
                    ]],
                    ['title' => 'Vice President', 'candidates' => [
                        ['full_name' => 'Emmanuel Joseph Ramos', 'party' => 'Pagbabago Party', 'platform' => 'Academic excellence program and honors incentives.'],
                        ['full_name' => 'Stephanie Anne Cruz', 'party' => 'Samahan ng Estudyante', 'platform' => 'Mental health awareness and counseling services.'],
                    ]],
                ],
            ],
            [
                'title' => 'College of Agriculture Student Council 2026',
                'description' => 'Student council election for College of Agriculture. Farm-to-table advocacy and agricultural innovation.',
                'start_date' => '2026-06-05',
                'end_date' => '2026-06-12',
                'status' => 'pending',
                'positions' => [
                    ['title' => 'President', 'candidates' => [
                        ['full_name' => 'Francis Jerome Villanueva', 'party' => 'Green Revolution', 'platform' => 'Modern farming techniques training and organic garden project.'],
                        ['full_name' => 'Mary Joy Dela Peña', 'party' => 'Agri Youth', 'platform' => 'Farm equipment access and hands-on agricultural research.'],
                    ]],
                    ['title' => 'Vice President', 'candidates' => [
                        ['full_name' => 'Renz Michael Soriano', 'party' => 'Green Revolution', 'platform' => 'Sustainable agriculture workshops and field trip programs.'],
                        ['full_name' => 'Andrea Claire Navarro', 'party' => 'Agri Youth', 'platform' => 'Community outreach to local farmers and extension services.'],
                    ]],
                ],
            ],
            [
                'title' => 'ADSSU Publication Staff Election 2026',
                'description' => 'Election of the official student publication editorial staff for the university newspaper and literary folio.',
                'start_date' => '2026-06-15',
                'end_date' => '2026-06-20',
                'status' => 'pending',
                'positions' => [
                    ['title' => 'Editor-in-Chief', 'candidates' => [
                        ['full_name' => 'Trisha Mae Gonzales', 'party' => 'The Quill Society', 'platform' => 'Digital-first publication and social media presence.'],
                        ['full_name' => 'Joshua Daniel Cruz', 'party' => 'Press Freedom Advocates', 'platform' => 'Investigative journalism and student voice amplification.'],
                    ]],
                    ['title' => 'Managing Editor', 'candidates' => [
                        ['full_name' => 'Kristine Joy Aguilar', 'party' => 'The Quill Society', 'platform' => 'Regular publication schedule and quality content standards.'],
                        ['full_name' => 'Michael Angelo Reyes', 'party' => 'Press Freedom Advocates', 'platform' => 'Writing workshops and journalism training for contributors.'],
                    ]],
                    ['title' => 'Layout Artist', 'candidates' => [
                        ['full_name' => 'Denise Marie Lopez', 'party' => 'The Quill Society', 'platform' => 'Modern design aesthetics and multimedia content.'],
                        ['full_name' => 'Jerome Paul Santos', 'party' => 'Press Freedom Advocates', 'platform' => 'Interactive digital publication and infographic reports.'],
                    ]],
                ],
            ],
        ];

        foreach ($elections as $electionData) {
            $positions = $electionData['positions'];
            unset($electionData['positions']);

            $election = DB::table('elections')->insertGetId(array_merge($electionData, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));

            foreach ($positions as $order => $positionData) {
                $candidates = $positionData['candidates'];

                $positionId = DB::table('positions')->insertGetId([
                    'election_id' => $election,
                    'title' => $positionData['title'],
                    'max_votes' => 1,
                    'display_order' => $order + 1,
                    'created_at' => now(),
                ]);

                foreach ($candidates as $candidateData) {
                    DB::table('candidates')->insert([
                        'position_id' => $positionId,
                        'full_name' => $candidateData['full_name'],
                        'party' => $candidateData['party'],
                        'platform' => $candidateData['platform'],
                        'created_at' => now(),
                    ]);
                }
            }
        }
    }
}
