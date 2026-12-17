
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
        <button type="submit">Save Job</button>
    </div>
</form>
