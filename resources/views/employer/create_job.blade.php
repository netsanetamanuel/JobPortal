<style>
    ```css
/* ===== GLOBAL ===== */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Inter', 'Segoe UI', sans-serif;
    background: #f5f6f8;
    color: #252a34;
    padding: 40px 20px;
}

/* ===== FORM CONTAINER ===== */
form {
    max-width: 950px;
    margin: 30px auto;
    padding: 38px;
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    box-shadow: 0 4px 18px rgba(0, 0, 0, 0.035);
}

/* ===== FORM SECTIONS ===== */
.job_detail,
.job_spec {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px 22px;
    margin-bottom: 32px;
}

/* ===== LABELS ===== */
label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #4b5563;
    margin-bottom: 7px;
}

/* Make labels occupy their own row */
.job_detail label,
.job_spec label {
    align-self: end;
}

/* ===== INPUTS ===== */
input,
textarea,
select {
    width: 100%;
    padding: 12px 14px;
    border: 1px solid #dfe3e8;
    border-radius: 7px;
    background: #fafafa;
    color: #252a34;
    font-family: inherit;
    font-size: 14px;
    outline: none;
    transition: all 0.2s ease;
}

input,
select {
    height: 44px;
}

textarea {
    min-height: 125px;
    resize: vertical;
    grid-column: span 2;
}

/* Description label */
.job_detail label[for="role_description"] {
    grid-column: span 2;
}

/* ===== FOCUS EFFECT ===== */
input:focus,
textarea:focus,
select:focus {
    border-color: #64748b;
    background: #ffffff;
    box-shadow: 0 0 0 3px rgba(100, 116, 139, 0.10);
}

/* ===== PLACEHOLDER ===== */
input::placeholder,
textarea::placeholder {
    color: #9ca3af;
}

/* ===== SUBMIT BUTTON ===== */
.submit_button {
    margin-top: 10px;
    margin-bottom: 25px;
}

.submit_button button {
    width: 100%;
    height: 46px;
    background: #252a34;
    color: #ffffff;
    border: none;
    border-radius: 7px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s ease;
}

.submit_button button:hover {
    background: #414b5b;
}

/* ===== PORTAL BUTTONS ===== */
.portal_button {
    display: flex;
    gap: 12px;
    justify-content: flex-end;
    padding-top: 20px;
    border-top: 1px solid #edf0f2;
}

.portal_button a,
.portal_button button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 11px 18px;
    border-radius: 7px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    font-family: inherit;
    transition: 0.2s ease;
}

.portal_button a {
    background: #f1f3f5;
    color: #374151;
    border: 1px solid #e2e5e9;
}

.portal_button a:hover {
    background: #e5e7eb;
}

.portal_button button {
    background: #ffffff;
    color: #374151;
    border: 1px solid #dfe3e8;
}

.portal_button button:hover {
    background: #f5f6f8;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 650px) {
    body {
        padding: 15px;
    }

    form {
        padding: 22px;
    }

    .job_detail,
    .job_spec {
        grid-template-columns: 1fr;
        gap: 10px;
    }

    textarea,
    .job_detail label[for="role_description"] {
        grid-column: span 1;
    }

    .portal_button {
        flex-direction: column;
    }

    .portal_button a,
    .portal_button button {
        width: 100%;
    }
}
```
</style>
<form action="{{ route('jobs.store') }}" method="POST">
    @csrf

    <div class="job_detail">
        <label for="role_name">Title</label>
        <input type="text" id="role_name" name="role_name" required>

        <label for="role_description">Description</label>
        <textarea id="role_description" name="role_description" required></textarea>

        <label for="role_location">Location</label>
        <input type="text" id="role_location" name="role_location" required>

        <label for="role_company">Company</label>
        <input type="text" id="role_company" name="role_company" required>

    
    </div>

    <div class="job_spec">

        <label for="role_settings">Job Category / Setting</label>
<select name="role_settings" id="role_settings" required>
    <option value="">Select setting</option>
    <option value="remote">Remote</option>
    <option value="onsite">Onsite</option>
    <option value="hybrid">Hybrid</option>
</select>

<label for="role_type">Job Type</label>
<select name="role_type" id="role_type" required>
    <option value="">Select job type</option>
    <option value="FULLTIME">Full Time</option>
    <option value="PARTTIME">Part Time</option>
    <option value="CONTRACT">Contract</option>
    <option value="INTERNSHIP">Internship</option>
</select>

        <label for="role_level">Experience Level</label>
        <select name="role_level" id="role_level" required>
            <option value="">Select experience level</option>
            <option value="JUNIOR">Junior</option>
            <option value="INTERMEDIATE">Intermediate</option>
            <option value="SENIOR">Senior</option>
        </select>

        <label for="role_salary">Salary</label>
        <input type="number" id="role_salary" name="role_salary" min="0" required>

    </div>

    <div class="submit_button">
        <button type="submit">Post Job</button>
        
    </div>
    <div class="portal_button">
       <a href="{{route('jobs')}}" id="togglebtn">Manage Jobs</a> 
       
       <a href="{{route('applicants')}} ">Manage Application</a> 
    
    </div>
</form>

       