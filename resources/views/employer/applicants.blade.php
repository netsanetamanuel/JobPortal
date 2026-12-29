<style>
    <style>
/* ==============================
   GLOBAL
============================== */

* {
    box-sizing: border-box;
}

body {
    background: #f4f7fc;
    font-family: 'Inter', 'Segoe UI', sans-serif;
    color: #172b4d;
}

/* ==============================
   APPLICATIONS SECTION
============================== */

.applications_section {
    max-width: 950px;
    margin: 50px auto;
    padding: 0 25px;
}

/* HEADER */
/* =========================
   APPLICANTS HEADER
========================= */

.applicants_header {
    width: 100%;
    background: #ffffff;
    border-bottom: 1px solid #e5eaf2;
    padding: 18px 8%;
}

.applicants_header_content {
    max-width: 1200px;
    margin: auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.applicants_brand {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    color: #2563eb;
    font-size: 23px;
    font-weight: 800;
    text-decoration: none;
    letter-spacing: -0.5px;
}

.applicants_brand i {
    font-size: 22px;
}

.applicants_home_link {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    color: #2563eb;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    transition: 0.2s;
}

.applicants_home_link:hover {
    color: #1d4ed8;
}

@media (max-width: 600px) {
    .applicants_header {
        padding: 17px 20px;
    }

    .applicants_brand {
        font-size: 20px;
    }
}
.applications_section > h2 {
    font-size: 29px;
    font-weight: 750;
    letter-spacing: -0.8px;
    color: #172b4d;
    margin-bottom: 8px;
}

.section_subtitle {
    color: #8290a5;
    font-size: 14px;
    line-height: 1.6;
    margin-bottom: 30px;
}

/* ==============================
   APPLICATION CARD
============================== */

.application_container {
    position: relative;
    background: #ffffff;
    border: 1px solid #e3eaf3;
    border-radius: 11px;
    padding: 26px;
    margin-bottom: 20px;
    box-shadow: 0 5px 20px rgba(35, 76, 130, 0.035);
    transition: all 0.25s ease;
}

.application_container:hover {
    border-color: #b9d2f1;
    box-shadow: 0 9px 26px rgba(35, 76, 130, 0.07);
    transform: translateY(-2px);
}

/* ==============================
   APPLICANT INFORMATION
============================== */

.applicant_info {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    padding-bottom: 20px;
    border-bottom: 1px solid #edf1f7;
}

.applicant_info h3 {
    color: #243957;
    font-size: 19px;
    font-weight: 700;
    margin-bottom: 6px;
}

.applicant_email {
    display: inline-block;
    color: #8290a5;
    font-size: 13px;
    overflow-wrap: anywhere;
}

/* STATUS */

.application_status {
    display: inline-flex;
    align-items: center;
    background: #edf5ff;
    color: #3478c9;
    padding: 7px 12px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 700;
}

/* ==============================
   JOB INFORMATION
============================== */

.job_info {
    background: #f7faff;
    border: 1px solid #e8eff9;
    border-radius: 8px;
    padding: 17px 18px;
    margin-top: 20px;
}

.job_info h4,
.cover_letter h4,
.resume_section h4 {
    color: #3473bd;
    font-size: 13px;
    font-weight: 750;
    margin-bottom: 12px;
}

.job_info p {
    color: #667790;
    font-size: 13px;
    line-height: 1.8;
    margin-bottom: 5px;
}

.job_info p:last-child {
    margin-bottom: 0;
}

.job_info strong {
    color: #354c6b;
    font-weight: 650;
}

/* ==============================
   COVER LETTER
============================== */

.cover_letter {
    padding: 22px 0;
}

.cover_letter h4 {
    margin-bottom: 10px;
}

.cover_letter p {
    color: #667790;
    font-size: 13px;
    line-height: 1.8;
    white-space: pre-line;
    overflow-wrap: anywhere;
}

/* ==============================
   RESUME SECTION
============================== */

.resume_section {
    padding: 17px 0 21px;
    border-top: 1px solid #edf1f7;
}

.resume_section h4 {
    margin-bottom: 12px;
}

.resume_section p {
    color: #929fb0;
    font-size: 13px;
}

/* RESUME BUTTON */

.resume_btn {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    background: #edf5ff;
    color: #3473bd;
    border: 1px solid #d5e6fa;
    border-radius: 6px;
    padding: 10px 15px;
    font-size: 12px;
    font-weight: 650;
    text-decoration: none;
    transition: all 0.2s ease;
}

.resume_btn:hover {
    background: #deecfc;
    border-color: #b7d2f1;
    color: #205ba3;
}

/* ==============================
   APPLICATION ACTIONS
============================== */

.application_actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 10px;
    border-top: 1px solid #edf1f7;
    padding-top: 19px;
}

.application_actions form {
    margin: 0;
    padding: 0;
    background: transparent;
    border: none;
    box-shadow: none;
}

/* GENERAL BUTTON */

.application_actions button {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    gap: 7px;
    min-width: 105px;
    padding: 10px 19px;
    border: 1px solid transparent;
    border-radius: 6px;
    font-family: inherit;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s ease;
}

/* ACCEPT */

