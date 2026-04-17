<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // 1. Programs table
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('college', 150);
            $table->string('name', 200);
            $table->string('abbreviation', 30);
        });

        // 2. Pivot: election ↔ program (many-to-many)
        Schema::create('election_program', function (Blueprint $table) {
            $table->foreignId('election_id')->constrained('elections')->onDelete('cascade');
            $table->foreignId('program_id')->constrained('programs')->onDelete('cascade');
            $table->primary(['election_id', 'program_id']);
        });

        // 3. Add program_id to users
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('program_id')->nullable()->after('student_id')
                  ->constrained('programs')->nullOnDelete();
        });

        // 4. Seed programs
        $programs = [
            // College of Agriculture
            ['college' => 'College of Agriculture', 'name' => 'BS Agriculture major in Horticulture', 'abbreviation' => 'BSA-Hort'],
            ['college' => 'College of Agriculture', 'name' => 'BS Agriculture major in Animal Science', 'abbreviation' => 'BSA-AnSci'],
            ['college' => 'College of Agriculture', 'name' => 'BS Agriculture major in Agronomy', 'abbreviation' => 'BSA-Agro'],
            ['college' => 'College of Agriculture', 'name' => 'BS Agroforestry', 'abbreviation' => 'BSAF'],
            ['college' => 'College of Agriculture', 'name' => 'BS Agribusiness', 'abbreviation' => 'BSAB'],
            ['college' => 'College of Agriculture', 'name' => 'Diploma in Inland Fisheries Technology', 'abbreviation' => 'DIFT'],

            // College of Computing and Information Sciences
            ['college' => 'College of Computing and Information Sciences', 'name' => 'BS Information System', 'abbreviation' => 'BSIS'],
            ['college' => 'College of Computing and Information Sciences', 'name' => 'BS Information Technology', 'abbreviation' => 'BSIT'],

            // College of Engineering and Industrial Technology
            ['college' => 'College of Engineering and Industrial Technology', 'name' => 'BS Electronics Engineering', 'abbreviation' => 'BSECE'],
            ['college' => 'College of Engineering and Industrial Technology', 'name' => 'BS Agricultural and Biosystems Engineering', 'abbreviation' => 'BSABE'],
            ['college' => 'College of Engineering and Industrial Technology', 'name' => 'BS Civil Engineering', 'abbreviation' => 'BSCE'],
            ['college' => 'College of Engineering and Industrial Technology', 'name' => 'Bachelor of Industrial Technology major in Civil Technology', 'abbreviation' => 'BIT-CT'],
            ['college' => 'College of Engineering and Industrial Technology', 'name' => 'Bachelor of Industrial Technology major in Electronics Technology', 'abbreviation' => 'BIT-ET'],
            ['college' => 'College of Engineering and Industrial Technology', 'name' => 'Bachelor of Industrial Technology major in Welding and Fabrication Technology', 'abbreviation' => 'BIT-WFT'],
            ['college' => 'College of Engineering and Industrial Technology', 'name' => 'Bachelor of Industrial Technology major in HVRAC', 'abbreviation' => 'BIT-HVRAC'],

            // College of Teacher Education
            ['college' => 'College of Teacher Education', 'name' => 'Bachelor of Elementary Education', 'abbreviation' => 'BEED'],
            ['college' => 'College of Teacher Education', 'name' => 'BSEd major in English', 'abbreviation' => 'BSEd-Eng'],
            ['college' => 'College of Teacher Education', 'name' => 'BSEd major in Science', 'abbreviation' => 'BSEd-Sci'],
            ['college' => 'College of Teacher Education', 'name' => 'BSEd major in Mathematics', 'abbreviation' => 'BSEd-Math'],
            ['college' => 'College of Teacher Education', 'name' => 'BTLEd major in Industrial Arts', 'abbreviation' => 'BTLEd-IA'],
            ['college' => 'College of Teacher Education', 'name' => 'BTLEd major in Agri-Fishery Arts', 'abbreviation' => 'BTLEd-AFA'],
            ['college' => 'College of Teacher Education', 'name' => 'BTLEd major in Home Economics', 'abbreviation' => 'BTLEd-HE'],
            ['college' => 'College of Teacher Education', 'name' => 'Bachelor of Arts in English Language', 'abbreviation' => 'BAEL'],

            // College of Arts and Sciences
            ['college' => 'College of Arts and Sciences', 'name' => 'BS Biology', 'abbreviation' => 'BSBio'],
            ['college' => 'College of Arts and Sciences', 'name' => 'BS Applied Mathematics', 'abbreviation' => 'BSAMath'],
            ['college' => 'College of Arts and Sciences', 'name' => 'BS Environmental Science', 'abbreviation' => 'BSES'],

            // College of Business Administration
            ['college' => 'College of Business Administration', 'name' => 'BS Entrepreneurship', 'abbreviation' => 'BSEntrep'],
        ];

        DB::table('programs')->insert($programs);
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['program_id']);
            $table->dropColumn('program_id');
        });
        Schema::dropIfExists('election_program');
        Schema::dropIfExists('programs');
    }
};
