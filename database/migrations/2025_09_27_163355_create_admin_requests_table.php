<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdminRequestsTable extends Migration
{
    public function up()
    {
        Schema::create('admin_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('admin_id'); // من قدم الطلب من الأدمن
            $table->unsignedBigInteger('target_user_id'); // المستخدم المرتبط بالطلب (مثلا مستخدم متعارض)
            $table->string('type'); // نوع الطلب، مثلا 'conflict_review', 'modification_request'
            $table->text('details')->nullable(); // تفاصيل إضافية للطلب
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamps();

            // علاقات المفتاح الخارجي
            $table->foreign('admin_id')->references('id')->on('admins')->onDelete('cascade');
            $table->foreign('target_user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('admin_requests');
    }
}
