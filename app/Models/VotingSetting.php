<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class VotingSetting extends Model
{
    protected $fillable = ['key', 'value'];

    // Ambil value by key
    public static function get(string $key, $default = null)
    {
        $row = static::where('key', $key)->first();
        return $row ? $row->value : $default;
    }

    // Set value by key (upsert)
    public static function set(string $key, $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
    }

    // Cek apakah voting sedang terbuka saat ini
    public static function isVotingOpen(): bool
    {
        // Cek flag manual
        if (static::get('voting_open', '1') !== '1') {
            return false;
        }

        $now   = Carbon::now();
        $start = static::get('voting_start');
        $end   = static::get('voting_end');

        // Jika ada tanggal mulai dan belum dimulai
        if ($start && $now->lt(Carbon::parse($start))) {
            return false;
        }

        // Jika ada tanggal berakhir dan sudah lewat
        if ($end && $now->gt(Carbon::parse($end))) {
            return false;
        }

        return true;
    }

    // Status label untuk tampilan
    public static function statusLabel(): string
    {
        $end = static::get('voting_end');
        if (!static::get('voting_open', '1') || static::get('voting_open') !== '1') {
            return 'Ditutup Manual';
        }
        if ($end && Carbon::now()->gt(Carbon::parse($end))) {
            return 'Tenggat Berakhir';
        }
        if ($end) {
            return 'Aktif · Berakhir ' . Carbon::parse($end)->translatedFormat('d M Y H:i');
        }
        return 'Aktif · Tanpa Batas';
    }

    public function updatedBy()
    {
    return $this->belongsTo(User::class, 'updated_by');
    }
}
