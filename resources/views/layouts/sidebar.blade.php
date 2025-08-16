<div class="sidebar" data-background-color="dark">
    <div class="sidebar-logo">
        <!-- Logo Header -->
        <div class="logo-header" data-background-color="dark">
            <h2>Dashboard</h2>
            <div class="nav-toggle">
                <button class="btn btn-toggle toggle-sidebar">
                    <i class="gg-menu-right"></i>
                </button>
                <button class="btn btn-toggle sidenav-toggler">
                    <i class="gg-menu-left"></i>
                </button>
            </div>
            <button class="topbar-toggler more">
                <i class="gg-more-vertical-alt"></i>
            </button>
        </div>
        <!-- End Logo Header -->
    </div>
    <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
            <ul class="nav nav-secondary">
                @if (auth()->user()->role === 'admin')
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}">
                            <i class="fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('cms.view') }}">
                            <i class="fas fa-cogs"></i>
                            <p>CMS</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('user.view') }}">
                            <i class="fas fa-cogs"></i>
                            <p>User Data Show</p>
                        </a>
                    </li>
               @else
    <!-- Dashboard -->
<li class="nav-item">
    <a data-bs-toggle="collapse" href="#dashboardMenu">
        <i class="fas fa-tachometer-alt"></i>
        <p>Dashboard</p>
        <span class="caret"></span>
    </a>
    <div class="collapse" id="dashboardMenu">
        <ul class="nav nav-collapse">
            <li><a href="{{ route('overview') }}"><span class="sub-item">Overview (All Campaigns)</span></a></li>
            <li><a href="{{ route('campaignbyplatform') }}"><span class="sub-item">Campaign by Platform</span></a></li>
            <li><a href="{{ route('topperformingcampaigns') }}"><span class="sub-item">Top Performing Campaigns</span></a></li>
            <li><a href="{{ route('dailyperformanceTrends') }}"><span class="sub-item">Daily Performance Trends</span></a></li>
            <li><a href="{{ route('trending') }}"><span class="sub-item">Trending Campaigns</span></a></li>
            <li><a href="{{ route('campaign-health') }}"><span class="sub-item">Campaign Health Status</span></a></li>
        </ul>
    </div>
</li>

<li class="nav-item">
    <a data-bs-toggle="collapse" href="#alertsMenu">
        <i class="fas fa-bell"></i>
        <p>Alerts & Notifications</p>
        <span class="caret"></span>
    </a>
    <div class="collapse" id="alertsMenu">
        <ul class="nav nav-collapse">
            <li><a href="{{ route('keywords_alerts') }}"><span class="sub-item">Keywords Alerts</span></a></li>
            <li><a href="{{ route('competitors_alerts') }}"><span class="sub-item">Competitors Alerts</span></a></li>
        </ul>
    </div>
