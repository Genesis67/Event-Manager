<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB; // Needed for the update query

return new class extends Migration
{
    public function up(): void
    {
        // 1. Add the user_id column as NULLABLE first.
        Schema::table('events', function (Blueprint $table) {
            // We use foreignId() but add nullable() to bypass the NOT NULL issue.
            $table->foreignId('user_id')->nullable()->after('id'); 
        });

        // 2. Update existing rows (REQUIRED: ASSUMES USER ID 1 EXISTS)
        // Find a valid user ID (e.g., your first admin) and set it as the creator 
        // for all existing events that have no creator.
        DB::table('events')->whereNull('user_id')->update([
            'user_id' => 1 // <--- **CHANGE THIS '1' TO A VALID EXISTING USER ID**
        ]);
        
        // 3. Now, add the Foreign Key constraint (which also makes the column NOT NULL by default)
        Schema::table('events', function (Blueprint $table) {
             // Drop nullable first, then add the constraint
             $table->foreignId('user_id')->nullable(false)->change(); // Ensure it's NOT NULL
             $table->foreign('user_id')->references('id')->on('users')->constrained();
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    }
};