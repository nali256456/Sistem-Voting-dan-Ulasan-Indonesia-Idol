<?php

namespace App\Http\Controllers;

use App\Models\Contestant;
use App\Models\Vote;
use App\Models\VotingSetting;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class VoterController extends Controller
{
    public function home()
    {
        $topContestants = Contestant::where('is_active', true)
            ->withCount('votes')
            ->orderByDesc('vote_count')
            ->take(5)
            ->get();

        $contestants = Contestant::where('is_active', true)
            ->withCount('votes')
            ->orderByDesc('vote_count')
            ->get();

        $totalVotes = Vote::whereDate('vote_date', today())->count();
        $totalVotesAll = Vote::count();

        $hasVotedToday = Auth::check() ? Auth::user()->hasVotedToday() : false;

        return view('voter.home', compact('topContestants', 'contestants', 'totalVotes', 'totalVotesAll', 'hasVotedToday'));
    }

    public function vote(Request $request)
    {
        $request->validate([
            'contestant_id' => 'required|exists:contestants,id',
        ]);

        $user = Auth::user();

        if ($user->role === 'admin') {
            return back()->with('error', 'Admin tidak dapat melakukan voting.');
        }

        if (!VotingSetting::isVotingOpen()) {
            $note = VotingSetting::get('voting_note');
            $msg  = 'Periode voting sudah berakhir atau belum dibuka.';
            if ($note) $msg .= ' ' . $note;
            return back()->with('error', $msg);
        }

        if ($user->hasVotedToday()) {
            return back()->with('error', 'Anda sudah melakukan voting hari ini. Coba lagi besok!');
        }

        $contestant = Contestant::findOrFail($request->contestant_id);

        if (!$contestant->is_active) {
            return back()->with('error', 'Kontestan ini sudah tidak aktif.');
        }

        Vote::create([
            'user_id'       => $user->id,
            'contestant_id' => $contestant->id,
            'vote_date'     => today(),
            'ip_address'    => $request->ip(),
        ]);

        $contestant->increment('vote_count');

        return back()->with('success', 'Vote untuk ' . $contestant->name . ' berhasil dikirim! 🎤');
    }

    public function contestants()
    {
        $contestants = Contestant::where('is_active', true)
            ->withCount(['votes', 'approvedReviews'])
            ->orderByDesc('vote_count')
            ->get();

        return view('voter.contestants', compact('contestants'));
    }

    public function contestantDetail(Contestant $contestant)
    {
        $reviews = $contestant->approvedReviews()
            ->with('user')
            ->latest()
            ->paginate(10);

        $hasReviewed = Auth::check() && Auth::user()->role !== 'admin'
            ? Auth::user()->reviews()->where('contestant_id', $contestant->id)->exists()
            : false;

        $votingOpen  = VotingSetting::isVotingOpen();
        $votingEnd   = VotingSetting::get('voting_end');
        $votingNote  = VotingSetting::get('voting_note');
        $statusLabel = VotingSetting::statusLabel();

        $hasVotedToday = Auth::check() ? Auth::user()->hasVotedToday() : false;

        return view('voter.contestant-detail', compact(
            'contestant', 'reviews', 'hasReviewed',
            'votingOpen', 'votingEnd', 'votingNote', 'statusLabel', 'hasVotedToday'
        ));
    }

    public function storeReview(Request $request)
    {
        $request->validate([
            'contestant_id' => 'required|exists:contestants,id',
            'rating'        => 'required|integer|between:1,5',
            'episode'       => 'nullable|string|max:50',
            'comment'       => 'required|string|min:10|max:500',
        ], [
            'rating.required'  => 'Rating wajib dipilih.',
            'comment.required' => 'Komentar wajib diisi.',
            'comment.min'      => 'Komentar minimal 10 karakter.',
            'comment.max'      => 'Komentar maksimal 500 karakter.',
        ]);

        $user = Auth::user();

        if ($user->role === 'admin') {
            return back()->with('error', 'Admin tidak dapat memberikan ulasan.');
        }

        $alreadyReviewed = $user->reviews()
            ->where('contestant_id', $request->contestant_id)
            ->exists();

        if ($alreadyReviewed) {
            return back()->with('error', 'Anda sudah memberikan ulasan untuk kontestan ini.');
        }

        Review::create([
            'user_id'       => $user->id,
            'contestant_id' => $request->contestant_id,
            'rating'        => $request->rating,
            'episode'       => $request->episode,
            'comment'       => $request->comment,
            'status'        => 'pending',
        ]);

        return back()->with('success', 'Ulasan berhasil dikirim dan menunggu persetujuan admin.');
    }

    public function results()
    {
        $contestants = Contestant::where('is_active', true)
            ->withCount('votes')
            ->orderByDesc('vote_count')
            ->get();

        $totalVotes = Vote::count();

        return view('voter.results', compact('contestants', 'totalVotes'));
    }

    public function myProfile()
    {
        $user      = Auth::user();
        $myVotes   = $user->votes()->with('contestant')->latest()->get();
        $myReviews = $user->reviews()->with('contestant')->latest()->get();

        return view('voter.profile', compact('user', 'myVotes', 'myReviews'));
    }

    // ==================== UPDATE PROFIL ====================

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'  => 'required|string|max:100',
            'phone' => 'nullable|string|max:20',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ], [
            'name.required'  => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
            'email.unique'   => 'Email sudah digunakan akun lain.',
        ]);

        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    // ==================== GANTI PASSWORD / BUAT PASSWORD ====================

    public function updatePassword(Request $request)
    {
        $user = Auth::user();
        $isGoogleUser = is_null($user->password);

        $rules = [
            'password'              => 'required|min:6|confirmed',
            'password_confirmation' => 'required',
        ];

        $messages = [
            'password.required'  => 'Password baru wajib diisi.',
            'password.min'       => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ];

        if (!$isGoogleUser) {
            $rules['current_password'] = 'required';
            $messages['current_password.required'] = 'Password lama wajib diisi.';
        }

        $request->validate($rules, $messages);

        if (!$isGoogleUser && !Hash::check($request->current_password, $user->password)) {
            return back()->with('error_password', 'Password lama tidak sesuai.')->withInput();
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        $msg = $isGoogleUser
            ? 'Password berhasil dibuat! Kamu sekarang bisa login manual.'
            : 'Password berhasil diubah!';

        return back()->with('success_password', $msg);
    }

    // ==================== SET PASSWORD (USER GOOGLE BARU) ====================

    public function showSetPassword()
    {
        if (!is_null(Auth::user()->password)) {
            return redirect()->route('voter.contestants');
        }
        return view('voter.set-password');
    }

    public function setPassword(Request $request)
    {
        $request->validate([
            'password'              => 'required|min:6|confirmed',
            'password_confirmation' => 'required',
        ], [
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        Auth::user()->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('voter.contestants')
            ->with('success', 'Password berhasil dibuat! Selamat datang, ' . Auth::user()->name . '!');
    }
}