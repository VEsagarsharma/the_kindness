<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLeadsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('business_name'); // Business name
            $table->string('about_page_url')->nullable();
            $table->string('contact_page_url')->nullable();
            $table->string('phone')->nullable();
            $table->string('business_email')->nullable(); // Add email column
            $table->string('contact_name')->nullable(); // Add contact name column
            $table->string('instagram')->nullable(); // Add Instagram column
            $table->string('facebook')->nullable(); // Add Facebook column
            $table->string('linkedin')->nullable(); // Add LinkedIn column
            $table->string('x_com')->nullable(); // Add X.com column
            $table->text('company_details')->nullable(); // Add company details column            
            $table->unsignedInteger('reachouts')->default(0); // Number of reachouts
            $table->date('last_contacts')->nullable(); // Last contact date
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('leads');
    }
}
