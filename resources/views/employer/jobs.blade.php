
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



.admin_page {
    max-width: 1200px;
    margin: 50px auto;
    padding: 0 25px;
    color: #172033;
}



.admin_header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 35px;
}

.admin_label {
    color: #2563eb;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.5px;
}

.admin_header h2 {
    font-size: 30px;
    font-weight: 800;
    letter-spacing: -1px;
    margin: 5px 0;
    color: #172033;
}

.admin_header p {
    color: #8993a4;
    font-size: 13px;
}

.dashboard_navigation {
    margin-bottom: 25px;
}

.dashboard_navigation a {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    color: #2563eb;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
}

.dashboard_navigation a:hover {
    color: #1d4ed8;
}

.add_job_btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    background: #2563eb;
    color: white;
    padding: 12px 18px;
    border-radius: 7px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    transition: 0.2s ease;
    white-space: nowrap;
}

.add_job_btn:hover {
    background: #1d4ed8;
    box-shadow: 0 5px 15px rgba(37,99,235,0.15);
}

/* =========================
   SUCCESS / ERROR MESSAGES
========================= */

.flash_message {
    background: #eff6ff;
    color: #1d4ed8;
    border: 1px solid #bfdbfe;
    border-radius: 8px;
    padding: 14px 18px;
    margin-bottom: 22px;
    font-size: 13px;
}

.flash_message ul {
    padding-left: 20px;
}

.flash_message li {
    margin-bottom: 4px;
}

/* =========================
   STATISTICS
========================= */

.admin_stats {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 18px;
    margin-bottom: 45px;
}

.stat_card {
    background: white;
    border: 1px solid #e5eaf2;
    border-radius: 10px;
    padding: 22px;
    transition: 0.2s ease;
}

.stat_card:hover {
    border-color: #bfdbfe;
}

.stat_card span {
    color: #8993a4;
    font-size: 12px;
}

.stat_card h3 {
    margin-top: 8px;
    font-size: 25px;
    font-weight: 700;
    color: #2563eb;
}

/* =========================
   MANAGEMENT HEADING
========================= */

.management_heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.management_heading h3 {
    font-size: 19px;
    font-weight: 700;
    color: #172033;
}

.management_heading span {
    color: #8993a4;
    font-size: 12px;
}

/* =========================
   JOB GRID
========================= */

.admin_page .job_container {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
}

/* =========================
   JOB CARD
========================= */

.admin_page .job_list {
    background: #ffffff;
    border: 1px solid #e5eaf2;
    border-radius: 10px;
    padding: 23px;
    transition: 0.25s ease;
}

.admin_page .job_list:hover {
    border-color: #93b4fa;
    box-shadow: 0 8px 25px rgba(37,99,235,0.07);
    transform: translateY(-3px);
}

/* CARD TOP */

.job_card_top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 12px;
}

.job_reference {
    font-size: 10px;
    font-weight: 700;
    color: #2563eb;
    letter-spacing: 1px;
}

.job_title {
    font-size: 19px;
    font-weight: 700;
    margin: 5px 0;
    color: #172033;
    overflow-wrap: anywhere;
}

.job_company {
    color: #8993a4;
    font-size: 13px;
}

.job_type {
    background: #eff6ff;
    color: #2563eb;
    padding: 5px 10px;
    border-radius: 5px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

/* =========================
   DESCRIPTION
========================= */

.job_description {
    color: #8993a4;
    font-size: 13px;
    line-height: 1.7;
    margin: 18px 0;
}

/* =========================
   JOB DETAILS
========================= */

.job_details {
    display: flex;
    flex-wrap: wrap;
    gap: 12px 16px;
    padding: 15px 0;
    border-top: 1px solid #edf0f5;
    border-bottom: 1px solid #edf0f5;
}

.job_details span {
    font-size: 11px;
    color: #64748b;
}

.job_details i {
    color: #2563eb;
    margin-right: 4px;
}

/* =========================
   CARD BOTTOM
========================= */

.job_card_bottom {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-top: 18px;
}

.job_created {
    color: #94a3b8;
    font-size: 11px;
}

.admin_actions {
    display: flex;
    align-items: center;
    gap: 8px;
}

/* DELETE FORM RESET */

.admin_actions form {
    margin: 0;
    padding: 0;
    border: none;
    background: transparent;
    box-shadow: none;
}

/* =========================
   EDIT / DELETE BUTTONS
========================= */

.edit_btn,
.delete_btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 9px 12px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 600;
    text-decoration: none;
    transition: 0.2s ease;
    font-family: inherit;
}

/* EDIT */

.edit_btn {
    background: #eff6ff;
    border: 1px solid #dbeafe;
    color: #2563eb;
}

.edit_btn:hover {
    background: #dbeafe;
    border-color: #bfdbfe;
}

/* DELETE */

.delete_btn {
    background: #fff5f5;
    border: 1px solid #fee2e2;
    color: #dc2626;
    cursor: pointer;
}

.delete_btn:hover {
    background: #fee2e2;
}

/* =========================
   EMPTY STATE
========================= */

