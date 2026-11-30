
<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Kolom role ditangani oleh add_role_to_users_table.
    }

    public function down(): void
    {
        // Tidak menghapus kolom role.
    }
};
