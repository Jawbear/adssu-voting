<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Users
        DB::table('users')->insert([
            ['username' => 'superadmin', 'password' => Hash::make('admin123'), 'full_name' => 'System Administrator', 'email' => 'admin@voting.com', 'student_id' => null, 'role' => 'super_admin', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['username' => 'admin', 'password' => Hash::make('admin123'), 'full_name' => 'Election Officer', 'email' => 'officer@voting.com', 'student_id' => null, 'role' => 'admin', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['username' => 'voter1', 'password' => Hash::make('voter123'), 'full_name' => 'Juan Dela Cruz', 'email' => 'juan@student.com', 'student_id' => null, 'role' => 'voter', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['username' => 'voter2', 'password' => Hash::make('voter123'), 'full_name' => 'Maria Santos', 'email' => 'maria@student.com', 'student_id' => null, 'role' => 'voter', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['username' => 'voter3', 'password' => Hash::make('voter123'), 'full_name' => 'Pedro Reyes', 'email' => 'pedro@student.com', 'student_id' => null, 'role' => 'voter', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Election
        DB::table('elections')->insert([
            ['title' => 'Student Council Election 2026', 'description' => 'Annual student council election for academic year 2026-2027', 'start_date' => '2026-04-01', 'end_date' => '2026-04-15', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Positions
        DB::table('positions')->insert([
            ['election_id' => 1, 'title' => 'President', 'description' => 'Head of the Student Council', 'max_votes' => 1, 'display_order' => 1, 'created_at' => now()],
            ['election_id' => 1, 'title' => 'Vice President', 'description' => 'Second in command of the Student Council', 'max_votes' => 1, 'display_order' => 2, 'created_at' => now()],
            ['election_id' => 1, 'title' => 'Secretary', 'description' => 'Records and documentation officer', 'max_votes' => 1, 'display_order' => 3, 'created_at' => now()],
            ['election_id' => 1, 'title' => 'Treasurer', 'description' => 'Financial officer of the council', 'max_votes' => 1, 'display_order' => 4, 'created_at' => now()],
        ]);

        // Candidates
        DB::table('candidates')->insert([
            // President
            ['position_id' => 1, 'full_name' => 'John Smith', 'party' => 'Unity Party', 'platform' => 'Better campus facilities and student welfare programs', 'photo_url' => null, 'created_at' => now()],
            ['position_id' => 1, 'full_name' => 'Jane Doe', 'party' => 'Progress Party', 'platform' => 'Academic excellence and scholarship programs', 'photo_url' => null, 'created_at' => now()],
            // Vice President
            ['position_id' => 2, 'full_name' => 'Mike Johnson', 'party' => 'Unity Party', 'platform' => 'Student activities and engagement', 'photo_url' => null, 'created_at' => now()],
            ['position_id' => 2, 'full_name' => 'Sarah Williams', 'party' => 'Progress Party', 'platform' => 'Mental health awareness and support', 'photo_url' => null, 'created_at' => now()],
            // Secretary
            ['position_id' => 3, 'full_name' => 'Emily Brown', 'party' => 'Unity Party', 'platform' => 'Transparent documentation and communication', 'photo_url' => null, 'created_at' => now()],
            ['position_id' => 3, 'full_name' => 'David Lee', 'party' => 'Progress Party', 'platform' => 'Digital transformation of records', 'photo_url' => null, 'created_at' => now()],
            // Treasurer
            ['position_id' => 4, 'full_name' => 'Chris Garcia', 'party' => 'Unity Party', 'platform' => 'Responsible budget management', 'photo_url' => null, 'created_at' => now()],
            ['position_id' => 4, 'full_name' => 'Lisa Martinez', 'party' => 'Progress Party', 'platform' => 'Financial transparency and accountability', 'photo_url' => null, 'created_at' => now()],
        ]);
    }
}