.empty_jobs {
    grid-column: 1 / -1;
    text-align: center;
    padding: 65px 20px;
    background: white;
    border: 1px dashed #bfdbfe;
    border-radius: 10px;
}

.empty_jobs i {
    font-size: 32px;
    color: #2563eb;
    margin-bottom: 15px;
}

.empty_jobs h3 {
    font-size: 17px;
    color: #172033;
}

.empty_jobs p {
    color: #8993a4;
    font-size: 13px;
    margin: 5px 0 20px;
}

/* =========================
   RESPONSIVE
========================= */

@media (max-width: 800px) {

    .admin_page .job_container {
        grid-template-columns: 1fr;
    }

    .admin_header {
        align-items: flex-start;
        gap: 20px;
    }

    .job_card_bottom {
        flex-wrap: wrap;
    }
}

@media (max-width: 500px) {

    .admin_page {
        padding: 0 15px;
        margin: 30px auto;
    }

    .admin_header {
        flex-direction: column;
    }

    .admin_header h2 {
        font-size: 25px;
    }

    .admin_stats {
        grid-template-columns: 1fr;
    }

    .management_heading {
        align-items: flex-start;
        flex-direction: column;
        gap: 5px;
    }

    .job_card_top {
        flex-direction: column;
    }

    .job_card_bottom {
        flex-direction: column;
        align-items: flex-start;
    }

    .admin_actions {
        width: 100%;
    }

    .admin_actions form {
        flex: 1;
    }

    .edit_btn,
    .delete_btn {
        width: 100%;
    }
}
</style>



  
 <div class="admin_page">

    <!-- HEADER -->
    <div class="admin_header">
        <div>
            <span class="admin_label">EMPLOYER DASHBOARD</span>
            <h2>Manage Jobs</h2>
            <p>Manage your published job opportunities.</p>
        </div>

        <a href="{{ url('/postjob') }}" class="add_job_btn">
            <i class="fa fa-plus"></i>
            Add New Job
        </a>
    </div>
    <div class="dashboard_navigation">
    <a href="{{ route('home') }}">
        <i class="fa fa-home"></i> Back to Home
    </a>
</div>

    <!-- SUCCESS MESSAGE -->
    @if(session('success'))
        <div class="flash_message">
            {{ session('success') }}
        </div>
    @endif

    <!-- VALIDATION ERRORS -->
    @if($errors->any())
        <div class="flash_message">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- MANAGEMENT HEADING -->
    <div class="management_heading">
        <h3>Published Jobs</h3>
        <span>{{ $jobs->count() }} jobs found</span>
    </div>

    <!-- JOB CONTAINER -->
    <div class="job_container">

        @forelse($jobs as $job)

            <div class="job_list">

                <!-- CARD TOP -->
                <div class="job_card_top">

                    <div>
                        <span class="job_reference">
                            JOB #{{ $job->id }}
                        </span>

                        <h2 class="job_title">
                            {{ $job->role_name }}
                        </h2>

                        <p class="job_company">
                            {{ $job->role_company }}
                        </p>
                    </div>

                    <span class="job_type">
                        {{ $job->role_type }}
                    </span>

                </div>

                <!-- DESCRIPTION -->
                <p class="job_description">
                    {{ \Illuminate\Support\Str::words(strip_tags($job->role_description), 20) }}
                </p>

                <!-- JOB DETAILS -->
                <div class="job_details">

                    <span>
                        <i class="fa fa-map-marker"></i>
                        {{ $job->role_location }}
                    </span>

                    <span>
                        <i class="fa-solid fa-money-check-dollar"></i>
                        {{ $job->role_salary }}
                    </span>

                    <span>
                        <i class="fa fa-signal"></i>
                        {{ $job->role_level }}
                    </span>

                    <span>
                        <i class="fa fa-building"></i>
                        {{ $job->role_settings }}
                    </span>

                </div>

                <!-- CARD BOTTOM -->
                <div class="job_card_bottom">

                    <span class="job_created">
                        <i class="fa fa-calendar"></i>
                        {{ $job->created_at->format('Y-m-d') }}
                    </span>

                    <div class="admin_actions">

                        <!-- EDIT -->
                        <a
                            href="{{ route('jobs.edit', $job->id) }}"
                            class="edit_btn"
                        >
                            <i class="fa fa-edit"></i>
                            Edit
                        </a>

                        <!-- DELETE -->
                        <form
                            action="{{ route('jobs.destroy', $job->id) }}"
                            method="POST"
                            onsubmit="return confirm('Are you sure you want to delete this job?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="delete_btn">
                                <i class="fa fa-trash"></i>
                                Delete
                            </button>

                        </form>

                    </div>

                </div>

            </div>

        @empty

            <div class="empty_jobs">
                <i class="fa fa-briefcase"></i>

                <h3>No jobs available</h3>

                <p>You haven't posted any jobs yet.</p>

                <a href="{{ url('/postjob') }}" class="add_job_btn">
                    Post Your First Job
                </a>
            </div>

        @endforelse

    </div>

</div>