</li>


    <!-- My Campaigns -->
    <li class="nav-item">
        <a data-bs-toggle="collapse" href="#myCampaigns">
            <i class="fas fa-bullseye"></i>
            <p>My Campaigns</p>
            <span class="caret"></span>
        </a>
        <div class="collapse" id="myCampaigns">
            <ul class="nav nav-collapse">
                <li><a href="{{ route('campaign_list') }}"><span class="sub-item">Campaign List</span></a></li>
                <!-- <li><a href="#"><span class="sub-item">Add New Campaign</span></a></li> -->
                <li><a href="{{ route('performance_metrics') }}"><span class="sub-item">Performance Metrics View</span></a></li>
                <li><a href="{{ route('adCreativeGallery') }}"><span class="sub-item">Ad Creative Gallery</span></a></li>
                <li><a href="{{ route('conversionfunnel') }}"><span class="sub-item">Conversion Funnel Overview</span></a></li>
                <li><a href="{{ route('budgetUtilization') }}"><span class="sub-item">Budget Utilization Tracker</span></a></li>
            </ul>
        </div>
    </li>

    <!-- Competitor Intelligence -->
    <li class="nav-item">
        <a data-bs-toggle="collapse" href="#competitorIntelligence">
            <i class="fas fa-user-secret"></i>
            <p>Competitor Intelligence</p>
            <span class="caret"></span>
        </a>
        <div class="collapse" id="competitorIntelligence">
            <ul class="nav nav-collapse">
                <li><a href="{{ route('overview') }}"><span class="sub-item">Competitor Overview Dashboard</span></a></li>
                <li><a href="{{ route('platformwise') }}"><span class="sub-item">Platform-Wise Activity</span></a></li>
                <li><a href="{{ route('competitorAdCreatives') }}"><span class="sub-item">Ad Creatives</span></a></li>
                <li><a href="{{ route('launchtimeline') }}"><span class="sub-item">Launch Timeline</span></a></li>
                <li><a href="{{ route('adEngagementTrend') }}"><span class="sub-item">Ad Engagement Trends</span></a></li>
                <li><a href="{{ route('budgetfrequency') }}"><span class="sub-item">Budget & Frequency</span></a></li>
                <li><a href="{{ route('adsLibrary') }}"><span class="sub-item">Ad Library</span></a></li>
                <li><a href="{{ route('channelPresence') }}"><span class="sub-item">Channel Presence</span></a></li>
            </ul>
        </div>
    </li>

    <!-- Compare & Benchmark -->
    <li class="nav-item">
        <a data-bs-toggle="collapse" href="#compareBenchmark">
            <i class="fas fa-balance-scale"></i>
            <p>Compare & Benchmark</p>
            <span class="caret"></span>
        </a>
        <div class="collapse" id="compareBenchmark">
            <ul class="nav nav-collapse">
                <li><a href="{{route('campaigncomparison')}}"><span class="sub-item">Campaign Comparison</span></a></li>
                <!-- <li><a href="#"><span class="sub-item">Platform SOV</span></a></li>
                <li><a href="#"><span class="sub-item">Creative Benchmark</span></a></li>
                <li><a href="#"><span class="sub-item">Industry Averages</span></a></li>
                <li><a href="#"><span class="sub-item">Brand Positioning</span></a></li> -->
                <li><a href="{{ route('liveAds') }}"><span class="sub-item">Live Ads</span></a></li>
                <li><a href="{{ route('adHistory') }}"><span class="sub-item">Ad History</span></a></li>
            </ul>
        </div>
    </li>

    <!-- Campaign Planner -->
    <li class="nav-item">
        <a data-bs-toggle="collapse" href="#campaignPlanner">
            <i class="fas fa-calendar-check"></i>
            <p>Campaign Planner</p>
            <span class="caret"></span>
        </a>
        <div class="collapse" id="campaignPlanner">
            <ul class="nav nav-collapse">
                <li><a href="{{ ('audience-targeting') }}"><span class="sub-item">Audience Targeting</span></a></li>
                <li><a href="{{ ('performanceBenchmarks') }}"><span class="sub-item">Performance Benchmarks</span></a></li>
                <li><a href="{{ route('index') }}"><span class="sub-item">Channel & Budget Tool</span></a></li>
                <!-- <li><a href="#"><span class="sub-item">Competitor Gap Finder</span></a></li>
                <li><a href="#"><span class="sub-item">Recommended Ad Formats</span></a></li>
                <li><a href="#"><span class="sub-item">Launch Calendar</span></a></li> -->
            </ul>
        </div>
    </li>

    <!-- Reports & Downloads -->
    <!-- <li class="nav-item">
        <a data-bs-toggle="collapse" href="#reportsDownloads">
            <i class="fas fa-download"></i>
            <p>Reports & Downloads</p>
            <span class="caret"></span>
        </a>
        <div class="collapse" id="reportsDownloads">
            <ul class="nav nav-collapse">
                <li><a href="#"><span class="sub-item">Custom Report Builder</span></a></li>
                <li><a href="#"><span class="sub-item">Weekly & Monthly Reports</span></a></li>
                <li><a href="#"><span class="sub-item">Competitor Summary</span></a></li>
                <li><a href="#"><span class="sub-item">Campaign Snapshots</span></a></li>
                <li><a href="#"><span class="sub-item">Email Reports</span></a></li>
            </ul>
        </div>
    </li> -->

    <!-- Integrations -->
    <!-- <li class="nav-item">
        <a data-bs-toggle="collapse" href="#integrations">
            <i class="fas fa-plug"></i>
            <p>Integrations</p>
            <span class="caret"></span>
        </a>
        <div class="collapse" id="integrations">
            <ul class="nav nav-collapse">
                <li><a href="#"><span class="sub-item">Ad Platform Connections</span></a></li>
                <li><a href="#"><span class="sub-item">Data Import</span></a></li>
                <li><a href="#"><span class="sub-item">Webhooks & API Config</span></a></li>
                <li><a href="#"><span class="sub-item">CRM / Slack / Email</span></a></li>
            </ul>
        </div>
    </li> -->

    <!-- User & Team Settings -->
    <!-- <li class="nav-item">
        <a data-bs-toggle="collapse" href="#userSettings">
            <i class="fas fa-users-cog"></i>
            <p>User & Team Settings</p>
            <span class="caret"></span>
        </a>
        <div class="collapse" id="userSettings">
            <ul class="nav nav-collapse">
                <li><a href="#"><span class="sub-item">Manage Users & Roles</span></a></li>
                <li><a href="#"><span class="sub-item">Access Levels</span></a></li>
                <li><a href="#"><span class="sub-item">Notifications Preferences</span></a></li>
                <li><a href="#"><span class="sub-item">Audit Logs</span></a></li>
            </ul>
        </div>
    </li> -->

    <!-- Account & Billing -->
    <!-- <li class="nav-item">
        <a data-bs-toggle="collapse" href="#accountBilling">
            <i class="fas fa-wallet"></i>
            <p>Account & Billing</p>
            <span class="caret"></span>
        </a>
        <div class="collapse" id="accountBilling">
            <ul class="nav nav-collapse">
                <li><a href="#"><span class="sub-item">My Profile</span></a></li>
                <li><a href="#"><span class="sub-item">Subscription Plan</span></a></li>
                <li><a href="#"><span class="sub-item">Invoices & Payments</span></a></li>
                <li><a href="#"><span class="sub-item">Usage Limits</span></a></li>
                <li><a href="#"><span class="sub-item">Cancel / Pause</span></a></li>
            </ul>
        </div>
    </li> -->

    <!-- Help & Support -->
    <!-- <li class="nav-item">
        <a data-bs-toggle="collapse" href="#helpSupport">
            <i class="fas fa-question-circle"></i>
            <p>Help & Support</p>
            <span class="caret"></span>
        </a>
        <div class="collapse" id="helpSupport">
            <ul class="nav nav-collapse">
                <li><a href="#"><span class="sub-item">FAQs & Docs</span></a></li>
                <li><a href="#"><span class="sub-item">Video Tutorials</span></a></li>
                <li><a href="#"><span class="sub-item">Chat Support</span></a></li>
                <li><a href="#"><span class="sub-item">Report a Bug</span></a></li>
                <li><a href="#"><span class="sub-item">Feature Requests</span></a></li>
            </ul>
        </div>
    </li> -->
        <li class="nav-item">
            <a href="{{ route('reportsdownloads') }}">
                <i class="fas fa-download"></i>
            <p>Reports & Downloads</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('integration') }}">
                <i class="fas fa-plug"></i>
                <p>Integrations</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('userteamsettings') }}">
                <i class="fas fa-users-cog"></i>
                <p>User & Team Settings</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('account_billing') }}">
                <i class="fas fa-wallet"></i>
                <p>Account & Billing</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('help_support') }}">
                <i class="fas fa-question-circle"></i>
                <p>Help & Support</p>
            </a>
        </li>
@endif



              
                <li class="nav-item">
                    <a href="{{ route('profile') }}">
                        <i class="fas fa-cogs"></i>
                        <p>My Profile</p>
                    </a>
                </li>

                <!-- Centered Logout -->
                <li class="nav-item" style="text-align: center;">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" style="margin-left: 17px;"
                            class="nav-link text-white bg-transparent border-0">
                            <i class="fas fa-sign-out-alt"></i>
                            Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</div>
