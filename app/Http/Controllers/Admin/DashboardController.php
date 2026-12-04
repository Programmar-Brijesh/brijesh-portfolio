<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the administrator dashboard.
     */
    public function index(Request $request): View|JsonResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Query real database tables if they exist
        $hasProjectsTable = Schema::hasTable('projects');
        $projectCount = $hasProjectsTable ? DB::table('projects')->count() : 0;

        $hasSkillsTable = Schema::hasTable('skills');
        $skillsCount = $hasSkillsTable ? DB::table('skills')->count() : 0;

        $hasExperiencesTable = Schema::hasTable('experiences');
        $experienceCount = $hasExperiencesTable ? DB::table('experiences')->count() : 0;

        // Check contact messages / messages table
        $messagesTableName = null;
        if (Schema::hasTable('contact_messages')) {
            $messagesTableName = 'contact_messages';
        } elseif (Schema::hasTable('messages')) {
            $messagesTableName = 'messages';
        }

        $hasMessagesTable = $messagesTableName !== null;
        /** @var Collection $recentMessages */
        $recentMessages = $hasMessagesTable
            ? DB::table($messagesTableName)->latest()->take(5)->get()
            : collect([]);

        $unreadMessagesCount = 0;
        if ($hasMessagesTable) {
            if (Schema::hasColumn($messagesTableName, 'status')) {
                $unreadMessagesCount = DB::table($messagesTableName)->where('status', 'unread')->count();
            } elseif (Schema::hasColumn($messagesTableName, 'is_read')) {
                $unreadMessagesCount = DB::table($messagesTableName)->where('is_read', false)->count();
            }
        }

        $totalMessagesCount = $hasMessagesTable
            ? DB::table($messagesTableName)->count()
            : 0;

        // Real profile completion breakdown based on administrator account
        $profileChecks = [
            [
                'title' => 'Full Name Configured',
                'completed' => ! empty($user->name),
                'detail' => $user->name ?: 'Missing display name',
            ],
            [
                'title' => 'Administrator Email Set',
                'completed' => ! empty($user->email),
                'detail' => $user->email ?: 'Missing email',
            ],
            [
                'title' => 'Email Verification Status',
                'completed' => ! is_null($user->email_verified_at),
                'detail' => $user->email_verified_at ? 'Verified on ' . $user->email_verified_at->format('M d, Y') : 'Pending verification',
            ],
            [
                'title' => 'Admin Role Authorization',
                'completed' => (bool) $user->is_admin,
                'detail' => $user->is_admin ? 'Authorized Administrator' : 'Unauthorized',
            ],
            [
                'title' => 'Account Security (Hashed Password)',
                'completed' => ! empty($user->password),
                'detail' => 'Bcrypt / Argon2 hashed',
            ],
        ];

        $completedChecks = count(array_filter($profileChecks, fn ($check) => $check['completed']));
        $profileCompletionPercentage = (int) round(($completedChecks / count($profileChecks)) * 100);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'stats' => [
                    'project_count' => $projectCount,
                    'skills_count' => $skillsCount,
                    'experience_count' => $experienceCount,
                    'unread_messages_count' => $unreadMessagesCount,
                    'total_messages_count' => $totalMessagesCount,
                    'profile_completion_percentage' => $profileCompletionPercentage,
                ],
            ]);
        }

        return view('admin.dashboard', [
            'admin' => $user,
            'hasProjectsTable' => $hasProjectsTable,
            'projectCount' => $projectCount,
            'hasSkillsTable' => $hasSkillsTable,
            'skillsCount' => $skillsCount,
            'hasExperiencesTable' => $hasExperiencesTable,
            'experienceCount' => $experienceCount,
            'hasMessagesTable' => $hasMessagesTable,
            'recentMessages' => $recentMessages,
            'unreadMessagesCount' => $unreadMessagesCount,
            'totalMessagesCount' => $totalMessagesCount,
            'profileChecks' => $profileChecks,
            'profileCompletionPercentage' => $profileCompletionPercentage,
        ]);
    }
}

