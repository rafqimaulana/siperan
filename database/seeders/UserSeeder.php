use Illuminate\Support\Facades\Hash;

DB::table('users')->insert([
    'name' => 'Admin',
    'email' => 'admin@example.com',
    'password' => Hash::make('admin123'),
]);
