<?php

use App\Http\Controllers\Api\V1\Auth\LoginController;
use App\Http\Controllers\Api\V1\Auth\LogoutController;
use App\Http\Controllers\Api\V1\Auth\OtpController;
use App\Http\Controllers\Api\V1\Auth\RegisterController;
use App\Http\Controllers\Api\V1\Auth\SocialAuthController;
use App\Http\Controllers\Api\V1\BadgeController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\HealthController;
use App\Http\Controllers\Api\V1\Admin\GovOrganizationController;
use App\Http\Controllers\Api\V1\Admin\GovernmentReportController;
use App\Http\Controllers\Api\V1\Admin\GovernmentStructureController;
use App\Http\Controllers\Api\V1\Admin\ModerationController;
use App\Http\Controllers\Api\V1\ContentFlagController;
use App\Http\Controllers\Api\V1\ConfigController;
use App\Http\Controllers\Api\V1\AiController;
use App\Http\Controllers\Api\V1\PollController;
use App\Http\Controllers\Api\V1\AdoptAreaController;
use App\Http\Controllers\Api\V1\TransparencyController;
use App\Http\Controllers\Api\V1\SosController;
use App\Http\Controllers\Api\V1\Admin\AiAdminController;
use App\Http\Controllers\Api\V1\Admin\PollAdminController;
use App\Http\Controllers\Api\V1\Admin\AdoptAreaAdminController;
use App\Http\Controllers\Api\V1\Admin\SosAdminController;
use App\Http\Controllers\Api\V1\Admin\TransparencyDashboardController;
use App\Http\Controllers\Api\V1\ChallengeController;
use App\Http\Controllers\Api\V1\CivicCoinController;
use App\Http\Controllers\Api\V1\DevicePushTokenController;
use App\Http\Controllers\Api\V1\LeaderboardController;
use App\Http\Controllers\Api\V1\NavigationPlaceController;
use App\Http\Controllers\Api\V1\NavigationRouteController;
use App\Http\Controllers\Api\V1\NavigationSessionController;
use App\Http\Controllers\Api\V1\NotificationController;
use App\Http\Controllers\Api\V1\NotificationPreferenceController;
use App\Http\Controllers\Api\V1\Profile\ImpactController;
use App\Http\Controllers\Api\V1\Profile\MeController;
use App\Http\Controllers\Api\V1\ReportCommentController;
use App\Http\Controllers\Api\V1\ReportVerificationController;
use App\Http\Controllers\Api\V1\ReportController;
use App\Http\Controllers\Api\V1\ReportDuplicateController;
use App\Http\Controllers\Api\V1\ReportMediaController;
use App\Support\Rbac\AdminPermission;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::get('/health', [HealthController::class, 'show'])->name('api.v1.health');
    Route::get('/config', [ConfigController::class, 'show'])->name('api.v1.config');
    Route::get('/transparency/summary', [TransparencyController::class, 'summary'])
        ->name('api.v1.transparency.summary');
    Route::get('/sos/config', [SosController::class, 'config'])->name('api.v1.sos.config');
    Route::get('/categories', [CategoryController::class, 'index'])->name('api.v1.categories.index');

    Route::prefix('auth')->group(function (): void {
        Route::middleware('throttle:auth')->group(function (): void {
            Route::post('/register', RegisterController::class)->name('api.v1.auth.register');
            Route::post('/login', LoginController::class)->name('api.v1.auth.login');
            Route::post('/otp/request', [OtpController::class, 'request'])->name('api.v1.auth.otp.request');
            Route::post('/otp/verify', [OtpController::class, 'verify'])->name('api.v1.auth.otp.verify');
            Route::post('/social/{provider}', SocialAuthController::class)->name('api.v1.auth.social');
        });

        Route::post('/logout', LogoutController::class)
            ->middleware('auth:sanctum')
            ->name('api.v1.auth.logout');
    });

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::get('/me', [MeController::class, 'show'])->name('api.v1.me');
        Route::patch('/me', [MeController::class, 'update'])->name('api.v1.me.update');
        Route::get('/me/impact', ImpactController::class)->name('api.v1.me.impact');
        Route::get('/badges', [BadgeController::class, 'index'])->name('api.v1.badges.index');

        Route::post('/reports', [ReportController::class, 'store'])
            ->middleware('throttle:reports')
            ->name('api.v1.reports.store');
        Route::get('/reports/nearby', [ReportController::class, 'nearby'])->name('api.v1.reports.nearby');
        Route::post('/reports/duplicate-check', [ReportController::class, 'checkDuplicates'])
            ->name('api.v1.reports.duplicate-check');
        Route::get('/reports/mine', [ReportController::class, 'mine'])->name('api.v1.reports.mine');
        Route::get('/reports/{report}', [ReportController::class, 'show'])->name('api.v1.reports.show');
        Route::get('/reports/{report}/comments', [ReportCommentController::class, 'index'])
            ->name('api.v1.reports.comments.index');
        Route::post('/reports/{report}/comments', [ReportCommentController::class, 'store'])
            ->middleware('throttle:writes')
            ->name('api.v1.reports.comments.store');
        Route::post('/reports/{report}/verifications', [ReportVerificationController::class, 'store'])
            ->middleware('throttle:verifications')
            ->name('api.v1.reports.verifications.store');
        Route::post('/reports/{report}/duplicate-link', [ReportDuplicateController::class, 'store'])
            ->name('api.v1.reports.duplicate-link');

        Route::post('/navigation/places/search', [NavigationPlaceController::class, 'search'])
            ->name('api.v1.navigation.places.search');
        Route::get('/navigation/places/suggested', [NavigationPlaceController::class, 'suggested'])
            ->name('api.v1.navigation.places.suggested');
        Route::post('/navigation/geocode', [NavigationPlaceController::class, 'geocode'])
            ->name('api.v1.navigation.geocode');
        Route::post('/navigation/routes', [NavigationRouteController::class, 'store'])
            ->name('api.v1.navigation.routes.store');
        Route::post('/navigation/routes/evaluate', [NavigationRouteController::class, 'evaluate'])
            ->name('api.v1.navigation.routes.evaluate');
        Route::post('/navigation/sessions', [NavigationSessionController::class, 'store'])
            ->name('api.v1.navigation.sessions.store');
        Route::get('/navigation/sessions/active', [NavigationSessionController::class, 'active'])
            ->name('api.v1.navigation.sessions.active');
        Route::post('/navigation/sessions/hazards-ahead', [NavigationSessionController::class, 'hazardsAhead'])
            ->name('api.v1.navigation.sessions.hazards-ahead');
        Route::patch('/navigation/sessions/{session}', [NavigationSessionController::class, 'end'])
            ->name('api.v1.navigation.sessions.end');
        Route::get('/badges', [BadgeController::class, 'index'])
            ->name('api.v1.badges.index');
        Route::get('/leaderboards', [LeaderboardController::class, 'index'])
            ->name('api.v1.leaderboards.index');
        Route::get('/challenges/active', [ChallengeController::class, 'active'])
            ->name('api.v1.challenges.active');
        Route::get('/coins/balance', [CivicCoinController::class, 'balance'])
            ->name('api.v1.coins.balance');
        Route::post('/sos', [SosController::class, 'store'])
            ->middleware('throttle:writes')
            ->name('api.v1.sos.store');
        Route::get('/sos/mine', [SosController::class, 'mine'])->name('api.v1.sos.mine');
        Route::get('/adopt-areas', [AdoptAreaController::class, 'index'])->name('api.v1.adopt-areas.index');
        Route::get('/adopt-areas/mine', [AdoptAreaController::class, 'mine'])->name('api.v1.adopt-areas.mine');
        Route::post('/adopt-areas/{adoptArea}/adopt', [AdoptAreaController::class, 'adopt'])
            ->middleware('throttle:writes')
            ->name('api.v1.adopt-areas.adopt');
        Route::post('/adopt-area-memberships/{adoptAreaMembership}/check-in', [AdoptAreaController::class, 'checkIn'])
            ->middleware('throttle:writes')
            ->name('api.v1.adopt-area-memberships.check-in');
        Route::post('/adopt-area-memberships/{adoptAreaMembership}/abandon', [AdoptAreaController::class, 'abandon'])
            ->middleware('throttle:writes')
            ->name('api.v1.adopt-area-memberships.abandon');
        Route::get('/polls/active', [PollController::class, 'active'])->name('api.v1.polls.active');
        Route::get('/polls/{poll}', [PollController::class, 'show'])->name('api.v1.polls.show');
        Route::post('/polls/{poll}/vote', [PollController::class, 'vote'])
            ->middleware('throttle:writes')
            ->name('api.v1.polls.vote');
        Route::post('/ai/category-suggestion', [AiController::class, 'suggestCategory'])
            ->name('api.v1.ai.category-suggestion');
        Route::post('/ai/duplicate-analysis', [AiController::class, 'duplicateAnalysis'])
            ->name('api.v1.ai.duplicate-analysis');
        Route::get('/notifications', [NotificationController::class, 'index'])
            ->name('api.v1.notifications.index');
        Route::post('/notifications/read', [NotificationController::class, 'markRead'])
            ->name('api.v1.notifications.read');
        Route::get('/notification-preferences', [NotificationPreferenceController::class, 'show'])
            ->name('api.v1.notification-preferences.show');
        Route::patch('/notification-preferences', [NotificationPreferenceController::class, 'update'])
            ->name('api.v1.notification-preferences.update');
        Route::post('/devices/push-tokens', [DevicePushTokenController::class, 'store'])
            ->name('api.v1.devices.push-tokens.store');
        Route::post('/flags', [ContentFlagController::class, 'store'])
            ->middleware('throttle:writes')
            ->name('api.v1.flags.store');
        Route::patch('/comments/{comment}', [ReportCommentController::class, 'update'])
            ->name('api.v1.comments.update');
        Route::delete('/comments/{comment}', [ReportCommentController::class, 'destroy'])
            ->name('api.v1.comments.destroy');
        Route::post('/reports/{report}/media', [ReportMediaController::class, 'store'])
            ->middleware('throttle:media')
            ->name('api.v1.reports.media.store');
        Route::get('/reports/{report}/media', [ReportMediaController::class, 'index'])
            ->name('api.v1.reports.media.index');
        Route::get('/reports/{report}/media/{media}', [ReportMediaController::class, 'show'])
            ->name('api.v1.reports.media.show');

        Route::prefix('admin')
            ->middleware('admin.permission:'.AdminPermission::REPORTS_MODERATE)
            ->group(function (): void {
                Route::get('/moderation/summary', [ModerationController::class, 'summary'])
                    ->name('api.v1.admin.moderation.summary');
                Route::get('/moderation/media', [ModerationController::class, 'mediaQueue'])
                    ->name('api.v1.admin.moderation.media');
                Route::get('/moderation/comments', [ModerationController::class, 'commentQueue'])
                    ->name('api.v1.admin.moderation.comments');
                Route::post('/moderation/media/{media}', [ModerationController::class, 'moderateMedia'])
                    ->name('api.v1.admin.moderation.media.decide');
                Route::post('/moderation/comments/{comment}', [ModerationController::class, 'moderateComment'])
                    ->name('api.v1.admin.moderation.comments.decide');
                Route::post('/reports/merge-duplicates', [ModerationController::class, 'mergeDuplicates'])
                    ->name('api.v1.admin.reports.merge-duplicates');
            });

        Route::prefix('admin/government')
            ->middleware('admin.permission:'.AdminPermission::GOVERNMENT_MANAGE)
            ->group(function (): void {
                Route::get('/organizations', [GovOrganizationController::class, 'index'])
                    ->name('api.v1.admin.government.organizations.index');
                Route::post('/organizations', [GovOrganizationController::class, 'store'])
                    ->name('api.v1.admin.government.organizations.store');
                Route::get('/organizations/{organization}', [GovOrganizationController::class, 'show'])
                    ->name('api.v1.admin.government.organizations.show');
                Route::patch('/organizations/{organization}', [GovOrganizationController::class, 'update'])
                    ->name('api.v1.admin.government.organizations.update');
                Route::post('/organizations/{organization}/archive', [GovOrganizationController::class, 'archive'])
                    ->name('api.v1.admin.government.organizations.archive');
                Route::post('/organizations/{organization}/municipalities', [GovOrganizationController::class, 'storeMunicipality'])
                    ->name('api.v1.admin.government.organizations.municipalities.store');

                Route::get('/departments', [GovernmentStructureController::class, 'indexDepartments'])
                    ->name('api.v1.admin.government.departments.index');
                Route::post('/departments', [GovernmentStructureController::class, 'storeDepartment'])
                    ->name('api.v1.admin.government.departments.store');
                Route::post('/municipalities/{municipality}/jurisdictions', [GovernmentStructureController::class, 'storeJurisdiction'])
                    ->name('api.v1.admin.government.jurisdictions.store');
                Route::post('/departments/{department}/jurisdictions/{jurisdiction}', [GovernmentStructureController::class, 'linkJurisdiction'])
                    ->name('api.v1.admin.government.departments.jurisdictions.link');
                Route::post('/officers', [GovernmentStructureController::class, 'assignOfficer'])
                    ->name('api.v1.admin.government.officers.store');
                Route::post('/category-maps', [GovernmentStructureController::class, 'storeCategoryMap'])
                    ->name('api.v1.admin.government.category-maps.store');
                Route::get('/category-routing', [GovernmentStructureController::class, 'resolveCategoryRouting'])
                    ->name('api.v1.admin.government.category-routing');

                Route::prefix('reports/{report}')
                    ->group(function (): void {
                        Route::post('/send-to-department', [GovernmentReportController::class, 'sendToDepartment'])
                            ->name('api.v1.admin.government.reports.send-to-department');
                        Route::post('/assign-officer', [GovernmentReportController::class, 'assignOfficer'])
                            ->name('api.v1.admin.government.reports.assign-officer');
                        Route::post('/in-progress', [GovernmentReportController::class, 'markInProgress'])
                            ->name('api.v1.admin.government.reports.in-progress');
                        Route::post('/resolve', [GovernmentReportController::class, 'resolve'])
                            ->name('api.v1.admin.government.reports.resolve');
                        Route::post('/reassign', [GovernmentReportController::class, 'reassign'])
                            ->name('api.v1.admin.government.reports.reassign');
                        Route::post('/official-updates', [GovernmentReportController::class, 'storeOfficialUpdate'])
                            ->name('api.v1.admin.government.reports.official-updates.store');
                    });

            });

        Route::get('/admin/transparency/dashboard', [TransparencyDashboardController::class, 'show'])
            ->middleware('admin.permission:'.AdminPermission::ANALYTICS_VIEW)
            ->name('api.v1.admin.transparency.dashboard');

        Route::prefix('admin/sos')
            ->middleware('admin.permission:'.AdminPermission::GOVERNMENT_MANAGE)
            ->group(function (): void {
                Route::get('/active', [SosAdminController::class, 'active'])
                    ->name('api.v1.admin.sos.active');
                Route::post('/{sosEvent}/acknowledge', [SosAdminController::class, 'acknowledge'])
                    ->name('api.v1.admin.sos.acknowledge');
                Route::post('/{sosEvent}/close', [SosAdminController::class, 'close'])
                    ->name('api.v1.admin.sos.close');
            });

        Route::prefix('admin/adopt-areas')
            ->middleware('admin.permission:'.AdminPermission::GOVERNMENT_MANAGE)
            ->group(function (): void {
                Route::get('/', [AdoptAreaAdminController::class, 'index'])
                    ->name('api.v1.admin.adopt-areas.index');
                Route::post('/', [AdoptAreaAdminController::class, 'store'])
                    ->name('api.v1.admin.adopt-areas.store');
                Route::patch('/{adoptArea}', [AdoptAreaAdminController::class, 'update'])
                    ->name('api.v1.admin.adopt-areas.update');
            });

        Route::prefix('admin/polls')
            ->middleware('admin.permission:'.AdminPermission::GOVERNMENT_MANAGE)
            ->group(function (): void {
                Route::get('/', [PollAdminController::class, 'index'])
                    ->name('api.v1.admin.polls.index');
                Route::post('/', [PollAdminController::class, 'store'])
                    ->name('api.v1.admin.polls.store');
                Route::patch('/{poll}', [PollAdminController::class, 'update'])
                    ->name('api.v1.admin.polls.update');
                Route::post('/{poll}/options', [PollAdminController::class, 'storeOption'])
                    ->name('api.v1.admin.polls.options.store');
                Route::post('/{poll}/close', [PollAdminController::class, 'close'])
                    ->name('api.v1.admin.polls.close');
            });

        Route::prefix('admin/ai')
            ->middleware('admin.permission:'.AdminPermission::REPORTS_MODERATE)
            ->group(function (): void {
                Route::post('/moderation-hint', [AiAdminController::class, 'moderationHint'])
                    ->name('api.v1.admin.ai.moderation-hint');
            });
    });
});
