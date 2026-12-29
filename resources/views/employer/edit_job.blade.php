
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

/* =========================
   EDIT JOB PAGE
========================= */

.edit_job_page {
    max-width: 800px;
    margin: 55px auto;
    padding: 0 25px;
    color: #172033;
}

.edit_job_page h2 {
    font-size: 28px;
    font-weight: 800;
    letter-spacing: -0.7px;
    margin-bottom: 8px;
}

.edit_job_page > p {
    color: #8993a4;
    font-size: 13px;
    margin-bottom: 25px;
}

/* =========================
   SUCCESS MESSAGE
========================= */

.edit_job_page .flash_message {
    background: #eff6ff;
    color: #1d4ed8;
    border: 1px solid #bfdbfe;
    border-radius: 7px;
    padding: 13px 16px;
    margin-bottom: 20px;
    font-size: 13px;
}

/* =========================
   EDIT FORM
========================= */

.edit_job_form {
    background: #ffffff;
    border: 1px solid #e5eaf2;
    border-radius: 12px;
    padding: 30px;
    box-shadow: 0 8px 25px rgba(23, 32, 51, 0.04);
}

.edit_job_form .form_group {
    margin-bottom: 22px;
}

/* =========================
   LABELS
========================= */

.edit_job_form label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #334155;
    margin-bottom: 8px;
}

/* =========================
   INPUTS
========================= */

.edit_job_form input,
.edit_job_form textarea,
.edit_job_form select {
    display: block;
    width: 100%;
    padding: 12px 14px;
    border: 1px solid #dce3ed;
    border-radius: 7px;
    background: #f8fafc;
    color: #172033;
    font-family: inherit;
    font-size: 13px;
    outline: none;
    transition: 0.2s ease;
}

.edit_job_form input,
.edit_job_form select {
    height: 45px;
}

.edit_job_form textarea {
    min-height: 140px;
    resize: vertical;
    line-height: 1.7;
}

/* SELECT */

.edit_job_form select {
    cursor: pointer;
}

/* PLACEHOLDERS */

.edit_job_form input::placeholder,
.edit_job_form textarea::placeholder {
    color: #a0aabb;
}

/* =========================
   FOCUS EFFECT
========================= */

.edit_job_form input:focus,
.edit_job_form textarea:focus,
.edit_job_form select:focus {
    border-color: #2563eb;
    background: #ffffff;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.09);
}

/* =========================
   VALIDATION ERRORS
========================= */

.edit_job_form .field_error {
    color: #dc2626;
    font-size: 12px;
    margin-top: 6px;
}

/* =========================
   FORM ACTIONS
========================= */

.edit_actions {
    display: flex;
    gap: 12px;
    align-items: center;
    margin-top: 28px;
    padding-top: 22px;
    border-top: 1px solid #edf0f5;
}

/* SAVE BUTTON */

.edit_actions .add_job_btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: #2563eb;
    color: #ffffff;
    border: none;
    padding: 12px 20px;
    border-radius: 7px;
    font-family: inherit;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s ease;
}

.edit_actions .add_job_btn:hover {
    background: #1d4ed8;
    box-shadow: 0 5px 15px rgba(37, 99, 235, 0.15);
}

/* CANCEL BUTTON */

.edit_actions .cancel_btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #eff6ff;
    color: #2563eb;
    border: 1px solid #dbeafe;
    padding: 11px 19px;
    border-radius: 7px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    transition: 0.2s ease;
}

.edit_actions .cancel_btn:hover {
    background: #dbeafe;
    border-color: #bfdbfe;
}

/* =========================
   RESPONSIVE
========================= */

@media (max-width: 650px) {

    .edit_job_page {
        margin: 30px auto;
        padding: 0 15px;
    }

    .edit_job_page h2 {
        font-size: 24px;
    }

    .edit_job_form {
        padding: 22px;
    }

}

@media (max-width: 450px) {

    .edit_actions {
        flex-direction: column;
        align-items: stretch;
    }

    .edit_actions .add_job_btn,
    .edit_actions .cancel_btn {
        width: 100%;
    }

}
</style>


