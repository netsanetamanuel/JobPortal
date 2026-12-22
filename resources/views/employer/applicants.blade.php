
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

                <div class="application_actions" >

             <form action="{{ route('application.status', [
                     'id' => $application->application_id,
                     'status' => 'ACCEPTED'
                    ]) }}" method="POST">

    @csrf
    @method('PATCH')

    <button type="submit">Accept</button>
</form>
                    <form action="{{ route('application.status', [
                     'id' => $application->application_id,
                     'status' => 'REJECTED'
                    ]) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <button type="submit" class="reject_btn">
                            Reject
                        </button>
                    </form>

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

<style>
    * {
        box-sizing: border-box;
    }
    body{
        background-color:#eeeeee;
    }

    .applications_section {
        max-width: 850px;
        margin: 40px auto;
        padding: 25px;
        font-family: Arial, sans-serif;
        color: #eeeeee;
    }

    .applications_section h2 {
        font-size: 26px;
        margin-bottom: 5px;
    }

    .section_subtitle {
        color: #999;
        margin-bottom: 25px;
    }

    .application_container {
        background: #292929;
        border: 1px solid #414141;
        border-radius: 9px;
        padding: 24px;
        margin-bottom: 20px;
        transition: border-color 0.2s;
    }

    .application_container:hover {
        border-color: #777;
    }

    .applicant_info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        border-bottom: 1px solid #444;
        padding-bottom: 18px;
    }

    .applicant_info h3 {
        font-size: 19px;
        margin-bottom: 5px;
    }

    .applicant_email {
        color: #aaa;
        font-size: 14px;
    }

    .application_status {
        background: #444;
        color: #ddd;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
    }

    .cover_letter {
        padding: 20px 0;
    }

    .cover_letter h4 {
        font-size: 14px;
        color: #aaa;
        margin-bottom: 8px;
    }

    .cover_letter p {
        color: #ddd;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .application_actions {
        display: flex;
        gap: 12px;
        border-top: 1px solid #444;
        padding-top: 18px;
    }

    .application_actions button {
        padding: 10px 22px;
        border: none;
        border-radius: 5px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.2s;
    }

    .accept_btn {
        background: #356b4b;
        color: white;
    }

    .accept_btn:hover {
        background: #43885e;
    }

    .reject_btn {
        background: #713b3b;
        color: white;
    }

    .reject_btn:hover {
        background: #914848;
    }

    .empty_state {
        background: #292929;
        border: 1px solid #414141;
        border-radius: 9px;
        padding: 40px;
        text-align: center;
    }

    .empty_state p {
        color: #999;
        margin-top: 8px;
    }

    @media(max-width: 600px) {
        .applications_section {
            padding: 15px;
        }

        .application_container {
            padding: 18px;
        }
    }
</style>
