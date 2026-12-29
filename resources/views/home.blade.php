
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>JobFinder | Find Your Dream Job</title>

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Segoe UI', sans-serif;
            background: #f5f7fb;
            color: #172033;
            line-height: 1.6;
        }

        a {
            text-decoration: none;
        }

        button {
            font-family: inherit;
            cursor: pointer;
        }

        header {
            background: #ffffff;
            border-bottom: 1px solid #e5eaf2;
            min-height: 76px;
            padding: 0 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: #2563eb;
            text-decoration: none;
        }

        .brand h1 {
            font-size: 23px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .brand i {
            font-size: 22px;
        }

        .main_nav {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .nav_link {
            color: #475569;
            font-size: 13px;
            font-weight: 600;
        }

        .nav_link:hover,
        .nav_link.active {
            color: #2563eb;
        }

        .post_btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #2563eb;
            color: #ffffff;
            padding: 11px 18px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 600;
            transition: 0.2s;
        }

        .post_btn:hover {
            background: #1d4ed8;
        }

        .hero {
            background: linear-gradient(120deg, #172554, #2563eb);
            color: #ffffff;
            text-align: center;
            padding: 75px 20px 85px;
        }

        .hero_badge {
            display: inline-block;
            background: rgba(255,255,255,0.12);
            color: #bfdbfe;
            padding: 7px 14px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 18px;
        }

        .hero h2 {
            font-size: clamp(30px, 5vw, 46px);
            line-height: 1.2;
            font-weight: 800;
            letter-spacing: -1.5px;
            margin-bottom: 15px;
        }

        .hero p {
            color: #dbeafe;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .search_container {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #ffffff;
            padding: 7px 8px 7px 18px;
            border-radius: 9px;
            max-width: 680px;
            margin: auto;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        .search_container i {
            color: #94a3b8;
        }

        .search_container input {
            flex: 1;
            min-width: 0;
            border: none;
            outline: none;
            padding: 13px 5px;
            font-size: 14px;
            color: #172033;
            background: transparent;
        }

        .search_container button {
            background: #2563eb;
            border: none;
            color: #ffffff;
            padding: 13px 23px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            transition: 0.2s;
        }

        .search_container button:hover {
            background: #1d4ed8;
        }

        main {
            max-width: 1200px;
            margin: 45px auto;
            padding: 0 25px;
        }

        .section_heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .section_heading h2 {
            font-size: 24px;
            font-weight: 750;
            color: #172033;
        }

        .section_heading p {
            color: #8993a4;
            font-size: 13px;
        }

        .job_count {
            background: #eff6ff;
            color: #2563eb;
            padding: 8px 13px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .content_layout {
            display: grid;
            grid-template-columns: 235px minmax(0, 1fr);
            gap: 24px;
            align-items: start;
        }

        .filter_sidebar {
            background: #ffffff;
            border: 1px solid #e5eaf2;
            border-radius: 10px;
            padding: 20px;
        }

        .filter_heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 16px;
            border-bottom: 1px solid #edf0f5;
        }

        .filter_heading h3 {
            font-size: 16px;
        }

        .filter_heading h3 i {
            color: #2563eb;
            margin-right: 5px;
        }

        .filter_heading a {
            color: #2563eb;
            font-size: 11px;
            font-weight: 600;
        }

        .filter_group {
            padding: 20px 0;
            border-bottom: 1px solid #edf0f5;
        }

        .filter_group h4 {
            font-size: 13px;
            margin-bottom: 14px;
        }

        .filter_option {
            display: flex;
            gap: 10px;
            align-items: center;
            margin-bottom: 13px;
            font-size: 12px;
            color: #64748b;
            cursor: pointer;
        }

        .filter_option input {
            width: 15px;
            height: 15px;
            accent-color: #2563eb;
            cursor: pointer;
        }

        .filter_btn {
            width: 100%;
            padding: 11px;
            margin-top: 18px;
            background: #2563eb;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            font-size: 12px;
            transition: 0.2s;
        }

        .filter_btn:hover {
            background: #1d4ed8;
        }

        .job_container {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            min-width: 0;
        }

        .job_list {
            background: #ffffff;
            border: 1px solid #e5eaf2;
            border-radius: 10px;
            padding: 22px;
            transition: 0.25s ease;
            min-width: 0;
        }

        .job_list:hover {
            border-color: #93b4fa;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(37,99,235,0.07);
        }

        .job_card_top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 17px;
        }

        .company_icon {
            width: 42px;
            height: 42px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #eff6ff;
            color: #2563eb;
            border-radius: 9px;
            font-size: 19px;
        }

        .job_type {
            display: inline-block;
            background: #eaf1ff;
            color: #2563eb;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 10px;
            font-weight: 700;
        }

        .job_title {
            font-size: 17px;
            font-weight: 700;
            color: #172033;
            margin-bottom: 5px;
            overflow-wrap: anywhere;
        }

        .company_name {
            font-size: 12px;
            color: #64748b;
            margin-bottom: 12px;
        }

        .job_description {
            font-size: 12px;
            color: #8993a4;
            line-height: 1.7;
            margin-bottom: 17px;
            overflow-wrap: anywhere;
        }

        .job_details {
            display: flex;
            flex-wrap: wrap;
            gap: 10px 14px;
            padding: 15px 0;
            border-top: 1px solid #edf0f5;
        }

        .job_details span {
            font-size: 11px;
            color: #64748b;
        }

        .job_details i {
            color: #2563eb;
            margin-right: 4px;
        }

        .job_details .job_salary {
            color: #2563eb;
            font-weight: 700;
        }

        .job_card_bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            padding-top: 15px;
            border-top: 1px solid #edf0f5;
        }

        .job_created {
            font-size: 10px;
            color: #94a3b8;
        }

        .apply_btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: #2563eb;
            color: #ffffff;
            padding: 9px 14px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
            transition: 0.2s;
        }

        .apply_btn:hover {
            background: #1d4ed8;
        }

        .empty_jobs {
            grid-column: 1 / -1;
            text-align: center;
            padding: 60px 20px;
            background: #ffffff;
            border: 1px solid #e5eaf2;
            border-radius: 10px;
        }

        .empty_jobs i {
            font-size: 35px;
            color: #2563eb;
            margin-bottom: 15px;
        }

        .empty_jobs h3 {
            font-size: 18px;
            margin-bottom: 5px;
        }

        .empty_jobs p {
            font-size: 12px;
            color: #94a3b8;
        }

        footer {
            margin-top: 75px;
            padding: 25px;
            background: #172554;
            color: #bfdbfe;
            text-align: center;
            font-size: 12px;
        }

        @media (max-width: 950px) {
            .content_layout {
                grid-template-columns: 210px minmax(0, 1fr);
                gap: 15px;
            }

            .job_container {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 650px) {
            header {
                padding: 15px 5%;
            }

            .brand h1 {
                font-size: 19px;
            }

            .main_nav {
                gap: 12px;
            }

            .hero {
                padding: 50px 18px;
            }

            .content_layout {
                grid-template-columns: 1fr;
            }

            .job_container {
                grid-template-columns: 1fr;
            }

            .section_heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .search_container {
                flex-wrap: wrap;
            }

            .search_container input {
                flex: 1;
            }

            .search_container button {
                width: 100%;
            }

            main {
                margin-top: 30px;
                padding: 0 15px;
            }
        }

        @media (max-width: 400px) {
            .job_card_bottom {
                align-items: flex-start;
                flex-direction: column;
            }

            .main_nav {
                gap: 9px;
            }

            .post_btn {
                padding: 9px 11px;
                font-size: 11px;
            }

            .nav_link {
                font-size: 12px;
            }
        }
    </style>
</head>

<body>

    <header>
        <a href="{{ route('home') }}" class="brand">
            <i class="fa fa-briefcase"></i>
            <h1>JobFinder</h1>
        </a>

        <nav class="main_nav">
            <a href="{{ route('home') }}" class="nav_link active">
                Home
            </a>

            <a href="{{ route('create_job') }}" class="post_btn">
                <i class="fa fa-plus"></i>
                Post Job
            </a>
        </nav>
    </header>

    <section class="hero">

        <span class="hero_badge">YOUR NEXT OPPORTUNITY STARTS HERE</span>

        <h2>Find Your Dream Job</h2>

        <p>Discover opportunities and take the next step in your career.</p>

        <form action="{{ route('home') }}" method="GET" class="search_container">

            <i class="fa fa-search"></i>

            <input
                type="text"
                name="search"
                placeholder="Search job title, company or location..."
                value="{{ request('search') }}"
            >

            @foreach ((array) request('settings', []) as $setting)
                <input type="hidden" name="settings[]" value="{{ $setting }}">
            @endforeach

            @foreach ((array) request('types', []) as $type)
                <input type="hidden" name="types[]" value="{{ $type }}">
            @endforeach

            <button type="submit">Search Jobs</button>

        </form>

    </section>

    <main>

        <div class="section_heading">
            <div>
                <h2>Explore Jobs</h2>
                <p>Find opportunities that match your interests.</p>
            </div>

            <span class="job_count">
                {{ $jobs->count() }} Jobs Found
            </span>
        </div>

        <div class="content_layout">

            <aside class="filter_sidebar">

                <div class="filter_heading">
                    <h3>
                        <i class="fa fa-sliders"></i>
                        Filters
                    </h3>

                    <a href="{{ route('home') }}">Clear all</a>
                </div>

                <form action="{{ route('home') }}" method="GET">

                    <input
                        type="hidden"
                        name="search"
                        value="{{ request('search') }}"
                    >

                    <div class="filter_group">

                        <h4>Work Setting</h4>

                        <label class="filter_option">
                            <input
                                type="checkbox"
                                name="settings[]"
                                value="remote"
                                {{ in_array('remote', (array) request('settings', [])) ? 'checked' : '' }}
                            >
                            Remote
                        </label>

                        <label class="filter_option">
                            <input
                                type="checkbox"
                                name="settings[]"
                                value="hybrid"
                                {{ in_array('hybrid', (array) request('settings', [])) ? 'checked' : '' }}
                            >
                            Hybrid
                        </label>

                        <label class="filter_option">
                            <input
                                type="checkbox"
                                name="settings[]"
                                value="onsite"
                                {{ in_array('onsite', (array) request('settings', [])) ? 'checked' : '' }}
                            >
                            Onsite
                        </label>

                    </div>

                    <div class="filter_group">

                        <h4>Employment Type</h4>

                        <label class="filter_option">
                            <input
                                type="checkbox"
                                name="types[]"
                                value="FULLTIME"
                                {{ in_array('FULLTIME', (array) request('types', [])) ? 'checked' : '' }}
                            >
                            Full Time
                        </label>

                        <label class="filter_option">
                            <input
                                type="checkbox"
                                name="types[]"
                                value="PARTTIME"
                                {{ in_array('PARTTIME', (array) request('types', [])) ? 'checked' : '' }}
                            >
                            Part Time
                        </label>

                        <label class="filter_option">
                            <input
                                type="checkbox"
                                name="types[]"
                                value="CONTRACT"
                                {{ in_array('CONTRACT', (array) request('types', [])) ? 'checked' : '' }}
                            >
                            Contract
                        </label>

                        <label class="filter_option">
                            <input
                                type="checkbox"
                                name="types[]"
                                value="INTERNSHIP"
                                {{ in_array('INTERNSHIP', (array) request('types', [])) ? 'checked' : '' }}
                            >
                            Internship
                        </label>

                    </div>

                    <button type="submit" class="filter_btn">
                        Apply Filters
                    </button>

                </form>

            </aside>

            <section class="job_container">

                @if ($jobs->isNotEmpty())

                    @foreach ($jobs as $job)

                        <div class="job_list">

                            <div class="job_card_top">

                                <div class="company_icon">
                                    <i class="fa fa-building"></i>
                                </div>

                                <span class="job_type">
                                    {{ $job->role_type }}
                                </span>

                            </div>

                            <h2 class="job_title">
                                {{ $job->role_name }}
                            </h2>

                            <p class="company_name">
                                <i class="fa fa-building-o"></i>
                                {{ $job->role_company }}
                            </p>

                            <p class="job_description">
                                {{ Str::words(strip_tags($job->role_description), 20) }}
                            </p>

                            <div class="job_details">

                                <span>
                                    <i class="fa fa-map-marker"></i>
                                    {{ $job->role_location }}
                                </span>

                                <span class="job_salary">
                                    <i class="fa fa-money"></i>
                                    {{ $job->role_salary }}
                                </span>

                                <span>
                                    <i class="fa fa-signal"></i>
                                    {{ $job->role_level }}
                                </span>

                                <span>
                                    <i class="fa fa-laptop"></i>
                                    {{ $job->role_settings }}
                                </span>

                            </div>

                            <div class="job_card_bottom">

                                <span class="job_created">
                                    <i class="fa fa-clock-o"></i>
                                    {{ $job->created_at->diffForHumans() }}
                                </span>

                                <a
                                    href="{{ route('application', ['role_id' => $job->id]) }}"
                                    class="apply_btn"
                                >
                                    Apply Now
                                    <i class="fa fa-arrow-right"></i>
                                </a>

                            </div>

                        </div>

                    @endforeach

                @else

                    <div class="empty_jobs">
                        <i class="fa fa-search"></i>
                        <h3>No Jobs Found</h3>
                        <p>Try changing your search keywords or filters.</p>
                    </div>

                @endif

            </section>

        </div>

    </main>

    <footer>
        <p>&copy; 2026 JobFinder. All rights reserved.</p>
    </footer>

</body>
</html>
