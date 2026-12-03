<?php
namespace App\Services;
use Illuminate\Support\Facades\DB;
class DataValidation {
    private const PHONE = '/^\+?[0-9]{7,15}$/';
    public static function createRules(): array {
        return ['user_id' => 'required|integer|exists:users,id', 'reference' => 'required|string|max:50|unique:transactions,reference',
            'amount' => 'required|numeric|gt:0', 'email' => 'required|email', 'phone' => ['required', 'regex:' . self::PHONE],
            'transaction_date' => 'required|date_format:Y-m-d|before_or_equal:today'];
    }
    public static function updateRules(): array { return array_diff_key(self::createRules(), ['user_id' => 1, 'reference' => 1]); }
    public static function messages(): array {
        return ['required' => 'The :attribute field is required.', 'user_id.exists' => 'That user does not exist.',
            'reference.unique' => 'This reference already exists.', 'amount.numeric' => 'Amount must be a number.',
            'amount.gt' => 'Amount must be greater than zero.', 'email.email' => 'Enter a valid email address, like name@example.com.',
            'phone.regex' => 'Phone must be 7 to 15 digits, with an optional leading +.',
            'transaction_date.date_format' => 'Use the date format YYYY-MM-DD.', 'transaction_date.before_or_equal' => 'The date cannot be in the future.'];
    }
    /** Scan stored rows. Each error: id, reference, field, value, message. */
    public static function scan(): array {
        $dupes = DB::table('transactions')->select('reference')->whereNotNull('reference')->groupBy('reference')->havingRaw('count(*) > 1')->pluck('reference')->flip();
        $out = [];
        foreach (DB::table('transactions')->cursor() as $r) {
            $e = [];
            if (trim((string) $r->reference) === '') $e[] = ['reference', '', 'Reference is required'];
            elseif (isset($dupes[$r->reference])) $e[] = ['reference', $r->reference, 'Duplicate reference'];
            if (!is_numeric($r->amount)) $e[] = ['amount', $r->amount, 'Amount must be a number'];
            elseif ($r->amount <= 0) $e[] = ['amount', $r->amount, 'Amount must be greater than zero'];
            if (trim((string) $r->email) === '') $e[] = ['email', '', 'Email is missing'];
            elseif (!filter_var($r->email, FILTER_VALIDATE_EMAIL)) $e[] = ['email', $r->email, 'Email format is invalid'];
            $ph = preg_replace('/[\s-]/', '', (string) $r->phone);
            if ($ph === '') $e[] = ['phone', '', 'Phone number is missing'];
            elseif (!preg_match(self::PHONE, $ph)) $e[] = ['phone', $r->phone, 'Phone must be 7 to 15 digits, optional leading +'];
            $d = (string) $r->transaction_date;
            if ($d === '') $e[] = ['transaction_date', '', 'Date is missing'];
            else {
                $dt = \DateTime::createFromFormat('!Y-m-d', $d);
                if (!$dt || $dt->format('Y-m-d') !== $d) $e[] = ['transaction_date', $d, 'Date must be a real date in YYYY-MM-DD format'];
                elseif ($dt > new \DateTime('today')) $e[] = ['transaction_date', $d, 'Date cannot be in the future'];
            }
            foreach ($e as [$f, $v, $m]) $out[] = ['id' => $r->id, 'reference' => $r->reference, 'field' => $f, 'value' => (string) $v, 'message' => $m];
        }
        return $out;
    }
}
