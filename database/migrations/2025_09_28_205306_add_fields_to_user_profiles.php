<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToUserProfiles extends Migration
{
    public function up()
    {
        Schema::table('user_profiles', function (Blueprint $table) {
            // الحقول الخاصة بالذكر
            $table->string('full_name')->nullable()->after('notes');
            $table->date('birth_date_hijri')->nullable()->after('full_name');
            $table->date('birth_date_gregorian')->nullable()->after('birth_date_hijri');
            $table->string('hair_type')->nullable()->after('birth_date_gregorian');
            $table->string('hair_color')->nullable()->after('hair_type');
            $table->string('eye_color')->nullable()->after('hair_color');
            $table->string('origin')->nullable()->after('eye_color');
            $table->text('education_details')->nullable()->after('origin');
            $table->text('religion_details')->nullable()->after('education_details');
            $table->text('health_details')->nullable()->after('religion_details');
            $table->string('sleep_problems')->nullable()->after('health_details');
            $table->string('parents_status')->nullable()->after('sleep_problems');
            $table->text('self_description')->nullable()->after('parents_status');
            $table->text('non_negotiables')->nullable()->after('self_description');
            $table->text('negotiables')->nullable()->after('non_negotiables');
            $table->string('personal_view')->nullable()->after('negotiables'); // محافظ، معتدل، منفتح
            $table->text('partner_preferences')->nullable()->after('personal_view');

            // الحقول الخاصة بالأنثى
            $table->date('birth_date')->nullable()->after('partner_preferences');
            $table->boolean('hajj_performed')->nullable()->after('birth_date');
            $table->string('multiple_marriage_acceptance')->nullable()->after('hajj_performed'); // شرط التعدد
        });
    }

    public function down()
    {
        Schema::table('user_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'full_name', 'birth_date_hijri', 'birth_date_gregorian', 'hair_type',
                'hair_color', 'eye_color', 'origin', 'education_details', 'religion_details',
                'health_details', 'sleep_problems', 'parents_status', 'self_description',
                'non_negotiables', 'negotiables', 'personal_view', 'partner_preferences',
                'birth_date', 'hajj_performed', 'multiple_marriage_acceptance'
            ]);
        });
    }
}
