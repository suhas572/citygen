<?php

namespace App\Providers;

use App\Contracts\Auth\OtpSender;
use App\Contracts\Auth\SocialIdentityVerifier;
use App\Contracts\Navigation\PlaceSearchProvider;
use App\Contracts\Navigation\RouteProvider;
use App\Contracts\Notifications\PushGateway;
use App\Contracts\Storage\ObjectStorageGateway;
use App\Models\User;
use App\Services\Admin\AuditLogService;
use App\Services\Admin\RoleAssignmentService;
use App\Services\Adopt\AdoptAreaService;
use App\Services\Ai\AiAssistService;
use App\Services\Auth\LogOtpSender;
use App\Services\Auth\SocialIdentityVerifierService;
use App\Services\Badges\BadgeProgressCalculator;
use App\Services\Badges\BadgeService;
use App\Services\Categories\CategoryService;
use App\Services\Challenges\ChallengeService;
use App\Services\Government\GovernmentStructureService;
use App\Services\Government\GovOrganizationService;
use App\Services\Government\TransparencyService;
use App\Services\Leaderboards\LeaderboardService;
use App\Services\Media\ReportMediaService;
use App\Services\Moderation\ModerationService;
use App\Services\Navigation\Mapbox\MapboxClient;
use App\Services\Navigation\MapboxPlaceSearchProvider;
use App\Services\Navigation\MapboxRouteProvider;
use App\Services\Navigation\MockPlaceSearchProvider;
use App\Services\Navigation\MockRouteProvider;
use App\Services\Navigation\NavigationHazardMonitor;
use App\Services\Navigation\NavigationPlaceService;
use App\Services\Navigation\NavigationRouteService;
use App\Services\Navigation\NavigationSessionService;
use App\Services\Navigation\RouteHazardEvaluator;
use App\Services\Navigation\SaferRouteSelector;
use App\Services\Notifications\DevicePushTokenService;
use App\Services\Notifications\LogPushGateway;
use App\Services\Notifications\NotificationDispatcher;
use App\Services\Notifications\NotificationPreferenceService;
use App\Services\Notifications\NotificationService;
use App\Services\Platform\AppSettingsService;
use App\Services\Platform\ConfigDeliveryService;
use App\Services\Platform\FeatureFlagService;
use App\Services\Platform\PlatformHealthService;
use App\Services\Platform\ProductionReadinessService;
use App\Services\Polls\PollService;
use App\Services\Reports\DuplicateReportDetector;
use App\Services\Reports\ReportAgingService;
use App\Services\Reports\ReportConfidenceService;
use App\Services\Reports\ReportService;
use App\Services\Reputation\ReputationService;
use App\Services\Rewards\CivicCoinService;
use App\Services\Rewards\LevelService;
use App\Services\Rewards\XpService;
use App\Services\Security\TokenRevocationService;
use App\Services\Sos\SosService;
use App\Services\Storage\LaravelObjectStorageGateway;
use App\Support\Rbac\AdminRole;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ObjectStorageGateway::class, function () {
            $disk = config('citygen.storage.media_disk', 'media');

            return new LaravelObjectStorageGateway($disk);
        });

        $this->app->singleton(OtpSender::class, LogOtpSender::class);
        $this->app->singleton(SocialIdentityVerifier::class, SocialIdentityVerifierService::class);
        $this->app->singleton(AuditLogService::class);
        $this->app->singleton(RoleAssignmentService::class);
        $this->app->singleton(CategoryService::class);
        $this->app->singleton(ReportService::class);
        $this->app->singleton(ReportAgingService::class);
        $this->app->singleton(ReportConfidenceService::class);
        $this->app->singleton(PushGateway::class, LogPushGateway::class);
        $this->app->singleton(NotificationPreferenceService::class);
        $this->app->singleton(NotificationService::class);
        $this->app->singleton(NotificationDispatcher::class);
        $this->app->singleton(DevicePushTokenService::class);
        $this->app->singleton(LevelService::class);
        $this->app->singleton(XpService::class);
        $this->app->singleton(ReputationService::class);
        $this->app->singleton(BadgeProgressCalculator::class);
        $this->app->singleton(BadgeService::class);
        $this->app->singleton(LeaderboardService::class);
        $this->app->singleton(ChallengeService::class);
        $this->app->singleton(CivicCoinService::class);
        $this->app->singleton(MapboxClient::class, function (): MapboxClient {
            return new MapboxClient((string) config('citygen.navigation.mapbox_access_token'));
        });

        $this->app->singleton(PlaceSearchProvider::class, function ($app): PlaceSearchProvider {
            if ($this->usesMapboxNavigation()) {
                return $app->make(MapboxPlaceSearchProvider::class);
            }

            return $app->make(MockPlaceSearchProvider::class);
        });

        $this->app->singleton(RouteProvider::class, function ($app): RouteProvider {
            if ($this->usesMapboxNavigation()) {
                return $app->make(MapboxRouteProvider::class);
            }

            return $app->make(MockRouteProvider::class);
        });
        $this->app->singleton(NavigationPlaceService::class);
        $this->app->singleton(NavigationRouteService::class);
        $this->app->singleton(NavigationSessionService::class);
        $this->app->singleton(NavigationHazardMonitor::class);
        $this->app->singleton(SaferRouteSelector::class);
        $this->app->singleton(RouteHazardEvaluator::class);
        $this->app->singleton(DuplicateReportDetector::class);
        $this->app->singleton(ReportMediaService::class);
        $this->app->singleton(ModerationService::class);
        $this->app->singleton(AppSettingsService::class);
        $this->app->singleton(FeatureFlagService::class);
        $this->app->singleton(ConfigDeliveryService::class);
        $this->app->singleton(PlatformHealthService::class);
        $this->app->singleton(ProductionReadinessService::class);
        $this->app->singleton(GovOrganizationService::class);
        $this->app->singleton(GovernmentStructureService::class);
        $this->app->singleton(GovernmentReportWorkflowService::class);
        $this->app->singleton(TransparencyService::class);
        $this->app->singleton(SosService::class);
        $this->app->singleton(AdoptAreaService::class);
        $this->app->singleton(PollService::class);
        $this->app->singleton(AiAssistService::class);
        $this->app->singleton(TokenRevocationService::class);
    }

    private function usesMapboxNavigation(): bool
    {
        $provider = (string) config('citygen.navigation.provider', 'mock');
        $token = (string) config('citygen.navigation.mapbox_access_token', '');

        return $provider === 'mapbox' && $token !== '';
    }

    public function boot(): void
    {
        Gate::before(function (User $user, string $ability): ?bool {
            if ($user->hasRole(AdminRole::SUPER_ADMIN, 'admin')) {
                return true;
            }

            return null;
        });
        RateLimiter::for('auth', function (Request $request) {
            $key = $request->ip().'|'.$request->input('email', $request->input('phone', 'guest'));

            return Limit::perMinute(10)->by($key);
        });

        RateLimiter::for('reports', function (Request $request) {
            $limit = (int) config('citygen.security.rate_limits.reports_per_minute', 20);

            return Limit::perMinute($limit)->by(
                $request->user()?->id ?: $request->ip(),
            );
        });

        RateLimiter::for('verifications', function (Request $request) {
            $limit = (int) config('citygen.security.rate_limits.verifications_per_minute', 30);

            return Limit::perMinute($limit)->by(
                $request->user()?->id ?: $request->ip(),
            );
        });

        RateLimiter::for('media', function (Request $request) {
            $limit = (int) config('citygen.security.rate_limits.media_per_minute', 15);

            return Limit::perMinute($limit)->by(
                $request->user()?->id ?: $request->ip(),
            );
        });

        RateLimiter::for('writes', function (Request $request) {
            $limit = (int) config('citygen.security.rate_limits.writes_per_minute', 60);

            return Limit::perMinute($limit)->by(
                $request->user()?->id ?: $request->ip(),
            );
        });
    }
}