<div class="edit_job_page">

    <h2>Edit Job</h2>

    <p>Update the information of your published job.</p>

    @if(session('success'))
        <div class="flash_message">
            {{ session('success') }}
        </div>
    @endif

    <form
        action="{{ route('jobs.update', $job->id) }}"
        method="POST"
        class="edit_job_form"
    >

        @csrf
        @method('PATCH')

        <!-- JOB TITLE -->
        <div class="form_group">
            <label for="role_name">Job Title</label>

            <input
                type="text"
                name="role_name"
                id="role_name"
                value="{{ old('role_name', $job->role_name) }}"
                required
            >

            @error('role_name')
                <div class="field_error">{{ $message }}</div>
            @enderror
        </div>

        <!-- DESCRIPTION -->
        <div class="form_group">
            <label for="role_description">Job Description</label>

            <textarea
                name="role_description"
                id="role_description"
                required
            >{{ old('role_description', $job->role_description) }}</textarea>

            @error('role_description')
                <div class="field_error">{{ $message }}</div>
            @enderror
        </div>

        <!-- LOCATION -->
        <div class="form_group">
            <label for="role_location">Location</label>

            <input
                type="text"
                name="role_location"
                id="role_location"
                value="{{ old('role_location', $job->role_location) }}"
                required
            >

            @error('role_location')
                <div class="field_error">{{ $message }}</div>
            @enderror
        </div>

        <!-- SALARY -->
        <div class="form_group">
            <label for="role_salary">Salary</label>

            <input
                type="number"
                name="role_salary"
                id="role_salary"
                min="0"
                step="0.01"
                value="{{ old('role_salary', $job->role_salary) }}"
                required
            >

            @error('role_salary')
                <div class="field_error">{{ $message }}</div>
            @enderror
        </div>

        <!-- COMPANY -->
        <div class="form_group">
            <label for="role_company">Company</label>

            <input
                type="text"
                name="role_company"
                id="role_company"
                value="{{ old('role_company', $job->role_company) }}"
                required
            >

            @error('role_company')
                <div class="field_error">{{ $message }}</div>
            @enderror
        </div>

        <!-- JOB TYPE -->
        <div class="form_group">
            <label for="role_type">Job Type</label>

            <select name="role_type" id="role_type" required>

                <option value="FULLTIME"
                    @selected(old('role_type', $job->role_type) == 'FULLTIME')>
                    Full Time
                </option>

                <option value="PARTTIME"
                    @selected(old('role_type', $job->role_type) == 'PARTTIME')>
                    Part Time
                </option>

                <option value="CONTRACT"
                    @selected(old('role_type', $job->role_type) == 'CONTRACT')>
                    Contract
                </option>

                <option value="INTERNSHIP"
                    @selected(old('role_type', $job->role_type) == 'INTERNSHIP')>
                    Internship
                </option>

            </select>

            @error('role_type')
                <div class="field_error">{{ $message }}</div>
            @enderror
        </div>

        <!-- WORK SETTING -->
        <div class="form_group">
            <label for="role_settings">Work Setting</label>

            <select name="role_settings" id="role_settings" required>

                <option value="remote"
                    @selected(old('role_settings', $job->role_settings) == 'remote')>
                    Remote
                </option>

                <option value="onsite"
                    @selected(old('role_settings', $job->role_settings) == 'onsite')>
                    Onsite
                </option>

                <option value="hybrid"
                    @selected(old('role_settings', $job->role_settings) == 'hybrid')>
                    Hybrid
                </option>

            </select>

            @error('role_settings')
                <div class="field_error">{{ $message }}</div>
            @enderror
        </div>

        <!-- EXPERIENCE LEVEL -->
        <div class="form_group">
            <label for="role_level">Experience Level</label>

            <select name="role_level" id="role_level" required>

                <option value="JUNIOR"
                    @selected(old('role_level', $job->role_level) == 'JUNIOR')>
                    Junior
                </option>

                <option value="INTERMEDIATE"
                    @selected(old('role_level', $job->role_level) == 'INTERMEDIATE')>
                    Intermediate
                </option>

                <option value="SENIOR"
                    @selected(old('role_level', $job->role_level) == 'SENIOR')>
                    Senior
                </option>

            </select>

            @error('role_level')
                <div class="field_error">{{ $message }}</div>
            @enderror
        </div>

        <!-- ACTIONS -->
        <div class="edit_actions">

            <button type="submit" class="add_job_btn">
                <i class="fa fa-save"></i>
                Save Changes
            </button>

            <a href="{{ url('/managejobs') }}" class="cancel_btn">
                Cancel
            </a>

        </div>

    </form>

</div>