

<style>
/* =========================
   GLOBAL
========================= */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Inter', 'Segoe UI', sans-serif;
    background: #f5f7fb;
    color: #172033;
    padding: 40px 20px;
    line-height: 1.6;
}

/* =========================
   FORM CONTAINER
========================= */

form {
    max-width: 950px;
    margin: 30px auto;
    padding: 38px;
    background: #ffffff;
    border: 1px solid #e5eaf2;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(23, 32, 51, 0.05);
}
.page_header {
    max-width: 950px;
    margin: 0 auto 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.page_header .brand {
    color: #2563eb;
    font-size: 22px;
    font-weight: 800;
    text-decoration: none;
}

.page_header .back_home {
    color: #2563eb;
    background: #eff6ff;
    border: 1px solid #dbeafe;
    padding: 9px 15px;
    border-radius: 7px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
}

.page_header .back_home:hover {
    background: #dbeafe;
}

/* =========================
   FORM SECTIONS
========================= */

.job_detail,
.job_spec {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px 22px;
    margin-bottom: 32px;
}

/* =========================
   LABELS
========================= */

label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #334155;
    margin-bottom: 7px;
}

.job_detail label,
.job_spec label {
    align-self: end;
}

/* =========================
   INPUTS
========================= */

input,
textarea,
select {
    width: 100%;
    padding: 12px 14px;
    border: 1px solid #dce3ed;
    border-radius: 7px;
    background: #f8fafc;
    color: #172033;
    font-family: inherit;
    font-size: 13px;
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
    line-height: 1.7;
}

/* DESCRIPTION */

.job_detail label[for="role_description"] {
    grid-column: span 2;
}

/* =========================
   FOCUS EFFECT
========================= */

input:focus,
textarea:focus,
select:focus {
    border-color: #2563eb;
    background: #ffffff;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.09);
}

/* =========================
   PLACEHOLDER
========================= */

input::placeholder,
textarea::placeholder {
    color: #a0aabb;
}

/* =========================
   SELECT OPTIONS
========================= */

select {
    cursor: pointer;
    color: #475569;
}

select option {
    background: #ffffff;
    color: #172033;
}

/* =========================
   SUBMIT BUTTON
========================= */

.submit_button {
    margin-top: 10px;
    margin-bottom: 25px;
}

.submit_button button {
    width: 100%;
    height: 46px;
    background: #2563eb;
    color: #ffffff;
    border: none;
    border-radius: 7px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
}

.submit_button button:hover {
    background: #1d4ed8;
    box-shadow: 0 5px 15px rgba(37, 99, 235, 0.17);
}

.submit_button button:active {
    transform: scale(0.99);
}

/* =========================
   PORTAL BUTTONS
========================= */

.portal_button {
    display: flex;
    gap: 12px;
    justify-content: flex-end;
    padding-top: 20px;
    border-top: 1px solid #edf0f5;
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
    transition: all 0.2s ease;
}

/* MANAGE BUTTONS */

.portal_button a {
    background: #eff6ff;
    color: #2563eb;
    border: 1px solid #dbeafe;
}

.portal_button a:hover {
    background: #dbeafe;
    border-color: #bfdbfe;
}

/* =========================
   RESPONSIVE
========================= */

@media (max-width: 650px) {

    body {
        padding: 15px;
    }

    form {
        padding: 22px;
        margin: 15px auto;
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
</style>
<header class="page_header">
    <a href="{{ route('home') }}" class="brand">
        <i class="fa fa-briefcase"></i> JobFinder
    </a>

    <a href="{{ route('home') }}" class="back_home">
        <i class="fa fa-home"></i> Home
    </a>
</header>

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

       