.accept_btn {
    background: #286bc2;
    border-color: #286bc2 !important;
    color: #ffffff;
}

.accept_btn:hover:not(:disabled) {
    background: #1f59a6;
    border-color: #1f59a6 !important;
    box-shadow: 0 4px 12px rgba(40, 107, 194, 0.15);
}

/* REJECT */

.reject_btn {
    background: #ffffff;
    border-color: #f0d8d8 !important;
    color: #c45b5b;
}

.reject_btn:hover:not(:disabled) {
    background: #fff3f3;
    border-color: #e9bcbc !important;
}

/* DISABLED BUTTONS */

.application_actions button:disabled {
    cursor: not-allowed;
    opacity: 0.8;
}

/* ==============================
   EMPTY STATE
============================== */

.empty_state {
    background: #ffffff;
    border: 1px dashed #cbd9eb;
    border-radius: 11px;
    padding: 60px 25px;
    text-align: center;
}

.empty_state h3 {
    color: #354c6b;
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 9px;
}

.empty_state p {
    color: #929fb0;
    font-size: 13px;
    line-height: 1.7;
}

/* ==============================
   RESPONSIVE DESIGN
============================== */

@media (max-width: 650px) {

    .applications_section {
        margin: 30px auto;
        padding: 0 15px;
    }

    .applications_section > h2 {
        font-size: 25px;
    }

    .application_container {
        padding: 20px;
    }

    .applicant_info {
        align-items: flex-start;
        flex-direction: column;
    }

    .application_actions {
        flex-direction: column;
        align-items: stretch;
    }

    .application_actions form {
        width: 100%;
    }

    .application_actions button {
        width: 100%;
    }

    .resume_btn {
        width: 100%;
        justify-content: center;
    }

    .empty_state {
        padding: 40px 18px;
    }
}

@media (max-width: 380px) {

    .application_container {
        padding: 16px;
    }

    .applications_section > h2 {
        font-size: 22px;
    }
}

</style>

<header class="applicants_header">

    <div class="applicants_header_content">

        <a href="{{ route('home') }}" class="applicants_brand">
            <i class="fa fa-briefcase"></i>
            JobFinder
        </a>

     

    </div>

</header>
<section class="applications_section">

    <h2>Job Applications</h2>
    <p class="section_subtitle">Review and manage submitted applications.</p>

    @if ($applications->isNotEmpty())

        @foreach ($applications as $application)

            <div class="application_container">

                <div class="applicant_info">
                    <div>
                        <h3>{{ $application->user_name }}</h3>
                        <span class="applicant_email">
                            {{ $application->user_email }}
                        </span>
                    </div>

                   
                </div>

               
<div class="job_info">
    <h4>Job Details</h4>

    <p>
        <strong>Position:</strong>
        {{ $application->job?->role_name ?? 'Job unavailable' }}
    </p>

    <p>
        <strong>Company:</strong>
        {{ $application->job?->role_company ?? 'Not available' }}
    </p>
</div>

<div class="cover_letter">
    <h4>Cover Letter</h4>
    <p>{{ $application->letter_txt }}</p>
</div>

<div class="resume_section">
    <h4>Applicant Resume</h4>

    @if ($application->resume_file)
        <a href="{{ Storage::url($application->resume_file) }}"
           target="_blank"
           rel="noopener noreferrer"
           class="resume_btn">
            View Resume (PDF)
        </a>
    @else
        <p>No resume uploaded.</p>
    @endif
</div>

<div class="application_actions">

    @if ($application->status === 'ACCEPTED')

        <button type="button" class="accept_btn" disabled>
            Accepted
        </button>

    @elseif ($application->status === 'REJECTED')

        <button type="button" class="reject_btn" disabled>
            Rejected
        </button>

    @else

        <form
            data-status="ACCEPTED"
            action="{{ route('application.status', [
                'id' => $application->application_id,
                'status' => 'ACCEPTED'
            ]) }}"
            method="POST">

            @csrf
            @method('PATCH')

            <button type="submit" class="accept_btn">
                Accept
            </button>
        </form>

        <form
            data-status="REJECTED"
            action="{{ route('application.status', [
                'id' => $application->application_id,
                'status' => 'REJECTED'
            ]) }}"
            method="POST">

            @csrf
            @method('PATCH')

            <button type="submit" class="reject_btn">
                Reject
            </button>
        </form>

    @endif

</div>

            </div>

        @endforeach

    @else

        <div class="empty_state">
            <h3>No Applications Yet</h3>
            <p>Applications submitted by candidates will appear here.</p>
        </div>

    @endif

</section>




<script>
    <script>
    document.querySelectorAll('.application_actions form').forEach(form => {

        form.addEventListener('submit', function () {

            const actions = this.closest('.application_actions');
            const button = this.querySelector('button');

            // Change the clicked button's text
            button.textContent =
                this.dataset.status === 'ACCEPTED'
                    ? 'Accepted'
                    : 'Rejected';

            button.disabled = true;

            // Remove the other button's form
            actions.querySelectorAll('form').forEach(otherForm => {
                if (otherForm !== this) {
                    otherForm.remove();
                }
            });

        });

    });
</script>
</script>