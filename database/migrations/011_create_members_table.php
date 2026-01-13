<?php

return new class {
    public function up()
    {
        $schema = \Illuminate\Database\Capsule\Manager::schema();
        
        $schema->create('members', function ($table) {
            $table->uuid('id')->primary();
            $table->string('nama', 255);
            $table->string('email', 255)->unique();
            $table->string('password', 255);
            $table->string('no_hp', 20)->nullable();
            $table->text('alamat')->nullable();
            $table->string('kota', 100)->nullable();
            $table->string('provinsi', 100)->nullable();
            $table->string('kode_pos', 10)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_login')->nullable();
            $table->timestamps();
            
            // Index untuk pencarian
            $table->index('email');
            $table->index('is_active');
        });
    }

    public function down()
    {
        $schema = \Illuminate\Database\Capsule\Manager::schema();
        $schema->dropIfExists('members');
    }
};
