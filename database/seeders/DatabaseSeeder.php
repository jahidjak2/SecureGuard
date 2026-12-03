<?php
namespace Database\Seeders;
use App\Models\{DataCheckRule,LoginAttempt,MonitoredFile,Payment,Transaction,User};
use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder {
    public function run(): void {
        User::withoutEvents(function () {
            foreach ([['Admin', 'admin@secureguard.test', 'Admin@12345', 'admin'], ['Moderator', 'mod@secureguard.test', 'Mod@12345', 'moderator'], ['User', 'user@secureguard.test', 'User@12345', 'user']] as [$n, $e, $p, $r])
                User::create(['name' => $n, 'email' => $e, 'password' => $p, 'role' => $r, 'password_changed_at' => now()]);
        });
        foreach (config('secureguard.default_files') as $f) MonitoredFile::create(['path' => $f]);

        DataCheckRule::withoutEvents(function () {
            foreach ([
                ['Transactions linked to a valid user', 'orphan', 'transactions', 'user_id', 'users', 'id', null, null, 'danger'],
                ['Transactions without a payment record', 'missing', 'transactions', 'reference', 'payments', 'reference', null, null, 'warning'],
                ['Payments without a transaction', 'missing', 'payments', 'reference', 'transactions', 'reference', null, null, 'warning'],
                ['Transaction amount differs from payment', 'mismatch', 'transactions', 'reference', 'payments', 'reference', 'amount', 'amount', 'danger'],
                ['Duplicate transaction references', 'duplicate', 'transactions', 'reference', null, null, null, null, 'warning'],
            ] as [$n, $t, $ta, $ca, $tb, $cb, $va, $vb, $s])
                DataCheckRule::create(['name' => $n, 'type' => $t, 'table_a' => $ta, 'column_a' => $ca, 'table_b' => $tb, 'column_b' => $cb, 'value_a' => $va, 'value_b' => $vb, 'severity' => $s]);
        });

        Transaction::withoutEvents(function () {
            for ($i = 1; $i <= 30; $i++) {
                $ref = 'TXN' . str_pad($i, 4, '0', STR_PAD_LEFT);
                Transaction::create(['user_id' => ($i % 3) + 1, 'reference' => $ref, 'amount' => 100 + $i, 'email' => "cust$i@example.com",
                    'phone' => '+8801700' . str_pad($i, 6, '0', STR_PAD_LEFT), 'transaction_date' => now()->subDays($i)->format('Y-m-d')]);
                if ($i % 10 !== 0) Payment::create(['reference' => $ref, 'amount' => $i === 7 ? 999 : 100 + $i]);
            }
            $ok = ['phone' => '+8801711111111', 'transaction_date' => now()->subDay()->format('Y-m-d')];
            Transaction::create($ok + ['user_id' => 99, 'reference' => 'TXN0099', 'amount' => 50, 'email' => 'ghost@example.com']);                 // orphan user
            Transaction::create($ok + ['user_id' => 1, 'reference' => 'TXN0001', 'amount' => 101, 'email' => 'dup@example.com']);                    // duplicate reference
            Transaction::create(['user_id' => 2, 'reference' => 'TXN0098', 'amount' => 75, 'email' => 'not-an-email', 'phone' => '12ab', 'transaction_date' => '2099-01-01']);
            Transaction::create(['user_id' => 3, 'reference' => 'TXN0097', 'amount' => 20, 'email' => '', 'phone' => null, 'transaction_date' => '2024-13-45']);
        });
        foreach (range(1, 4) as $i) LoginAttempt::create(['email' => 'admin@secureguard.test', 'ip' => '203.0.113.5', 'success' => false, 'suspicious' => $i > 2]);
    }
}
